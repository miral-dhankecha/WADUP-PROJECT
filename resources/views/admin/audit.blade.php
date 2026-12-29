@extends('layouts.portal')@section('title','Audit Log')@section('content')
<div class="panel"><h3>📜 Audit log</h3><p class="note">Immutable record of menu changes, price updates, logins, leave decisions and stock changes.</p>
<form class="filters" method="get"><select name="action"><option value="">All actions</option>@foreach(['create','update','delete','restore','force_delete','login','logout','password_reset','password_change','api_create','api_update','api_delete'] as $a)<option {{ request('action')==$a?'selected':'' }}>{{ $a }}</option>@endforeach</select>
<input name="emp" placeholder="Employee ID" value="{{ request('emp') }}"><button class="btn">Filter</button><a class="btn gray" href="{{ url('admin/audit') }}">Clear</a></form></div>
<div class="panel tw"><table><tr><th>When</th><th>Employee</th><th>Action</th><th>Subject</th><th>Details</th></tr>
@forelse($rows as $l)<tr><td>{{ $l->created_at->format('d M Y, h:i A') }}</td><td>{{ $l->emp_id??'—' }}</td><td><span class="tag {{ in_array($l->action,['delete','force_delete'])?'r':'g' }}">{{ $l->action }}</span></td><td>{{ $l->subject }} #{{ $l->subject_id??'—' }}</td><td>{{ $l->summary }}</td></tr>
@empty<tr><td colspan="5">No log entries found.</td></tr>@endforelse</table></div>{{ $rows->links() }}@endsection
