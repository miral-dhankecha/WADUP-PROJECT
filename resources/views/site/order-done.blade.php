@extends('site.layout')@section('title','Order Placed - Celestial Dynasty')@section('heading','✅ Order Sent to the Kitchen!')@section('sub','Order #'.$order->id.' · Table '.$table)
@section('content')
<div class="panel"><h3>Order summary</h3><table><tr><th>Dish</th><th>Qty</th><th>Price</th></tr>@foreach($order->items as $i)<tr><td>{{ $i->name }}</td><td>{{ $i->qty }}</td><td>₹{{ number_format($i->qty*$i->price,2) }}</td></tr>@endforeach
<tr><td colspan="2"><b>Subtotal + {{ config('celestial.tax') }}% GST</b></td><td><b>₹{{ number_format($order->total,2) }}</b></td></tr></table>
<p class="note" style="margin-top:14px">Our chefs are preparing your food. You can pay at reception after your meal.</p>
<div class="inl"><a class="btn" href="{{ url('table/'.$table) }}">Order More</a><a class="btn line" href="{{ url('feedback?table='.urlencode($table).'&order='.$order->id) }}">⭐ Give Feedback</a><a class="btn line" href="{{ url('/') }}">Home</a></div></div>
@endsection
