@extends('site.layout')@section('title','Book a Table - Celestial Dynasty')@section('heading','Reserve Your Table')@section('sub','We are closed every Tuesday and on announced holidays')
@section('content')
<div class="panel"><form method="post" action="{{ url('reserve') }}">@csrf
<label>Your name *<input name="name" value="{{ old('name') }}" required></label>
<label>Phone number (10 digits) *<input name="phone" digits="10" pattern="[0-9]{10}" value="{{ old('phone') }}" required></label>
<label>Number of guests *<input name="guests" type="number" min="1" max="20" value="{{ old('guests',2) }}" required></label>
<label>Date *<input name="res_date" type="date" min="{{ today()->toDateString() }}" value="{{ old('res_date',today()->toDateString()) }}" required></label>
<label>Time *<select name="res_time">@foreach(['12:00','12:30','13:00','13:30','14:00','18:00','18:30','19:00','19:30','20:00','20:30','21:00','21:30'] as $t)<option value="{{ $t }}:00" {{ old('res_time')==$t.':00'?'selected':'' }}>{{ \Carbon\Carbon::parse($t)->format('h:i A') }}</option>@endforeach</select></label>
<label>Special requests<textarea name="notes" rows="2">{{ old('notes') }}</textarea></label>
<button class="btn big">📅 Request Reservation</button> <a class="btn line" href="{{ url('/') }}">Back</a>
</form></div>
@endsection
