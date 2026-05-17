<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $logs = Schema::hasTable('audit_logs')
            ? AuditLog::query()
                ->with('user')
                ->when($request->filled('user_id'), fn ($query) => $query->where('user_id', $request->integer('user_id')))
                ->when($request->filled('event'), fn ($query) => $query->where('event', $request->string('event')))
                ->when($request->filled('from'), fn ($query) => $query->whereDate('created_at', '>=', $request->date('from')))
                ->when($request->filled('to'), fn ($query) => $query->whereDate('created_at', '<=', $request->date('to')))
                ->latest()
                ->paginate(15)
                ->withQueryString()
            : new LengthAwarePaginator([], 0, 15, LengthAwarePaginator::resolveCurrentPage(), [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
                'pageName' => 'page',
            ]);

        return view('admin.audit-logs.index', [
            'logs' => $logs,
            'users' => User::orderBy('name')->get(['id', 'name', 'email']),
            'events' => Schema::hasTable('audit_logs')
                ? AuditLog::query()->select('event')->distinct()->orderBy('event')->pluck('event')
                : collect(),
        ]);
    }
}
