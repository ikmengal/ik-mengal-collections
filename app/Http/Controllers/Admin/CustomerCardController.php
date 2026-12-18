<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerCard;
use App\Models\User;
use App\Models\SiteSetting;
use App\Models\Order;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Barryvdh\DomPDF\Facade\Pdf;

class CustomerCardController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('customers.view');
        if ($request->ajax()) {
            $query = CustomerCard::query()->latest();

            if ($request->filled('status')) {
                $query->where('status', $request->string('status')->toString());
            }
            if ($request->filled('search_term')) {
                $term = trim((string) $request->search_term);
                $query->where(function ($q) use ($term) {
                    $q->where('customer_name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%")
                        ->orWhere('phone', 'like', "%{$term}%")
                        ->orWhere('card_number', 'like', "%{$term}%");
                });
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('customer_name', function (CustomerCard $card) {
                    $meta = collect([$card->email, $card->phone])->filter()->implode(' | ');
                    return '<div class="fw-semibold">' . e($card->customer_name) . '</div>' . ($meta ? '<div class="small text-muted">' . e($meta) . '</div>' : '');
                })
                ->editColumn('card_number', function (CustomerCard $card) {
                    return '<span class="fw-semibold">' . e($card->card_number) . '</span>';
                })
                ->addColumn('status_badge', function (CustomerCard $card) {
                    $active = $card->is_active;
                    $label = $active ? 'Active' : ($card->status === 'active' ? 'Expired' : 'Inactive');
                    $class = $active ? 'bg-label-success' : 'bg-label-secondary';
                    return '<span class="badge ' . $class . '">' . $label . '</span>';
                })
                ->editColumn('issued_at', fn (CustomerCard $card) => $card->issued_at?->format('d M Y'))
                ->editColumn('expires_at', fn (CustomerCard $card) => $card->expires_at?->format('d M Y') ?: '-')
                ->addColumn('action', function (CustomerCard $card) {
                    $html = '<div class="d-flex gap-1 justify-content-end">';
                    $show = route('admin.customer-cards.show', $card);
                    $html .= '<a href="' . e($show) . '" class="btn btn-sm btn-icon btn-label-secondary" title="View Card"><i class="ti ti-eye"></i></a>';
                    if (auth()->user()?->can('customers.edit')) {
                        $edit = route('admin.customer-cards.edit', $card);
                        $html .= '<button type="button" class="btn btn-sm btn-icon btn-label-primary js-edit-card" data-url="' . e($edit) . '" title="Edit"><i class="ti ti-edit"></i></button>';
                    }
                    if (auth()->user()?->can('customers.edit')) {
                        $toggle = route('admin.customer-cards.toggle-status', $card);
                        $html .= '<button type="button" class="btn btn-sm btn-icon btn-label-warning js-toggle-card" data-url="' . e($toggle) . '" title="Toggle Status"><i class="ti ti-toggle-left"></i></button>';
                    }
                    if (auth()->user()?->can('customers.delete')) {
                        $del = route('admin.customer-cards.destroy', $card);
                        $html .= '<button type="button" class="btn btn-sm btn-icon btn-label-danger delete" data-del-url="' . e($del) . '" title="Delete"><i class="ti ti-trash"></i></button>';
                    }
                    $html .= '</div>';
                    return $html;
                })
                ->rawColumns(['customer_name', 'card_number', 'status_badge', 'action'])
            ->make(true);
        }

        $users = User::query()->orderBy('name')->get(['id', 'name', 'email']);
        $customers = Order::query()
            ->select('email', \Illuminate\Support\Facades\DB::raw('MAX(customer_name) as customer_name'), \Illuminate\Support\Facades\DB::raw('MAX(phone) as phone'))
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->groupBy('email')
            ->orderBy('customer_name')
            ->get();
        return view('admin.customer-cards.index', compact('users', 'customers'));
    }

    public function store(Request $request)
    {
        $this->authorize('customers.edit');
        $data = $this->validated($request);
        $card = CustomerCard::create($data);

        return response()->json(['message' => 'Customer card created successfully.', 'card' => $card]);
    }

    public function show(CustomerCard $customer_card)
    {
        $this->authorize('customers.view');
        $customer_card->load('user:id,name,email');
        $siteSettings = SiteSetting::pluck('value', 'key')->toArray();
        return view('admin.customer-cards.show', ['card' => $customer_card, 'siteSettings' => $siteSettings]);
    }

    public function edit(CustomerCard $customer_card)
    {
        $this->authorize('customers.edit');
        return response()->json([
            'card' => $customer_card,
            'update_url' => route('admin.customer-cards.update', $customer_card),
        ]);
    }

    public function update(Request $request, CustomerCard $customer_card)
    {
        $this->authorize('customers.edit');
        $data = $this->validated($request);
        $customer_card->update($data);

        return response()->json(['message' => 'Customer card updated successfully.']);
    }

    public function destroy(CustomerCard $customer_card)
    {
        $this->authorize('customers.delete');
        $customer_card->delete();
        return response()->json(['message' => 'Customer card deleted successfully.']);
    }

    public function toggleStatus(CustomerCard $customer_card)
    {
        $this->authorize('customers.edit');
        $customer_card->update([
            'status' => $customer_card->status === 'active' ? 'inactive' : 'active',
        ]);

        return response()->json([
            'message' => 'Card status updated successfully.',
            'status' => $customer_card->status,
        ]);
    }

    public function downloadPdf(CustomerCard $customer_card)
    {
        $this->authorize('customers.view');
        $settings = SiteSetting::pluck('value', 'key')->toArray();
        $logo = $this->imageToDataUri($settings['dark_logo'] ?? $settings['logo'] ?? null);
        $pdf = Pdf::loadView('admin.customer-cards.pdf', [
            'card' => $customer_card,
            'settings' => $settings,
            'logoSrc' => $logo,
            'qrSrc' => $this->qrDataUri($customer_card),
        ])->setPaper([0, 0, 242.65, 153.07], 'landscape')->setOptions(['isRemoteEnabled' => true]);

        return $pdf->download('customer-card-' . $customer_card->card_number . '.pdf');
    }

    public function publicPdf(string $token)
    {
        $card = CustomerCard::where('qr_token', $token)->firstOrFail();
        $settings = SiteSetting::pluck('value', 'key')->toArray();
        $logo = $this->imageToDataUri($settings['dark_logo'] ?? $settings['logo'] ?? null);
        $pdf = Pdf::loadView('admin.customer-cards.pdf', [
            'card' => $card,
            'settings' => $settings,
            'logoSrc' => $logo,
            'qrSrc' => $this->qrDataUri($card),
        ])->setPaper([0, 0, 242.65, 153.07], 'landscape')->setOptions(['isRemoteEnabled' => true]);

        return $pdf->download('customer-card-' . $card->card_number . '.pdf');
    }

    public function publicShow(string $token)
    {
        $card = CustomerCard::where('qr_token', $token)->firstOrFail();
        $siteSettings = SiteSetting::pluck('value', 'key')->toArray();
        return view('pages.customer-card', compact('card', 'siteSettings'));
    }

    private function imageToDataUri(?string $pathOrUrl): ?string
    {
        if (!$pathOrUrl) return null;

        // local public path like /storage/... or storage/...
        $clean = ltrim($pathOrUrl, '/');
        $publicPath = public_path($clean);
        if (is_file($publicPath)) {
            $type = mime_content_type($publicPath) ?: 'image/png';
            return 'data:' . $type . ';base64,' . base64_encode((string) file_get_contents($publicPath));
        }

        // try absolute URL fetch
        try {
            $data = @file_get_contents($pathOrUrl);
            if ($data !== false && $data !== '') {
                $type = 'image/png';
                if (function_exists('finfo_open')) {
                    $finfo = finfo_open(FILEINFO_MIME_TYPE);
                    if ($finfo) {
                        $detected = finfo_buffer($finfo, $data);
                        if (is_string($detected) && $detected !== '') $type = $detected;
                        finfo_close($finfo);
                    }
                }
                return 'data:' . $type . ';base64,' . base64_encode($data);
            }
        } catch (\Throwable $e) {
            // ignore
        }

        return $pathOrUrl;
    }

    private function qrDataUri(CustomerCard $card): string
    {
        $url = $card->qr_image_url;
        $data = @file_get_contents($url);
        if ($data !== false && $data !== '') {
            return 'data:image/png;base64,' . base64_encode($data);
        }
        return $url;
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:50'],
            'user_id' => ['nullable', 'exists:users,id'],
            'status' => ['required', 'in:active,inactive'],
            'discount_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'expires_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $data['user_id'] = $data['user_id'] ?: null;
        $data['discount_percent'] = $data['discount_percent'] !== null && $data['discount_percent'] !== '' ? $data['discount_percent'] : null;
        $data['expires_at'] = $data['expires_at'] ?: null;

        return $data;
    }
}
