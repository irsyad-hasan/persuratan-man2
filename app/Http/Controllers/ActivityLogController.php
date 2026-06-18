<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = trim((string) $request->input('q', ''));

        $logs = ActivityLog::query()
            ->when($query !== '', function ($builder) use ($query) {
                $builder->where(function ($subQuery) use ($query) {
                    $subQuery->where('user_name', 'like', "%{$query}%")
                        ->orWhere('action', 'like', "%{$query}%")
                        ->orWhere('subject_type', 'like', "%{$query}%")
                        ->orWhere('subject_id', 'like', "%{$query}%")
                        ->orWhere('description', 'like', "%{$query}%");
                });
            })
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('activity-log', [
            'logs' => $logs,
            'query' => $query,
        ]);
    }
}
