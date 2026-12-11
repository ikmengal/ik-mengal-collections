<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageSection;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;

class HomepageSectionController extends Controller implements HasMiddleware
{
    public function __construct(private ImageService $images) {}

    public static function middleware(): array { return [new Middleware('permission:settings.manage')]; }

    public function index() { $sections = HomepageSection::orderBy('sort_order')->get(); return view('admin.homepage-sections.index', compact('sections')); }

    public function update(Request $request)
    {
        $data = $request->validate(['sections'=>'required|array','sections.*.id'=>'required|exists:homepage_sections,id','sections.*.title'=>'nullable|string|max:160','sections.*.subtitle'=>'nullable|string|max:160','sections.*.content'=>'nullable|string','sections.*.button_text'=>'nullable|string|max:80','sections.*.button_link'=>'nullable|string|max:255','sections.*.sort_order'=>'nullable|integer|min:0','sections.*.is_active'=>'nullable|boolean']);
        DB::transaction(function () use ($request) {
            foreach ($request->input('sections', []) as $i => $row) {
                $section = HomepageSection::find($row['id']);
                if (! $section) continue;
                $payload = ['title'=>$row['title'] ?? $section->title,'subtitle'=>$row['subtitle'] ?? $section->subtitle,'content'=>$row['content'] ?? $section->content,'button_text'=>$row['button_text'] ?? $section->button_text,'button_link'=>$row['button_link'] ?? $section->button_link,'sort_order'=>(int)($row['sort_order'] ?? 0),'is_active'=>(bool)($row['is_active'] ?? false)];
                if ($request->hasFile("sections.$i.image")) {
                    $this->images->delete($section->image);
                    $payload['image'] = $this->images->store($request->file("sections.$i.image"), 'homepage');
                }
                $section->update($payload);
            }
        });
        activity()->causedBy($request->user())->log('Homepage sections updated');
        if ($request->expectsJson()) return response()->json(['message' => 'Homepage sections updated.']);
        return back()->with('success', 'Homepage sections updated.');
    }
}
