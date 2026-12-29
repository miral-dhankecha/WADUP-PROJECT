@extends('layouts.portal')@section('title','Customer Feedback')@section('content')
<div class="panel"><h3>⭐ Guest feedback &amp; ratings</h3><p class="note">Average rating: <b>{{ $avg }} ★</b> from {{ $count }} reviews.</p></div>
<div class="panel tw"><table><tr><th>When</th><th>Guest</th><th>Table / Order</th><th>Rating</th><th>Comment</th></tr>
@forelse($rows as $f)<tr><td>{{ $f->created_at->format('d M Y, h:i') }}</td><td>{{ $f->name??'Guest' }}<br><small>{{ $f->phone }}</small></td><td>{{ $f->table_no??'—' }} {{ $f->order_id?'/#'.$f->order_id:'' }}</td><td>{{ str_repeat('★',$f->rating) }}{{ str_repeat('☆',5-$f->rating) }}</td><td>{{ $f->comment??'—' }}</td></tr>
@empty<tr><td colspan="5">No feedback yet.</td></tr>@endforelse</table></div>{{ $rows->links() }}@endsection
