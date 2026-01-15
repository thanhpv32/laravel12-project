@if ($paginator->hasPages())
@if ($paginator->onFirstPage())
<div class="paginations-button">
  <a href="javascript:;">
    <svg width="10" height="10" viewBox="0 0 10 10" xmlns="http://www.w3.org/2000/svg">
      <g>
        <path d="M7.86133 9.28516C7.14704 7.49944 3.57561 5.71373 1.43276 4.99944C3.57561 4.28516 6.7899 3.21373 7.86133 0.713728"
        stroke-width="1.5" stroke-linecap="round">
        </path>
      </g>
    </svg>
    Prev
  </a>
</div>
@else
<div class="paginations-button">
  <a href="{{ $paginator->previousPageUrl() }}">
    <svg width="10" height="10" viewBox="0 0 10 10" xmlns="http://www.w3.org/2000/svg">
      <g>
        <path d="M7.86133 9.28516C7.14704 7.49944 3.57561 5.71373 1.43276 4.99944C3.57561 4.28516 6.7899 3.21373 7.86133 0.713728"
        stroke-width="1.5" stroke-linecap="round">
        </path>
      </g>
    </svg>
    Prev
  </a>
</div>
@endif
<ul class="paginations">
  @foreach ($elements as $element)
    
    @if (is_string($element))
      <li class="page-item">
        <a aria-label="Page {{ $page }}" aria-current="page" class=" current">
          {{ $element }}
        </a>
      </li>
    @endif

    @if (is_array($element))
      @foreach ($element as $page => $url)
        @if ($page == $paginator->currentPage())
        <li class="page-item">
          <a aria-label="Page {{ $page }}" aria-current="page" class=" current">
            {{ $page }}
          </a>
        </li>
        @else
        <li class="page-item">
          <a aria-label="Page {{ $page }}" class="" href="{{ $url }}">
            {{ $page }}
          </a>
        </li>

        @endif
      @endforeach
    @endif
  @endforeach

</ul>
@if ($paginator->hasMorePages())
<div class="paginations-button">
  <a href="{{ $paginator->nextPageUrl() }}">
    Next
    <svg width="10" height="10" viewBox="0 0 10 10" xmlns="http://www.w3.org/2000/svg">
      <g>
        <path d="M1.42969 9.28613C2.14397 7.50042 5.7154 5.7147 7.85826 5.00042C5.7154 4.28613 2.50112 3.21471 1.42969 0.714705"
        stroke-width="1.5" stroke-linecap="round">
        </path>
      </g>
    </svg>
  </a>
</div>
@else
<div class="paginations-button">
  <a href="javascript:;">
    Next
    <svg width="10" height="10" viewBox="0 0 10 10" xmlns="http://www.w3.org/2000/svg">
      <g>
        <path d="M1.42969 9.28613C2.14397 7.50042 5.7154 5.7147 7.85826 5.00042C5.7154 4.28613 2.50112 3.21471 1.42969 0.714705"
        stroke-width="1.5" stroke-linecap="round">
        </path>
      </g>
    </svg>
  </a>
</div>
@endif

@endif