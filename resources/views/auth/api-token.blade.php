@extends('layouts.portal')@section('title','REST API Token')@section('content')
<div class="panel"><h3>🔌 REST API access</h3><p class="note">The public menu is available at <code>GET {{ url('api/menu') }}</code> (supports <code>q</code>, <code>category</code>, <code>available</code>, <code>per_page</code>). Writes require an Admin Bearer token.</p>
@if($token)<p><b>Your API token:</b> <code style="word-break:break-all">{{ $token }}</code></p>@endif
<form method="post" action="{{ url('admin/api-token') }}">@csrf<button class="btn">{{ $token?'Rotate / Generate New Token':'Generate API Token' }}</button></form>
<p class="note" style="margin-top:14px">Example: <code>curl -H "Authorization: Bearer YOUR_TOKEN" -X POST {{ url('api/menu') }} -d "name=New Dish&category_id=1&description=Tasty&price=120"</code></p></div>@endsection
