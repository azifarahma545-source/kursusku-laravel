<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = AuditLog::query()
            ->when($request->filled('action'), function ($query) use ($request) {
                $query->where('action', $request->action);
            })
            ->when($request->filled('module'), function ($query) use ($request) {
                $query->where('module', $request->module);
            })
            ->when($request->filled('user_name'), function ($query) use ($request) {
                $query->where('user_name', 'like', '%' . $request->user_name . '%');
            })
            ->when($request->filled('date'), function ($query) use ($request) {
                $query->whereDate('created_at', $request->date);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('audit-logs.index', compact('logs'));
    }
}