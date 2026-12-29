@extends('layouts.portal')@section('title','Holiday List')@section('content')
<form method="post" class="filters" action="{{ url('admin/holidays') }}">@csrf<input name="name" placeholder="Holiday name"><input type="date" name="hdate"><button class="btn">+ Add Holiday</button></form>
<div class="tw"><table><tr><th>Holiday Name</th><th>Holiday Date</th><th>Day</th><th></th></tr><tr><td>Weekly Off</td><td colspan="2">Every Tuesday</td><td></td></tr>
@foreach($rows as $r)<tr><td>{{ $r->name }}</td><td>{{ $r->hdate->format('d/m/Y') }}</td><td>{{ $r->hdate->format('l') }}</td><td><form method="post" action="{{ url('admin/holidays/'.$r->id) }}">@csrf @method('DELETE')<button class="btn sm red">Delete</button></form></td></tr>@endforeach</table></div>@endsection
