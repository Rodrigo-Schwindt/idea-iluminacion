<div class="px-[26px] mx-auto mt-[114px] max-[1199px]:px-4 perf-anim">
  <form method="GET" action="{{ route('client.proceso-compra') }}">
    <div class="flex justify-between items-center mb-5 gap-[19px] max-[1199px]:flex-col max-[1199px]:gap-[12px]">
      <div class="w-full">
        <input type="text" name="nombre" class="form-control w-full h-[52px] rounded-[5px] bg-[#F7F7F7] placeholder-[#333] placeholder:text-[22px] font-light leading-normal border-0" 
          placeholder="Nombre" 
          value="{{ request('nombre') }}">
      </div>
      <div class="w-full">
        <input type="text" name="articulo" class="form-control w-full h-[52px] rounded-[5px] bg-[#F7F7F7] placeholder-[#333] placeholder:text-[22px] font-light leading-normal border-0" 
          placeholder="Artículo" 
          value="{{ request('articulo') }}">
      </div>
      
      <div class="w-full relative custom-select-container">
        <div class="custom-select-trigger w-full h-[52px] rounded-[5px] bg-[#F7F7F7] text-[#333] text-[22px] font-light flex justify-between items-center px-3 cursor-pointer">
          <span class="selected-text">{{ request('tipo_uso') ?: 'Tipo de uso' }}</span>
          <svg class="arrow-icon transition-transform duration-300" width="18" height="9" viewBox="0 0 18 9" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M8.00016 8.64216L-7.55415e-08 1.72819L1.99969 -6.99396e-07L9 6.04988L16.0003 -8.7409e-08L18 1.72819L9.99984 8.64216C9.73464 8.87128 9.375 9 9 9C8.625 9 8.26536 8.87128 8.00016 8.64216Z" fill="#BC6935"/>
          </svg>
        </div>
        <input type="hidden" name="tipo_uso" value="{{ request('tipo_uso') }}">
        <div class="custom-options hidden absolute z-50 w-full mt-1 bg-[#F7F7F7] rounded-[5px] shadow-lg max-h-[250px] overflow-y-auto">
          <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer" data-value="">Tipo de uso</div>
          @foreach($tiposUso as $uso)
            <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer" data-value="{{ $uso }}">{{ $uso }}</div>
          @endforeach
        </div>
      </div>

      <div class="w-full relative custom-select-container">
        <div class="custom-select-trigger w-full h-[52px] rounded-[5px] bg-[#F7F7F7] text-[#333] text-[22px] font-light flex justify-between items-center px-3 cursor-pointer">
          <span class="selected-text">{{ request('color') ?: 'Colores' }}</span>
          <svg class="arrow-icon transition-transform duration-300" width="18" height="9" viewBox="0 0 18 9" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M8.00016 8.64216L-7.55415e-08 1.72819L1.99969 -6.99396e-07L9 6.04988L16.0003 -8.7409e-08L18 1.72819L9.99984 8.64216C9.73464 8.87128 9.375 9 9 9C8.625 9 8.26536 8.87128 8.00016 8.64216Z" fill="#BC6935"/>
          </svg>
        </div>
        <input type="hidden" name="color" value="{{ request('color') }}">
        <div class="custom-options hidden absolute z-50 w-full mt-1 bg-[#F7F7F7] rounded-[5px] shadow-lg max-h-[250px] overflow-y-auto">
          <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer" data-value="">Colores</div>
          @foreach($colores as $color)
            <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer" data-value="{{ $color }}">{{ $color }}</div>
          @endforeach
        </div>
      </div>

      <div class="w-full">
        <button type="submit" class="h-[44px] w-full rounded-[20px] bg-black/60 text-white text-center text-[15px] font-semibold leading-normal hover:bg-[#BC6935] transition-all duration-300">Buscar</button>
      </div>
    </div>
  </form>

  @if($products->count() > 0)
    <div class="mb-3 text-[#BC6935]">
      <small>Mostrando {{ $products->firstItem() }} a {{ $products->lastItem() }} de {{ $products->total() }} productos</small>
    </div>

    <div class="table-responsive rounded-t-[8px]">
      <table class="w-full">
        <thead class="bg-[#D9D9D9] h-[52px] text-black text-[16px] leading-normal" style="font-weight: 300;">
          <tr>
            <th class="border-0 w-[80px] p-1 "></th>
            <th class="border-0 p-1">Artículo</th>
            <th class="border-0 p-1 w-[350px]">Descripción</th>
            <th class="text-center border-0 p-1">Potencia</th>
            <th class="text-center border-0 p-1">Tempo color</th>
            <th class="text-center border-0 p-1">Color</th>
            <th class="text-center border-0 p-1">Estado</th>
            <th class="text-center border-0 p-1"></th>
          </tr>
        </thead>
        <tbody class="divide-y">
          @foreach($products as $product)
            @php
              $sampleRequest = null;
              if(Auth::guard('cliente')->check()) {
                $sampleRequest = $product->sampleRequests()
                    ->where('cliente_id', auth('cliente')->id())
                    ->whereIn('status', ['pendiente', 'aprobada', 'entregada'])
                    ->first();
              }
            @endphp
            <tr style="vertical-align:middle">
              <td class="w-[80px] min-w-[80px]">
                <img src="{{ $product->display_image ?: asset('img/placeholder.png') }}" alt="{{ $product->display_title }}" class="w-[79px] h-[79px] min-w-[79px] rounded-[8px] border border-[#D9D9D9] my-[9px] object-cover" style="flex-shrink:0;">
              </td>
              <td class="text-black text-[16px] font-semibold p-2">{{ $product->code }}</td>
              <td class="text-black text-[16px] font-light p-1">{{ $product->display_title }}</td>
              <td class="text-center text-black text-[16px] font-light p-1">
                {{ $product->pimcore_data['power'] ?? '-' }}{{ isset($product->pimcore_data['power']) ? 'W' : '' }}
              </td>
              <td class="text-center text-black text-[16px] font-light p-1">
                {{ $product->pimcore_data['colorK'] ?? '-' }}{{ isset($product->pimcore_data['colorK']) ? 'K' : '' }}
              </td>
              <td class="text-center text-black text-[16px] font-light p-1">
                {{ $product->pimcore_data['color'] ?? '-' }}
              </td>
              <td class="text-center">
                @if($sampleRequest)
                  @switch($sampleRequest->status)
                    @case('pendiente')
                      <span class="text-[#FFA500] font-semibold">Pendiente de aprobación</span>
                      @break
                    @case('aprobada')
                      <span class="text-[#0066CC] font-semibold">Aprobada</span>
                      @break
                    @case('entregada')
                      <span class="text-[#308C05] font-semibold">Muestra entregada</span>
                      @break
                  @endswitch
                @else
                  <span style="color: #308C05"><strong>Disponible</strong></span>
                @endif
              </td>
              <td class="text-center">
                @auth('cliente')
                  @if($product->sample_available)
                    @if($sampleRequest && in_array($sampleRequest->status, ['pendiente', 'aprobada']))
                      <button class="bg-gray-400 text-white px-4 py-2 btn cursor-not-allowed opacity-60" style="border-radius: 20px" disabled>
                        Solicitud enviada
                      </button>
                    @elseif($sampleRequest && $sampleRequest->status === 'entregada')
                      <span class="text-gray-400 text-[14px]">Muestra entregada</span>
                    @else
                      <button class="bg-[#D9D9D9] hover:bg-[#BC6935] text-white px-4 py-2 btn request-sample-btn transition-colors" 
                              style="border-radius: 20px" 
                              data-product-id="{{ $product->id }}"
                              type="button">
                        Pedir muestra
                      </button>
                    @endif
                  @else
                    <span class="text-gray-400 text-[14px]">No disponible</span>
                  @endif
                @else
                  <a href="{{ route('login') }}" class="bg-[#D9D9D9] hover:bg-[#BC6935] text-white px-4 py-2 btn transition-colors inline-block" style="border-radius: 20px">
                    Iniciar sesión
                  </a>
                @endauth
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="mt-8 flex flex-col items-center justify-center mb-[60px] gap-4">
      <nav class="flex items-center gap-1 sm:gap-2">
          @if ($products->onFirstPage())
              <span class="px-3 py-2 rounded-lg bg-gray-100 text-gray-400 cursor-not-allowed">
                  <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
              </span>
          @else
              <a href="{{ $products->previousPageUrl() }}" class="px-3 py-2 rounded-lg bg-[#F7F7F7] text-black hover:bg-[#BC6935] hover:text-white transition-all duration-300">
                  <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
              </a>
          @endif
  
          <div class="hidden sm:flex items-center gap-1">
              @foreach ($products->links()->elements as $element)
                  @if (is_string($element))
                      <span class="px-3 py-2 text-gray-400">{{ $element }}</span>
                  @endif
                  @if (is_array($element))
                      @foreach ($element as $page => $url)
                          @if ($page == $products->currentPage())
                              <span class="px-4 py-2 rounded-lg bg-[#BC6935] text-white font-medium shadow-sm">{{ $page }}</span>
                          @else
                              <a href="{{ $url }}" class="px-4 py-2 rounded-lg bg-[#F7F7F7] text-black hover:bg-[#D9D9D9] transition-colors">{{ $page }}</a>
                          @endif
                      @endforeach
                  @endif
              @endforeach
          </div>
  
          <div class="flex sm:hidden px-4 py-2 rounded-lg bg-[#BC6935] text-white font-medium">
              {{ $products->currentPage() }} / {{ $products->lastPage() }}
          </div>
  
          @if ($products->hasMorePages())
              <a href="{{ $products->nextPageUrl() }}" class="px-3 py-2 rounded-lg bg-[#F7F7F7] text-black hover:bg-[#BC6935] hover:text-white transition-all duration-300">
                  <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
              </a>
          @else
              <span class="px-3 py-2 rounded-lg bg-gray-100 text-gray-400 cursor-not-allowed">
                  <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
              </span>
          @endif
      </nav>
  
      <div class="text-[13px] text-gray-500 sm:hidden">
          Mostrando {{ $products->firstItem() }}-{{ $products->lastItem() }} de {{ $products->total() }}
      </div>
    </div>

  @else
    <div class="alert alert-info text-center mt-10">
      No se encontraron productos con los filtros seleccionados.
    </div>
  @endif
