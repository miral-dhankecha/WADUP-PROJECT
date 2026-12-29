<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Support\Audit;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $r)
    {
        $q = Reservation::query();
        if ($r->filled('status')) {
            $q->where('status', $r->status);
        } else {
            $q->orderByRaw("status='pending' desc");
        }
        return view('admin.reservations', ['rows' => $q->orderBy('res_date')->orderBy('res_time')->paginate(15)->withQueryString()]);
    }

    public function update(Request $r, Reservation $reservation)
    {
        $d = $r->validate([
            'status' => 'required|in:pending,confirmed,seated,cancelled',
            'table_no' => 'nullable|max:10',
        ]);
        $d['handled_by'] = session('emp');
        $reservation->update($d);
        Audit::log('update', 'Reservation', $reservation->id, "Reservation #{$reservation->id} → {$d['status']}");
        return back()->with('ok', 'Reservation updated.');
    }
}
