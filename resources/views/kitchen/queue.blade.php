@extends('layouts.portal')@section('title',$name.' Kitchen')@section('head')<meta http-equiv="refresh" content="20">@endsection @section('content')
@if(session('role')=='admin')<div class="chips">@foreach(config('celestial.stations') as $k=>$n)<a href="{{ url('kitchen?station='.$k) }}" class="{{ $station==$k?'on':'' }}">{{ $n }}</a>@endforeach</div>@endif
<div class="welcome"><div><h2>👨‍🍳 {{ $name }}</h2><small style="color:#fffa">Only dishes for this station appear here · refreshes every 20 s · {{ $doneToday }} served today</small></div></div>
@php $cols=['New orders'=>[$pending,'p'],'Preparing'=>[$preparing,''],'Ready for pickup'=>[$ready,'r']];@endphp
<div class="kb">@foreach($cols as $title=>[$list,$cls])<div class="kcol"><h3>{{ $title }} <span class="tag {{ $cls=='p'?'r':($cls=='r'?'g':'o') }}">{{ $list->count() }}</span></h3>
@forelse($list as $it)<div class="kcard {{ $cls }}"><div style="display:flex;justify-content:space-between"><span class="q">{{ $it->qty }} ×</span><b>Table {{ $it->order->table_no }}</b></div><div style="font-size:17px;font-weight:600">{{ $it->name }}</div><small>Order #{{ $it->order_id }} · {{ $it->order->created_at->diffForHumans(null,true) }} ago</small>
<div class="inl" style="margin-top:8px">@if($it->status=='pending')<form method="post" action="{{ url('kitchen/items/'.$it->id.'/start') }}">@csrf<button class="btn sm gold">▶ Start</button></form>@endif
@if($it->status!='ready')<form method="post" action="{{ url('kitchen/items/'.$it->id.'/ready') }}">@csrf<button class="btn sm">✔ Mark ready</button></form>@else<span class="tag g">Waiting for reception</span>@endif</div></div>
@empty<p class="note">Nothing here.</p>@endforelse</div>@endforeach</div>@endsection
