@extends('layouts.portal')@section('title','Change Password')@section('content')
<div class="fgrid"><div class="panel"><h3>🔑 Change your password</h3><p class="note">Use a strong password with a letter, a number and a special character (@ $ ! % * # ?), minimum 6 characters.</p>
<form method="post" action="{{ url('change-password') }}">@csrf
<label>Current password *<input type="password" name="current" required></label>
<label>New password *<input type="password" name="new" required></label>
<label>Confirm new password *<input type="password" name="new_confirmation" required></label>
<button class="btn">Update Password</button></form></div></div>@endsection
