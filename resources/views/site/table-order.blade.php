@extends('site.layout')@section('title','Order from Table '.$table.' - Celestial Dynasty')@section('heading','Table '.$table.' — Order Directly')@section('sub','Select dishes below. Your order goes straight to our kitchen stations.')
@section('content')
@if($guest)<p class="msg ok">Welcome, {{ $guest->name }}! Your party of {{ $guest->guests }} is seated at {{ $table }}.</p>@endif
<form method="post" action="{{ url('table/'.$table) }}">@csrf
<div class="panel"><label>Your name (optional)<input name="customer" value="{{ old('customer') }}" placeholder="For the order slip"></label></div>
<input class="msearch" id="qrq" placeholder="🔍 Search dishes">
<div class="grid">@foreach($items as $i)<div class="dish" data-n="{{ strtolower($i->name) }}"><div class="pw">@include('partials.pic',['i'=>$i,'c'=>'foodpic'])</div><div class="db"><span class="cb">{{ $i->category }}</span><h4>{{ $i->name }} <i class="veg"></i></h4><p>{{ $i->description }}</p><div class="pr">₹{{ number_format($i->price,0) }}<span class="stepper"><button type="button" data-minus="{{ $i->id }}">−</button><input type="number" name="qty[{{ $i->id }}]" id="q_{{ $i->id }}" value="{{ old('qty.'.$i->id,0) }}" min="0" max="50" data-price="{{ $i->price }}"><button type="button" data-plus="{{ $i->id }}">+</button></span></div></div></div>@endforeach</div>
<div class="panel" style="position:sticky;bottom:0;margin-top:20px;display:flex;justify-content:space-between;align-items:center;gap:12px"><div>Subtotal <b id="sub">₹0</b> · GST {{ $tax }}% <b id="tax">₹0</b> · <b id="tot">₹0</b></div>
<button class="btn big" type="submit">🛎️ Place Order</button></div>
</form>
<script>function calc(){var s=0;document.querySelectorAll('input[data-price]').forEach(function(x){s+=((+x.value)||0)*(+x.dataset.price)});var t=Math.round(s*{{ $tax }})/100;document.getElementById('sub').textContent='₹'+s.toFixed(2);document.getElementById('tax').textContent='₹'+t.toFixed(2);document.getElementById('tot').textContent='₹'+(s+t).toFixed(2)}
document.querySelectorAll('[data-plus]').forEach(function(b){b.onclick=function(){var x=document.getElementById('q_'+b.dataset.plus);x.value=Math.min(50,(+x.value||0)+1);calc()}});
document.querySelectorAll('[data-minus]').forEach(function(b){b.onclick=function(){var x=document.getElementById('q_'+b.dataset.minus);x.value=Math.max(0,(+x.value||0)-1);calc()}});
document.querySelectorAll('input[data-price]').forEach(function(x){x.oninput=calc});calc();
document.getElementById('qrq').oninput=function(e){var q=e.target.value.toLowerCase();document.querySelectorAll('.grid .dish').forEach(function(d){d.style.display=d.dataset.n.includes(q)?'':'none'})};</script>
@endsection
