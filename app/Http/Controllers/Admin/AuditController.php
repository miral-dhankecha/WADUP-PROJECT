<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditController extends Controller
{
    public function index(Request $r)
    {
        $q = AuditLog::query();
        if ($r->filled('action')) {
            $q->where('action', $r->action);
        }
        if ($r->filled('emp')) {
            $q->where('emp_id', 'like', "%{$r->emp}%");
        }
        return view('admin.audit', ['rows' => $q->orderByDesc('id')->paginate(20)->withQueryString()]);
    }
}
