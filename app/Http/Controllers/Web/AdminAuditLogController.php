<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Inertia\Inertia;
use Inertia\Response;

class AdminAuditLogController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/audit-logs', [
            'auditLogs' => AuditLog::query()
                ->with('actor')
                ->latest()
                ->limit(100)
                ->get(),
        ]);
    }
}
