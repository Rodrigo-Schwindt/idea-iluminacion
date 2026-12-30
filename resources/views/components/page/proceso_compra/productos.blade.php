<div class="max-w-[1224px] mx-auto mt-[114px] max-[1199px]:px-4">
  <form method="GET" action="{{ route('client.proceso-compra') }}">
    <div class="flex justify-between items-center mb-5 gap-[19px] max-[1199px]:flex-col max-[1199px]:gap-[12px]">
      <div class="w-full">
        <input type="text" name="nombre" class="form-control w-full h-[52px] rounded-[5px] bg-[#F7F7F7] text-[#333] text-[22px] font-light leading-normal border-0" 
          placeholder="Nombre" 
          value="{{ request('nombre') }}">
      </div>
      <div class="w-full">
        <input type="text" name="articulo" class="form-control w-full h-[52px] rounded-[5px] bg-[#F7F7F7] text-[#333] text-[22px] font-light leading-normal border-0" 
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
            <th class="border-0 w-[80px]"></th>
            <th class="border-0 p-3">Artículo</th>
            <th class="border-0 w-[420px] p-2">Descripción</th>
            <th class="border-0">Precio</th>
            <th class="border-0">% Desc.</th>
            <th class="border-0">Precio con desc.</th>
            <th class="text-center border-0">Cantidad</th>
            <th class="border-0"></th>
          </tr>
        </thead>
        <tbody class="divide-y">
          @foreach($products as $product)
            <tr style="vertical-align:middle">
              <td>
                <img src="{{ $product->display_image ?: asset('img/placeholder.png') }}" alt="{{ $product->display_title }}" class="w-[79px] h-[79px] rounded-[8px] border border-[#D9D9D9] my-[9px] object-cover">
              </td>
              <td class="text-black text-[16px] font-semibold p-3">{{ $product->code }}</td>
              <td class="w-[560px] text-black text-[16px] font-light p-2">{{ $product->display_title }}</td>
              <td class="text-black text-[16px] font-light">${{ number_format($product->price ?: 0, 2, ',', '.') }}</td>
              <td class="text-black text-[16px] font-light">-</td>
              <td class="text-black text-[16px] font-light">-</td>
              <td class="text-center">
                 <input type="number" name="cantidad" value="1" min="1" class="form-control mx-auto quantity-input" style="width:80px; border-radius: 40px; text-align: center;" data-product-id="{{ $product->id }}">
              </td>
              <td class="text-center">
                <button class="px-3 py-2 btn add-to-cart-btn" style="border-radius: 20px; color: #BC6935 !important; border: 1px solid #BC6935;" type="button" data-product-id="{{ $product->id }}">
                  <img src="{{ asset('img/Vector_compra.png') }}" alt="Comprar" class="img-fluid">
                </button>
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
  .img-muestra { width: 80px; height: 80px; object-fit: cover; border-radius: 4px; }
  .bg-gray-1 { background-color: #F7F7F7; }
  .table td, .table th { vertical-align: middle; }
  input[type="number"] { text-align: center; }
  .form-control::placeholder { color: #B1B1B1 !important; }
  .form-control:focus { background-color: #F7F7F7; border-color: #BC6935; outline: 0; box-shadow: 0 0 0 0.2rem rgba(188, 105, 53, 0.25); }
  .page-link { color: #BC6935; }
  .page-item.active .page-link { background-color: #BC6935; border-color: #BC6935; }
  .custom-options { border: 1px solid #e5e7eb; }
  .custom-options::-webkit-scrollbar { width: 5px; }
  .custom-options::-webkit-scrollbar-thumb { background: #BC6935; border-radius: 5px; }
  .rotate-180 { transform: rotate(180deg); }

  .custom-toast {
  position: fixed;
  top: 24px;
  right: 24px;
  background: white;
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
  padding: 0;
  border-radius: 16px;
  box-shadow: 
    0 20px 60px rgba(188, 105, 53, 0.15),
    0 8px 16px rgba(0, 0, 0, 0.08),
    0 0 0 1px rgba(188, 105, 53, 0.1);
  min-width: 380px;
  max-width: 420px;
  z-index: 9999;
  transform: translateX(500px) scale(0.9);
  opacity: 0;
  transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
  overflow: hidden;
  border:solid 2px #BC6935;


}

.custom-toast.show {
  transform: translateX(0) scale(1);
  opacity: 1;
}

.custom-toast.hide {
  transform: translateX(500px) scale(0.9);
  opacity: 0;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.6, 1);
}

.toast-content {
  display: flex;
  align-items: center;
  gap: 16px;
  padding: 20px;
  position: relative;
}

.toast-icon-wrapper {
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  animation: iconPop 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.toast-text {
  flex: 1;
  min-width: 0;
}

.toast-message {
  margin: 0;
  font-size: 15px;
  font-weight: 500;
  color: #BC6935;
  line-height: 1.5;
}

.close-toast {
  background: rgba(188, 105, 53, 0.08);
  border: none;
  cursor: pointer;
  padding: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 8px;
  transition: all 0.2s ease;
  color: #BC6935;
  flex-shrink: 0;
}

.close-toast:hover {
  background: rgba(188, 105, 53, 0.15);
}

.toast-progress {
  height: 4px;
  width: 100%;
  position: absolute;
  bottom: 0;
  left: 0;
  background: #BC6935;
  transform-origin: left;
}

@keyframes progress {
  from {
    transform: scaleX(1);
  }
  to {
    transform: scaleX(0);
  }
}

@keyframes iconPop {
  0% {
    transform: scale(0) rotate(-45deg);
    opacity: 0;
  }
  50% {
    transform: scale(1.1) rotate(5deg);
  }
  100% {
    transform: scale(1) rotate(0deg);
    opacity: 1;
  }
}

@media (max-width: 640px) {
  .custom-toast {
    left: 16px;
    right: 16px;
    min-width: auto;
    max-width: none;
    top: 80px;
    transform: translateY(-150px) scale(0.95);
  }
  
  .custom-toast.show {
    transform: translateY(0) scale(1);
  }
  
  .custom-toast.hide {
    transform: translateY(-150px) scale(0.95);
  }

  .toast-content {
    padding: 16px;
    gap: 12px;
  }

  .toast-message {
    font-size: 14px;
  }

}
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

  document.querySelectorAll('input[type="number"].quantity-input').forEach(input => {
    input.addEventListener('input', function() {
      if (this.value < 1) this.value = 1;
    });
  });

  document.querySelectorAll('.add-to-cart-btn').forEach(button => {
    button.addEventListener('click', function() {
      const productId = this.dataset.productId;
      const quantityInput = document.querySelector(`.quantity-input[data-product-id="${productId}"]`);
      const quantity = quantityInput ? parseInt(quantityInput.value) : 1;
      this.disabled = true;
      const originalContent = this.innerHTML;
      this.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

      fetch('{{ route("cart.add") }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ product_id: productId, quantity: quantity })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          showAlert('success', data.message);
          updateCartBadge(data.cart_count);
          if (quantityInput) quantityInput.value = 1;
        } else {
          showAlert('danger', data.message);
        }
      })
      .catch(error => {
        showAlert('danger', 'Error al agregar el producto al carrito');
      })
      .finally(() => {
        this.disabled = false;
        this.innerHTML = originalContent;
      });
    });
  });
});

function showAlert(type, message) {
  const alertDiv = document.createElement('div');
  alertDiv.className = 'custom-toast';
  
  const isSuccess = type === 'success';
  
  const icon = isSuccess
    ? `<svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
         <circle cx="16" cy="16" r="16" fill="#10B981"/>
         <path d="M10 16L14 20L22 12" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
       </svg>`
    : `<svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
         <circle cx="16" cy="16" r="16" fill="#EF4444"/>
         <path d="M16 10V18M16 22V22.5" stroke="white" stroke-width="2.5" stroke-linecap="round"/>
       </svg>`;
  
  alertDiv.innerHTML = `
    <div class="toast-content">
      <div class="toast-icon-wrapper">
        ${icon}
      </div>
      <div class="toast-text">
        <p class="toast-message">${message}</p>
      </div>
      <button type="button" class="close-toast">
        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M14 4L4 14M4 4l10 10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
      </button>
    </div>
    <div class="toast-progress"></div>
  `;
  
  document.body.appendChild(alertDiv);
  
  setTimeout(() => alertDiv.classList.add('show'), 10);
  
  const closeBtn = alertDiv.querySelector('.close-toast');
  closeBtn.addEventListener('click', () => removeToast(alertDiv));
  
  const progressBar = alertDiv.querySelector('.toast-progress');
  progressBar.style.animation = 'progress 3.5s linear forwards';
  
  setTimeout(() => removeToast(alertDiv), 3500);
}

function removeToast(toast) {
  toast.classList.add('hide');
  setTimeout(() => toast.remove(), 400);
}

function updateCartBadge(count) {
  const badge = document.getElementById('cart-count-badge');
  if (badge) {
    badge.textContent = count;
    badge.style.display = count > 0 ? 'inline-block' : 'none';
  }
}
</script>
@endpush