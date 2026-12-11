<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Spatie\Activitylog\Models\Activity;
use Yajra\DataTables\Facades\DataTables;

class ActivityLogController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:activity-logs.view'),
        ];
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $q = Activity::query()->with('causer')->latest()->select('activity_log.*');
            return DataTables::eloquent($q)
                ->addColumn('causer_name', fn ($a) => $a->causer?->name ?? 'System')
                ->editColumn('created_at', fn ($a) => $a->created_at?->format('Y-m-d H:i:s'))
                ->editColumn('properties', fn ($a) => '<code style="font-size:.72rem;white-space:pre-wrap">' . e(json_encode($a->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) . '</code>')
                ->rawColumns(['properties'])->toJson();
        }
        return view('admin.activity-logs.index');
    }
}
