<div class="panel tw"><h3>📅 Next 14 days — leave &amp; attendance</h3><table class="plan"><tr><th>Date</th><th>On leave</th><th style="min-width:160px">Attendance</th></tr>
@foreach($planner as $p)<tr><td>{{ $p['date']->format('D, d M') }}</td>
@if($p['closed'])<td colspan="2"><span class="tag st0">Closed (Tuesday / holiday)</span></td>
@else<td>{{ $p['on'] }} / {{ $p['cap'] }} <span class="tag {{ $p['on']>=$p['cap']?'r':'g' }}">{{ $p['on']>=$p['cap']?'Full':'Open' }}</span>@if($p['names'])<br><small>{{ implode(', ',$p['names']) }}</small>@endif</td>
<td><div class="prog {{ $p['att']<config('celestial.min_attendance')?'warn':'' }}"><i data-w="{{ $p['att'] }}" style="width:{{ $p['att'] }}%"></i></div><small>{{ $p['att'] }}%</small></td>@endif</tr>@endforeach</table></div>
