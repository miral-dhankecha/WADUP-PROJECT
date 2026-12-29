<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Support\Audit;
use Illuminate\Http\Request;

class MenuApiController extends Controller
{
    /** GET /api/menu — public read-only menu with q, category, available filters */
    public function index(Request $r)
    {
        $q = MenuItem::query();
        if ($r->filled('q')) {
            $q->where('name', 'like', "%{$r->q}%");
        }
        if ($r->filled('category')) {
            $q->where('category', $r->category);
        }
        if ($r->filled('available') && $r->available !== '') {
            $q->where('available', (int) $r->available);
        }
        $per = min(50, max(1, (int) $r->integer('per_page', 20)));
        $p = $q->orderBy('category')->orderBy('name')->paginate($per);
        return response()->json([
            'data' => $p->getCollection()->map(fn ($i) => [
                'id' => $i->id, 'name' => $i->name, 'category' => $i->category,
                'station' => $i->station, 'description' => $i->description,
                'price' => (float) $i->price, 'available' => (bool) $i->available,
                'image' => $i->image ? asset('uploads/' . $i->image) : null,
            ]),
            'meta' => ['current_page' => $p->currentPage(), 'last_page' => $p->lastPage(), 'total' => $p->total()],
        ]);
    }

    public function show(MenuItem $menu)
    {
        return response()->json(['data' => [
            'id' => $menu->id, 'name' => $menu->name, 'category' => $menu->category,
            'description' => $menu->description, 'price' => (float) $menu->price,
            'available' => (bool) $menu->available,
            'image' => $menu->image ? asset('uploads/' . $menu->image) : null,
        ]]);
    }

    /** POST /api/menu — admin Bearer token required */
    public function store(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|max:100|unique:menu_items,name',
            'category_id' => 'required|integer|exists:categories,id',
            'description' => 'required|min:3',
            'price' => 'required|numeric|min:1|max:10000',
            'available' => 'nullable|boolean',
        ]);
        $d['available'] = $r->boolean('available', true);
        $d['created_by'] = 'API:' . $r->attributes->get('api_employee')->emp_id;
        $item = MenuItem::create($d);
        Audit::log('api_create', 'MenuItem', $item->id, "API added '{$item->name}'");
        return response()->json(['message' => 'Item created.', 'data' => $item], 201);
    }

    /** PUT/PATCH /api/menu/{menu} */
    public function update(Request $r, MenuItem $menu)
    {
        $d = $r->validate([
            'name' => 'required|max:100|unique:menu_items,name,' . $menu->id,
            'category_id' => 'required|integer|exists:categories,id',
            'description' => 'required|min:3',
            'price' => 'required|numeric|min:1|max:10000',
            'available' => 'nullable|boolean',
        ]);
        $oldPrice = (float) $menu->price;
        if ($r->has('available')) {
            $d['available'] = $r->boolean('available');
        }
        $d['updated_by'] = 'API:' . $r->attributes->get('api_employee')->emp_id;
        $menu->update($d);
        if ($oldPrice !== (float) $menu->price) {
            $menu->priceHistories()->create(['old_price' => $oldPrice, 'new_price' => $menu->price, 'changed_by' => 'API:' . session('emp', 'API')]);
        }
        Audit::log('api_update', 'MenuItem', $menu->id, "API updated '{$menu->name}' (₹{$oldPrice} → ₹{$menu->price})");
        return response()->json(['message' => 'Item updated.', 'data' => $menu->fresh()]);
    }

    /** DELETE /api/menu/{menu} — soft delete */
    public function destroy(MenuItem $menu)
    {
        $name = $menu->name;
        $menu->delete();
        Audit::log('api_delete', 'MenuItem', $menu->id, "API moved '{$name}' to trash");
        return response()->json(['message' => "Item '{$name}' moved to trash."]);
    }
}
