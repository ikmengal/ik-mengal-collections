<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ContactMessageController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('contact_messages.view');

        if ($request->ajax()) {
            $query = ContactMessage::query()->select('contact_messages.*')->latest('id');

            if ($request->filled('status')) {
                $status = $request->string('status')->toString();
                if ($status === 'unread') {
                    $query->where('is_read', false);
                } elseif ($status === 'read') {
                    $query->where('is_read', true)->where('status', '!=', 'replied');
                } elseif ($status === 'replied') {
                    $query->where('status', 'replied');
                } elseif ($status === 'new') {
                    $query->where('status', 'new');
                }
            }

            if ($request->filled('search_text')) {
                $s = trim((string) $request->search_text);
                $query->where(function ($q) use ($s) {
                    $q->where('name', 'like', "%{$s}%")
                        ->orWhere('email', 'like', "%{$s}%")
                        ->orWhere('subject', 'like', "%{$s}%")
                        ->orWhere('message', 'like', "%{$s}%");
                });
            }

            return DataTables::eloquent($query)
                ->addColumn('select', fn ($m) => '<input type="checkbox" class="form-check-input row-select" value="' . e($m->id) . '">')
                ->editColumn('name', function ($m) {
                    $name = e($m->name);
                    $email = e($m->email);
                    $phone = $m->phone ? '<div class="small text-muted">' . e($m->phone) . '</div>' : '';
                    return '<div class="fw-medium">' . $name . '</div><div class="small text-muted">' . $email . '</div>' . $phone;
                })
                ->editColumn('subject', fn ($m) => e($m->subject ?: '-'))
                ->editColumn('message', function ($m) {
                    $text = \Illuminate\Support\Str::limit((string) $m->message, 70);
                    return '<span title="' . e($m->message) . '">' . e($text) . '</span>';
                })
                ->addColumn('status_badge', function ($m) {
                    if ($m->status === 'replied') return '<span class="badge bg-label-success">Replied</span>';
                    if ($m->is_read) return '<span class="badge bg-label-info">Read</span>';
                    return '<span class="badge bg-label-warning">New</span>';
                })
                ->editColumn('created_at', fn ($m) => $m->created_at?->format('d M Y, h:i A'))
                ->addColumn('actions', function ($m) {
                    $show = route('admin.contact-messages.show', $m);
                    $del = route('admin.contact-messages.destroy', $m);
                    $payload = htmlspecialchars(json_encode([
                        'id' => $m->id,
                        'name' => $m->name,
                        'email' => $m->email,
                        'phone' => $m->phone,
                        'subject' => $m->subject,
                        'message' => $m->message,
                        'status' => $m->status,
                        'is_read' => $m->is_read,
                        'admin_note' => $m->admin_note,
                        'created_at' => $m->created_at?->format('d M Y, h:i A'),
                        'show_url' => $show,
                        'update_url' => route('admin.contact-messages.update', $m),
                        'delete_url' => $del,
                    ]), ENT_QUOTES, 'UTF-8');

                    $html = '<div class="d-inline-flex gap-1">';
                    $html .= '<button type="button" class="btn btn-sm btn-icon btn-label-primary js-view-message" data-message="' . $payload . '" title="View"><i class="ti ti-eye"></i></button>';
                    if (auth()->user()?->can('contact_messages.delete')) {
                        $html .= '<button type="button" class="btn btn-sm btn-icon btn-label-danger delete" data-del-url="' . e($del) . '" title="Delete"><i class="ti ti-trash"></i></button>';
                    }
                    $html .= '</div>';
                    return $html;
                })
                ->rawColumns(['select', 'name', 'message', 'status_badge', 'actions'])
                ->toJson();
        }

        return view('admin.contact-messages.index');
    }

    public function show(ContactMessage $contact_message)
    {
        $this->authorize('contact_messages.view');

        if (! $contact_message->is_read) {
            $contact_message->update(['is_read' => true, 'status' => $contact_message->status === 'new' ? 'read' : $contact_message->status]);
        }

        return response()->json([
            'message' => $contact_message,
            'update_url' => route('admin.contact-messages.update', $contact_message),
        ]);
    }

    public function update(Request $request, ContactMessage $contact_message)
    {
        $this->authorize('contact_messages.edit');

        $data = $request->validate([
            'status' => ['nullable', 'string', 'in:new,read,replied'],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        if (($data['status'] ?? null) === 'replied') {
            $data['replied_at'] = now();
            $data['is_read'] = true;
        } elseif (($data['status'] ?? null) === 'read') {
            $data['is_read'] = true;
        } elseif (($data['status'] ?? null) === 'new') {
            $data['is_read'] = false;
            $data['replied_at'] = null;
        }

        $contact_message->update($data);

        return response()->json(['message' => 'Contact message updated.', 'data' => $contact_message->fresh()]);
    }

    public function destroy(ContactMessage $contact_message)
    {
        $this->authorize('contact_messages.delete');
        $contact_message->delete();
        return response()->json(['message' => 'Contact message deleted.']);
    }
}
