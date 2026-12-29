<?php
namespace App\Http\Controllers;

use App\Models\{MenuItem, Order, Reservation};
use Illuminate\Http\Request;

class TableOrderController extends Controller
{
    public function show(Request $r, string $table)
    {
        if (! preg_match('/^[A-Za-z0-9-]{1,10}$/', $table)) {
            abort(404);
        }
        $res = Reservation::where('table_no', $table)->where('status', 'seated')->first();
        $items = MenuItem::where('available', true)->orderBy('category')->orderBy('name')->get();
        return view('site.table-order', ['table' => $table, 'items' => $items, 'guest' => $res, 'tax' => config('celestial.tax')]);
    }

    public function store(Request $r, string $table)
    {
        if (! preg_match('/^[A-Za-z0-9-]{1,10}$/', $table)) {
            abort(404);
        }
        $d = $r->validate([
            'qty' => 'required|array',
            'qty.*' => 'integer|min:0|max:50',
            'customer' => 'nullable|max:80',
        ]);
        $qty = array_filter($d['qty']);
        $list = MenuItem::where('available', true)->findMany(array_keys($qty));
        if ($list->isEmpty()) {
            return back()->withErrors(['Please select at least one dish.'])->withInput();
        }
        $sub = round($list->sum(fn ($i) => $i->price * $qty[$i->id]), 2);
        $tax = round($sub * config('celestial.tax') / 100, 2);
        $o = Order::create([
            'table_no' => $table,
            'status' => 'new',
            'subtotal' => $sub,
            'tax' => $tax,
            'total' => $sub + $tax,
            'created_by' => 'QR-' . ($d['customer'] ?: 'Guest'),
        ]);
        foreach ($list as $i) {
            $o->items()->create([
                'menu_item_id' => $i->id, 'name' => $i->name, 'station' => $i->station,
                'qty' => $qty[$i->id], 'price' => $i->price,
            ]);
        }
        return redirect()->route('table.order.done', ['table' => $table, 'order' => $o->id]);
    }

    public function done(string $table, int $order)
    {
        $o = Order::with('items')->findOrFail($order);
        return view('site.order-done', ['order' => $o, 'table' => $table]);
    }

    /** Printable QR codes for all tables (reception/admin) */
    public function qrSheet()
    {
        return view('admin.qr-sheet', ['tables' => range(1, 8)]);
    }
}
