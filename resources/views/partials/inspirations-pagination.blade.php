<div class="pagination-info text-center mb-3">
    Mostrando <strong>{{ $inspirations->firstItem() }}</strong> a <strong>{{ $inspirations->lastItem() }}</strong> de <strong>{{ $inspirations->total() }}</strong> inspiraciones
  </div>
  
  @if($inspirations->hasPages())
  <nav aria-label="Paginación">
    <ul class="pagination-comparador">
      @if ($inspirations->onFirstPage())
        <li class="disabled"><span>‹</span></li>
      @else
        <li><a href="#" class="pagination-link" data-page="{{ $inspirations->currentPage() - 1 }}">‹</a></li>
      @endif
  
      @php
        $currentPage = $inspirations->currentPage();
        $lastPage = $inspirations->lastPage();
        $showPages = [1];
        for ($i = max(2, $currentPage - 1); $i <= min($lastPage - 1, $currentPage + 1); $i++) {
            $showPages[] = $i;
        }
        if ($lastPage > 1) $showPages[] = $lastPage;
        $showPages = array_unique($showPages);
        sort($showPages);
      @endphp
  
      @foreach($showPages as $idx => $page)
        @if($idx > 0 && $showPages[$idx - 1] != $page - 1)
          <li class="dots"><span>...</span></li>
        @endif
        
        @if ($page == $currentPage)
          <li class="active"><span>{{ $page }}</span></li>
        @else
          <li><a href="#" class="pagination-link" data-page="{{ $page }}">{{ $page }}</a></li>
        @endif
      @endforeach
  
      @if ($inspirations->hasMorePages())
        <li><a href="#" class="pagination-link" data-page="{{ $inspirations->currentPage() + 1 }}">›</a></li>
      @else
        <li class="disabled"><span>›</span></li>
      @endif
    </ul>
  </nav>
  @endif