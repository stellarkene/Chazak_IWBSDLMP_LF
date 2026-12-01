<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{AuditLog, User};
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $r)
    {
        $r->validate(['from' => 'nullable|date', 'to' => 'nullable|date']);

        $logs = AuditLog::query()
            ->when($r->filled('action'), fn ($q) => $q->where('action', $r->action))
            ->when($r->filled('subject_type'), fn ($q) => $q->where('subject_type', $r->subject_type))
            ->when($r->filled('user_id'), fn ($q) => $q->where('user_id', $r->user_id))
            ->when($r->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $r->from))
            ->when($r->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $r->to))
            ->when($r->filled('q'), fn ($q) => $q->where(fn ($w) => $w
                ->where('subject_label', 'like', '%' . $r->q . '%')
                ->orWhere('description', 'like', '%' . $r->q . '%')))
            ->latest('created_at')->latest('id')
            ->paginate(25)->withQueryString();

        return view('admin.audit.index', [
            'logs'     => $logs,
            'actions'  => AuditLog::distinct()->orderBy('action')->pluck('action'),
            'types'    => AuditLog::whereNotNull('subject_type')->distinct()->orderBy('subject_type')->pluck('subject_type'),
            'users'    => User::orderBy('name')->get(['id', 'name']),
        ]);
    }
}