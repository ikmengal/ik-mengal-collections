<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;
use Yajra\DataTables\Facades\DataTables;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('activity_logs.view');

        if ($request->ajax()) {
            $q = Activity::query()->with('causer')->latest()->select('activity_log.*');

            return DataTables::eloquent($q)
                ->addColumn('causer_name', fn ($a) => $a->causer?->name ?? 'System')
                ->addColumn('subject_type_short', function ($a) {
                    $type = class_basename((string) $a->subject_type);
                    return $type ?: '-';
                })
                ->addColumn('subject_label', function ($a) {
                    $type = class_basename((string) $a->subject_type);
                    $id = $a->subject_id ? ('#' . $a->subject_id) : '';
                    return trim($type . ' ' . $id) ?: '-';
                })
                ->addColumn('changes_summary', function ($a) {
                    $props = $a->properties?->toArray() ?? [];
                    $old = $props['old'] ?? [];
                    $attrs = $props['attributes'] ?? [];
                    $keys = array_values(array_unique(array_merge(array_keys((array) $old), array_keys((array) $attrs))));
                    $keys = array_slice($keys, 0, 3);
                    if (empty($keys)) {
                        return '<span class="text-muted">-</span>';
                    }
                    $html = '<div class="small">';
                    foreach ($keys as $key) {
                        $html .= '<span class="badge bg-label-secondary me-1 mb-1">' . e($key) . '</span>';
                    }
                    $remaining = count(array_unique(array_merge(array_keys((array) $old), array_keys((array) $attrs)))) - count($keys);
                    if ($remaining > 0) {
                        $html .= '<span class="text-muted">+' . $remaining . ' more</span>';
                    }
                    $html .= '</div>';
                    return $html;
                })
                ->editColumn('created_at', fn ($a) => $a->created_at?->format('d M Y, h:i A'))
                ->addColumn('actions', function ($a) {
                    $url = route('admin.activity-logs.show', $a);
                    return '<a href="' . e($url) . '" class="btn btn-sm btn-icon btn-label-primary" title="View"><i class="ti ti-eye"></i></a>';
                })
                ->rawColumns(['changes_summary', 'actions'])
                ->toJson();
        }

        return view('admin.activity-logs.index');
    }

    public function show(Activity $activity_log)
    {
        $this->authorize('activity_logs.view');
        $activity_log->load('causer', 'subject');

        $properties = $activity_log->properties?->toArray() ?? [];
        $old = (array) ($properties['old'] ?? []);
        $attributes = (array) ($properties['attributes'] ?? []);
        $keys = array_values(array_unique(array_merge(array_keys($old), array_keys($attributes))));

        $changes = collect($keys)->map(function ($key) use ($old, $attributes) {
            $oldValue = $old[$key] ?? null;
            $newValue = $attributes[$key] ?? null;
            return [
                'field' => $key,
                'old' => $oldValue,
                'new' => $newValue,
                'changed' => $oldValue != $newValue,
            ];
        })->values();

        return view('admin.activity-logs.show', [
            'activity' => $activity_log,
            'changes' => $changes,
            'properties' => $properties,
        ]);
    }
}