</div>

@push('css')
<style>
  .form-control::placeholder { color: #B1B1B1 !important; }
  .form-control:focus { background-color: #F7F7F7; border-color: #BC6935; outline: 0; box-shadow: 0 0 0 0.2rem rgba(188, 105, 53, 0.25); }
  .custom-options { border: 1px solid #e5e7eb; }
  .custom-options::-webkit-scrollbar { width: 5px; }
  .custom-options::-webkit-scrollbar-thumb { background: #BC6935; border-radius: 5px; }
  .rotate-180 { transform: rotate(180deg); }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  const customSelects = document.querySelectorAll('.custom-select-container');

  customSelects.forEach(container => {
    const trigger = container.querySelector('.custom-select-trigger');
    const optionsMenu = container.querySelector('.custom-options');
    const arrow = container.querySelector('.arrow-icon');
    const hiddenInput = container.querySelector('input[type="hidden"]');
    const selectedText = container.querySelector('.selected-text');

    trigger.addEventListener('click', () => {
      const isOpen = !optionsMenu.classList.contains('hidden');
      document.querySelectorAll('.custom-options').forEach(menu => menu.classList.add('hidden'));
      document.querySelectorAll('.arrow-icon').forEach(icon => icon.classList.remove('rotate-180'));
      
      if (!isOpen) {
        optionsMenu.classList.remove('hidden');
        arrow.classList.add('rotate-180');
      }
    });

    optionsMenu.querySelectorAll('.option').forEach(option => {
      option.addEventListener('click', () => {
        const val = option.dataset.value;
        const text = option.textContent;
        selectedText.textContent = text;
        hiddenInput.value = val;
        optionsMenu.classList.add('hidden');
        arrow.classList.remove('rotate-180');
      });
    });
  });

  document.addEventListener('click', (e) => {
    if (!e.target.closest('.custom-select-container')) {
      document.querySelectorAll('.custom-options').forEach(menu => menu.classList.add('hidden'));
      document.querySelectorAll('.arrow-icon').forEach(icon => icon.classList.remove('rotate-180'));
    }
  });

  document.querySelectorAll('.request-sample-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      const productId = this.dataset.productId;
      const button = this;
      
      if(confirm('¿Deseas solicitar una muestra de este producto?')) {
        button.disabled = true;
        button.textContent = 'Enviando...';
        
        fetch('{{ route("sample-request.store") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          },
          credentials: 'same-origin',
          body: JSON.stringify({
            product_id: productId
          })
        })
        .then(async response => {
          const contentType = response.headers.get('content-type') || '';
          let data;

          if (contentType.includes('application/json')) {
            data = await response.json();
          } else {
            const text = await response.text();
            console.error('Respuesta no JSON:', text);
            data = { error: `Error al solicitar muestra (${response.status})` };
          }

          if (!response.ok) {
            throw new Error(data.error || data.message || 'Error al solicitar muestra');
          }

          return data;
        })
        .then(data => {
          if(data.success) {
            alert(data.message);
            location.reload();
          } else {
            alert(data.error || data.message || 'Error al solicitar muestra');
            button.disabled = false;
            button.textContent = 'Pedir muestra';
          }
        })
        .catch(error => {
          console.error('Error:', error);
          alert(error.message || 'Error al procesar la solicitud');
          button.disabled = false;
          button.textContent = 'Pedir muestra';
        });
      }
    });
  });
});
</script>
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: {
          'itc': ['ITC Avant Garde', 'sans-serif'],
        },
        contrast: {
          155: '1.55',
        }
      }
    }
  }
</script>
@endpush
