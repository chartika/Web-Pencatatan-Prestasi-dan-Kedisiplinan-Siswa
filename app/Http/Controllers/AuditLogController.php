<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with('user')->latest('created_at');
        if ($request->filled('q')) {
            $term = trim($request->string('q')->toString());
            $query->where(fn ($q) => $q->where('description', 'ilike', "%{$term}%")
                ->orWhere('module', 'ilike', "%{$term}%"));
        }
        if ($request->filled('module')) {
            $query->where('module', $request->string('module'));
        }
        return view('audit-logs.index', ['logs' => $query->paginate(25)->withQueryString()]);
    }
}
