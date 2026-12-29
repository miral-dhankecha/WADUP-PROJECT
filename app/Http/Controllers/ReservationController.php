<?php
namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function create()
    {
        return view('site.reserve');
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|max:80',
            'phone' => 'required|digits:10',
            'guests' => 'required|integer|min:1|max:20',
            'res_date' => 'required|date|after_or_equal:today',
            'res_time' => 'required',
            'notes' => 'nullable|max:500',
        ], [
            'res_date.after_or_equal' => 'Please choose today or a future date.',
        ]);
        if (\App\Models\Holiday::isClosed($d['res_date'])) {
            return back()->withErrors(['res_date' => 'We are closed on Tuesdays and announced holidays. Please pick another day.'])->withInput();
        }
        Reservation::create($d + ['status' => 'pending']);
        return back()->with('ok', 'Table request received! Our reception will confirm your booking shortly.');
    }
}
