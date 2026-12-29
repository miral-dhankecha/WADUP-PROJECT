<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockItem;
use App\Support\Audit;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index()
    {
        return view('admin.stock', ['rows' => StockItem::orderBy('name')->get()]);
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|max:80|unique:stock_items,name',
            'unit' => 'required|max:20',
            'qty' => 'required|numeric|min:0',
            'min_qty' => 'required|numeric|min:0',
        ]);
        $s = StockItem::create($d);
        Audit::log('create', 'StockItem', $s->id, "Added stock '{$s->name}' ({$s->qty} {$s->unit})");
        return back()->with('ok', 'Stock item added.');
    }

    public function update(Request $r, StockItem $stock)
    {
        $d = $r->validate(['qty' => 'required|numeric|min:0', 'min_qty' => 'required|numeric|min:0']);
        $old = $stock->qty;
        $stock->update($d);
        Audit::log('update', 'StockItem', $stock->id, "Stock '{$stock->name}' {$old} → {$stock->qty} {$stock->unit}");
        return back()->with('ok', 'Stock updated.');
    }

    public function destroy(StockItem $stock)
    {
        Audit::log('delete', 'StockItem', $stock->id, "Deleted stock '{$stock->name}'");
        $stock->delete();
        return back()->with('ok', 'Stock item removed.');
    }
}
