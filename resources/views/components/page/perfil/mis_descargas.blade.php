<div class="px-[26px] mx-auto mt-[78px] max-[1199px]:px-4">
  <h2 class="pb-2 mb-[31px] text-black text-[36px] font-light leading-normal border-b border-[#222] max-[1199px]:text-[26px]">Mis Descargas</h2>

  @if($downloads->count() > 0)
      <ul class="p-0 perf-anim" style="list-style: none">
          @foreach($downloads as $download)
              <li class="pb-[21px] mb-4 flex justify-between items-center" style="border-bottom: 1px solid rgba(155, 155, 155, 0.46);">
                  <div class="flex items-center">
                      @php
                          $extension = strtolower(pathinfo($download->file_name, PATHINFO_EXTENSION));
                          $iconMap = [
                              'pdf' => '/PDF.png',
                              'doc' => 'img/3948b4c5191e74ea05c4d5891aa7a711680726d6.png',
                              'docx' => 'img/3948b4c5191e74ea05c4d5891aa7a711680726d6.png',
                              'xls' => 'img/428ef5dbf74f461016f68454a67dea163f0b3bd0.png',
                              'xlsx' => 'img/428ef5dbf74f461016f68454a67dea163f0b3bd0.png',
                              'zip' => 'img/428ef5dbf74f461016f68454a67dea163f0b3bd0.png',
                              'rar' => 'img/428ef5dbf74f461016f68454a67dea163f0b3bd0.png',
                          ];
                          $icon = $iconMap[$extension] ?? '/IES.png';
                      @endphp
                      
                      <img class="h-[30px] w-auto object-contain mr-[20px]" src="{{ asset($icon) }}" alt="Archivo">
                      
                      <div>
                          <div class="text-black text-[20px] font-normal leading-normal">{{ $download->title }}</div>
                      </div>
                  </div>
                  
                  <a href="{{ route('cliente.download', $download->id) }}" 
                     class="inline-block pr-[32px]"
                     title="Descargar {{ $download->title }}">
                      <img class="img-icon" 
                           src="{{ asset('img/71dd8c1719ba0204af9e0d8f3ec5b4ccf76d36ee.png') }}" 
                           alt="Descargar">
                  </a>
              </li>
          @endforeach
      </ul>

      @if($downloads->total() > 10)
          <div class="downloads-pagination-wrapper">
              <div class="pagination-info text-center mb-3">
                  Mostrando <strong>{{ $downloads->firstItem() }}</strong> a <strong>{{ $downloads->lastItem() }}</strong> de <strong>{{ $downloads->total() }}</strong> descargas
              </div>

              @if($downloads->hasPages())
                  <nav aria-label="Paginacion de descargas">
                      <ul class="pagination-comparador">
                          @if ($downloads->onFirstPage())
                              <li class="disabled"><span>&lsaquo;</span></li>
                          @else
                              <li><a href="{{ $downloads->previousPageUrl() }}">&lsaquo;</a></li>
                          @endif

                          @php
                              $currentPage = $downloads->currentPage();
                              $lastPage = $downloads->lastPage();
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
                                  <li><a href="{{ $downloads->url($page) }}">{{ $page }}</a></li>
                              @endif
                          @endforeach

                          @if ($downloads->hasMorePages())
                              <li><a href="{{ $downloads->nextPageUrl() }}">&rsaquo;</a></li>
                          @else
                              <li class="disabled"><span>&rsaquo;</span></li>
                          @endif
                      </ul>
                  </nav>
              @endif
          </div>
      @endif
  @else
      <div class="text-center py-8 text-gray-500">
          <p class="text-lg">No tienes archivos disponibles para descargar</p>
      </div>
  @endif
    <script src="https://cdn.tailwindcss.com"></script>

<script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: {
          montserrat: ['Montserrat', 'sans-serif'],
          inter: ['Inter', 'sans-serif'],
        },
        contrast: {
          155: '1.55',
        }
      }
    }
  }
</script>
</div>

@push('css')
<style>
  .downloads-pagination-wrapper {
    margin: 28px 0 60px;
  }

  .pagination-comparador {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    padding: 0;
    list-style: none;
    margin: 20px 0;
  }

  .pagination-comparador a,
  .pagination-comparador span {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 36px;
    height: 36px;
    padding: 0 12px;
    color: #757575;
    text-decoration: none;
    font-size: 14px;
    border-radius: 50%;
    transition: all 0.2s ease;
    border: 1px solid transparent;
  }

  .pagination-comparador a:hover {
    color: #BC6935;
    background: rgba(188, 105, 53, 0.05);
    border-color: rgba(188, 105, 53, 0.2);
  }

  .pagination-comparador .active span {
    color: #FFFFFF;
    background: #BC6935;
    border-color: #BC6935;
  }

  .pagination-comparador .disabled span {
    color: #D9D9D9;
  }

  .pagination-info {
    color: #757575;
    font-size: 14px;
  }
</style>
@endpush
