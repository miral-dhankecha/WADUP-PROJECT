<!DOCTYPE html><meta charset="utf-8"><title>Bill #{{ $o->id }}</title><body style="font-family:sans-serif;max-width:420px;margin:20px auto">
<h2>{{ config('celestial.name') }}</h2><p>Bill #{{ $o->id }} · Table {{ $o->table_no }} · {{ $o->created_at }}</p><table width="100%">@foreach($o->items as $i)<tr><td>{{ $i->name }} × {{ $i->qty }}</td><td align="right">₹{{ number_format($i->qty*$i->price,2) }}</td></tr>@endforeach</table><hr>
<p>Subtotal ₹{{ $o->subtotal }}<br>Tax ₹{{ $o->tax }}<br><b>Total ₹{{ $o->total }}</b></p><button onclick="print()">Print / Save PDF</button></body>
