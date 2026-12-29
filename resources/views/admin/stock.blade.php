@extends('layouts.portal')@section('title','Stock & Ingredients')@section('content')
<div class="panel"><h3>📦 Ingredients &amp; stock</h3><p class="note">Track key ingredients. Items at or below their minimum level are highlighted in red.</p></div>
<div class="fgrid"><div class="panel"><h4>+ Add ingredient</h4><form method="post" action="{{ url('admin/stock') }}">@csrf
<label>Name *<input name="name" placeholder="e.g. Paneer" required></label><label>Unit *<input name="unit" value="kg" required></label>
<label>Current quantity *<input name="qty" type="number" step="0.01" min="0" required></label><label>Low-stock alert at *<input name="min_qty" type="number" step="0.01" min="0" required></label>
<button class="btn">Add</button></form></div>
<div class="panel tw"><table><tr><th>Ingredient</th><th>In stock</th><th>Minimum</th><th>Status</th><th>Update</th></tr>
@forelse($rows as $s)<tr><td><b>{{ $s->name }}</b></td><td>{{ $s->qty }} {{ $s->unit }}</td><td>{{ $s->min_qty }} {{ $s->unit }}</td><td><span class="tag {{ $s->low?'r':'g' }}">{{ $s->low?'LOW STOCK':'OK' }}</span></td>
<td class="inl"><form method="post" action="{{ url('admin/stock/'.$s->id) }}">@csrf<input name="qty" type="number" step="0.01" min="0" value="{{ $s->qty }}" style="width:80px"><input name="min_qty" type="number" step="0.01" min="0" value="{{ $s->min_qty }}" style="width:80px"><button class="btn sm">Save</button></form>
<form method="post" action="{{ url('admin/stock/'.$s->id) }}">@csrf @method('DELETE')<button class="btn sm red">✕</button></form></td></tr>
@empty<tr><td colspan="5">No stock items yet.</td></tr>@endforelse</table></div></div>@endsection
