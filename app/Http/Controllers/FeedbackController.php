<?php
namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function create(Request $r)
    {
        return view('site.feedback', ['table_no' => $r->input('table'), 'order_id' => $r->input('order')]);
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'name' => 'nullable|max:80',
            'phone' => 'nullable|digits:10',
            'table_no' => 'nullable|max:10',
            'order_id' => 'nullable|integer|exists:orders,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|max:1000',
        ]);
        Feedback::create($d);
        return back()->with('ok', 'Thank you for your feedback! We appreciate you dining with us.');
    }

    public function index()
    {
        return view('admin.feedback', [
            'rows' => Feedback::orderByDesc('id')->paginate(15),
            'avg' => round((float) Feedback::avg('rating'), 2),
            'count' => Feedback::count(),
        ]);
    }
}
