@if($paginator->hasPages())
<nav class="pg" role="navigation" aria-label="Pagination">
 @if($paginator->onFirstPage())<span class="pn off">← Prev</span>@else<a class="pn" href="{{ $paginator->previousPageUrl() }}" rel="prev">← Prev</a>@endif
 @foreach($elements as $element)
  @if(is_string($element))<span class="dots">…</span>@endif
  @if(is_array($element))@foreach($element as $page=>$url)@if($page==$paginator->currentPage())<span class="n on" aria-current="page">{{ $page }}</span>@else<a class="n" href="{{ $url }}">{{ $page }}</a>@endif @endforeach @endif
 @endforeach
 @if($paginator->hasMorePages())<a class="pn" href="{{ $paginator->nextPageUrl() }}" rel="next">Next →</a>@else<span class="pn off">Next →</span>@endif
</nav>
<p class="pginfo">Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}</p>
@endif
