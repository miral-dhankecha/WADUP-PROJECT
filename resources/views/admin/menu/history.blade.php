@extends('layouts.portal')@section('title','Price History — '.$item->name)@section('content')
<div class="panel"><h3>📈 Price &amp; change history: {{ $item->name }}</h3><p class="note">Every price change is recorded with the employee who made it. <a href="{{ route('menu.edit',$item) }}">Edit item</a> · <a href="{{ route('menu.index') }}">← Back to Menu</a></p></div>
<div class="panel tw"><table><tr><th>Changed at</th><th>Old price</th><th>New price</th><th>Changed by</th></tr>
@forelse($rows as $h)<tr><td>{{ $h->changed_at->format('d M Y, h:i A') }}</td><td>{{ $h->old_price!==null?'₹'.number_format($h->old_price,2):'— (initial)' }}</td><td><b>₹{{ number_format($h->new_price,2) }}</b></td><td>{{ $h->changed_by }}</td></tr>
@empty<tr><td colspan="4">No price history yet.</td></tr>@endforelse</table></div>{{ $rows->links() }}@endsection
