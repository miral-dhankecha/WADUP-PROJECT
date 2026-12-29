@if($i->image)<img class="{{ $c }}" src="{{ asset('uploads/'.$i->image) }}" alt="{{ $i->name }}" loading="lazy">@else<div class="{{ $c }}">{{ $i->emoji }}</div>@endif
