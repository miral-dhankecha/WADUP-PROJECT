@extends('layouts.portal')@section('title','Orders & Billing')@section('head')<meta http-equiv="refresh" content="30">@endsection @section('content')
<div class="filters"><a class="btn" href="{{ url('reception/pos') }}">+ New Order</a><small class="mut" style="align-self:center">Auto-refreshes every 30 s · each dish goes to its own kitchen station</small></div>
<div class="ocards">@forelse($orders as $o)@include('reception._order',['o'=>$o])@empty<p>No orders yet.</p>@endforelse</div>{{ $orders->links() }}@endsection
