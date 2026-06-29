@if ($paginator->hasPages())
<nav class="kb-pagination" aria-label="Pagination">

  @if ($paginator->onFirstPage())
    <span class="kb-page-btn kb-page-nav disabled" aria-disabled="true">
      <span class="material-symbols-outlined">chevron_left</span>
      Prev
    </span>
  @else
    <a href="{{ $paginator->previousPageUrl() }}" class="kb-page-btn kb-page-nav" rel="prev">
      <span class="material-symbols-outlined">chevron_left</span>
      Prev
    </a>
  @endif

  @foreach ($elements as $element)
    @if (is_string($element))
      <span class="kb-page-btn kb-page-ellipsis">{{ $element }}</span>
    @endif
    @if (is_array($element))
      @foreach ($element as $page => $url)
        @if ($page == $paginator->currentPage())
          <span class="kb-page-btn active" aria-current="page">{{ $page }}</span>
        @else
          <a href="{{ $url }}" class="kb-page-btn">{{ $page }}</a>
        @endif
      @endforeach
    @endif
  @endforeach

  @if ($paginator->hasMorePages())
    <a href="{{ $paginator->nextPageUrl() }}" class="kb-page-btn kb-page-nav" rel="next">
      Next
      <span class="material-symbols-outlined">chevron_right</span>
    </a>
  @else
    <span class="kb-page-btn kb-page-nav disabled" aria-disabled="true">
      Next
      <span class="material-symbols-outlined">chevron_right</span>
    </span>
  @endif

</nav>
@endif
