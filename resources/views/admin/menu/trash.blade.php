@extends('layouts.portal')@section('title','Deleted Items & Price History')@section('content')
<div class="panel"><h3>Deleted items</h3>@forelse($rows as $m)<form class="inl" method="post" action="{{ url('admin/menu-restore/'.$m->id) }}">@csrf<span>{{ $m->name }}</span><button class="btn sm">Restore</button></form>@empty<p>None.</p>@endforelse</div>
<div class="panel"><h3>Price history</h3>@forelse($logs as $l)<p>{{ $l->changed_at }} · {{ $l->item }}: ₹{{ $l->old_price }} → ₹{{ $l->new_price }} ({{ $l->emp_id }})</p>@empty<p>No changes yet.</p>@endforelse</div>@endsection
