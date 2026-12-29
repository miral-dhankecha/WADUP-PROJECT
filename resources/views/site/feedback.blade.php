@extends('site.layout')@section('title','Feedback - Celestial Dynasty')@section('heading','How was your visit?')@section('sub','Your rating helps our kitchen and service team improve')
@section('content')
<div class="panel"><form method="post" action="{{ url('feedback/send') }}">@csrf
@if($table_no)<input type="hidden" name="table_no" value="{{ $table_no }}">@endif
@if($order_id)<input type="hidden" name="order_id" value="{{ $order_id }}">@endif
<label>Your name<input name="name" value="{{ old('name') }}" maxlength="80"></label>
<label>Phone (optional)<input name="phone" value="{{ old('phone') }}" pattern="[0-9]{10}" maxlength="10"></label>
<label>Rating *<select name="rating" required><option value="">Choose rating</option>@foreach([5=>'5 ★★★★★ Excellent',4=>'4 ★★★★ Good',3=>'3 ★★★ Average',2=>'2 ★★ Needs improvement',1=>'1 ★ Poor'] as $v=>$l)<option value="{{ $v }}" {{ old('rating')==$v?'selected':'' }}>{{ $l }}</option>@endforeach</select></label>
<label>Comments<textarea name="comment" rows="4" maxlength="1000" placeholder="Tell us about the food, service or ambience...">{{ old('comment') }}</textarea></label>
<button class="btn big">⭐ Submit Feedback</button> <a class="btn line" href="{{ url('/') }}">Back</a>
</form></div>
@endsection
