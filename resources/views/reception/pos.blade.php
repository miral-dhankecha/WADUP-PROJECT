@extends('layouts.portal')@section('title','New Order (POS)')@section('content')
<form method="post" action="{{ url('reception/pos') }}" id="pf">@csrf<div class="pos"><div>
<div class="filters"><input id="ps" placeholder="🔍 Search dishes..."><select id="pc"><option value="">All categories</option>@foreach(\App\Models\MenuItem::categories() as $c)<option>{{ $c }}</option>@endforeach</select></div>
<div class="pgrid">@foreach($items as $i)<div class="pcard" data-n="{{ strtolower($i->name) }}" data-c="{{ $i->category }}" data-name="{{ $i->name }}" data-p="{{ $i->price }}">@include('partials.pic',['i'=>$i,'c'=>'foodpic'])<div class="pb"><b>{{ $i->name }}</b><small>₹{{ number_format($i->price,0) }} · {{ $i->category }}</small>
<div class="stepper"><button type="button" data-d="-1">−</button><input name="qty[{{ $i->id }}]" value="{{ old('qty.'.$i->id,0) }}" readonly><button type="button" data-d="1">+</button></div></div></div>@endforeach</div></div>
<div class="panel cart"><h3>🧾 Table</h3><input name="table_no" placeholder="Table no. (e.g. T4)" value="{{ old('table_no') }}" required><div id="lines"><p class="note">No items yet.</p></div>
<div class="tot"><span>Sub total</span><span id="sub">₹0</span></div><div class="tot"><span>GST {{ $tax }}%</span><span id="tx">₹0</span></div><div class="tot g2"><span>Total</span><span id="tt">₹0</span></div><button class="btn big" style="width:100%;margin-top:10px">Place Order → Kitchen</button></div></div></form>
<script>var cards=[].slice.call(document.querySelectorAll('.pcard')),tax={{ $tax }};
function calc(){var h='',s=0;cards.forEach(function(c){var q=+c.querySelector('input').value;c.classList.toggle('sel',q>0);if(q){var l=q*c.dataset.p;s+=l;h+='<div class="cl"><span>'+q+' × '+c.dataset.name+'</span><span>₹'+l+'</span></div>'}});
document.getElementById('lines').innerHTML=h||'<p class="note">No items yet.</p>';var t=Math.round(s*tax)/100;document.getElementById('sub').textContent='₹'+s;document.getElementById('tx').textContent='₹'+t.toFixed(2);document.getElementById('tt').textContent='₹'+(s+t).toFixed(2)}
cards.forEach(function(c){c.querySelectorAll('button').forEach(function(b){b.onclick=function(){var i=c.querySelector('input');i.value=Math.max(0,Math.min(50,+i.value+ +b.dataset.d));calc()}})});
function f(){var q=document.getElementById('ps').value.toLowerCase(),k=document.getElementById('pc').value;cards.forEach(function(c){c.style.display=(c.dataset.n.includes(q)&&(!k||c.dataset.c==k))?'':'none'})}
document.getElementById('ps').oninput=f;document.getElementById('pc').onchange=f;calc();</script>@endsection
