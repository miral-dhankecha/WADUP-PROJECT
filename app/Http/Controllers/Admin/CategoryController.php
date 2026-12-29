<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\{Category, MenuItem};
use App\Support\Audit;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $cats = Category::orderBy('sort_order')->orderBy('name')->get();
        $counts = MenuItem::selectRaw('category, count(*) as total, sum(available) as avail, round(avg(price)) as avg_price')->groupBy('category')->get()->keyBy('category');
        return view('admin.categories', ['rows' => $cats, 'counts' => $counts]);
    }

    public function store(CategoryRequest $r)
    {
        $d = $r->validated();
        $d['emoji'] = $d['emoji'] ?? '🍽️';
        $d['sort_order'] = $d['sort_order'] ?? (Category::max('sort_order') + 1);
        $cat = Category::create($d);
        Audit::log('create', 'Category', $cat->id, "Added category '{$cat->name}' → " . config('celestial.stations')[$cat->station]);
        return back()->with('ok', "Category '{$cat->name}' created. You can now add dishes to it.");
    }

    public function edit(Category $category)
    {
        return view('admin.categories', [
            'rows' => Category::orderBy('sort_order')->orderBy('name')->get(),
            'counts' => MenuItem::selectRaw('category, count(*) as total, sum(available) as avail, round(avg(price)) as avg_price')->groupBy('category')->get()->keyBy('category'),
            'editing' => $category,
        ]);
    }

    public function update(CategoryRequest $r, Category $category)
    {
        $old = $category->only(['name', 'station', 'emoji', 'sort_order']);
        $oldName = $category->name;
        $category->update($r->validated());
        // Keep existing dishes in sync with the renamed category
        if ($oldName !== $category->name) {
            MenuItem::where('category_id', $category->id)->orWhere('category', $oldName)->update(['category' => $category->name]);
        }
        Audit::log('update', 'Category', $category->id, "Updated category '{$oldName}' → '{$category->name}'", $old, $category->only(['name', 'station', 'emoji', 'sort_order']));
        return redirect()->route('categories.index')->with('ok', 'Category updated.');
    }

    public function destroy(Category $category)
    {
        if (MenuItem::where('category_id', $category->id)->orWhere('category', $category->name)->exists()) {
            return back()->withErrors(['This category still has dishes. Move or delete those dishes first.']);
        }
        if (Category::count() <= 1) {
            return back()->withErrors(['At least one category must remain.']);
        }
        Audit::log('delete', 'Category', $category->id, "Deleted category '{$category->name}'");
        $category->delete();
        return redirect()->route('categories.index')->with('ok', 'Category deleted.');
    }
}
