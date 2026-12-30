<div class="max-w-[1224px] mx-auto max-[1199px]:px-4">
  <div class="mt-[114px]">
      <div class="table-responsive rounded-t-[8px] mb-[38px]">
        <table class="w-full">
            <thead class="bg-[#D9D9D9] h-[52px] text-black text-[16px] leading-normal" style="font-weight: 300;">
                <tr>
                    <th class="border-0"></th>
                    <th class="border-0 text-left w-[80px]">Artículo</th>
                    <th class="border-0 text-left w-[560px]">Descripción</th>
                    <th class="border-0 text-left">Precio</th>
                    <th class="border-0 text-left">% Desc.</th>
                    <th class="border-0 text-left">Precio con desc.</th>
                    <th class="border-0 text-center">Cantidad</th>
                    <th class="border-0 text-left">Subtotal</th>
                    <th class="border-0"></th>
                </tr>
            </thead>
            <tbody class="divide-y border-b">
                @foreach($cartItems as $item)
                    <tr style="vertical-align:middle " data-cart-item-id="{{ $item->id }}">
                        <td class="w-[80px]">
                            <img src="{{ $item->product->display_image ?: asset('img/placeholder.png') }}" alt="{{ $item->product->display_title }}" 
                                 class="w-[79px] h-[79px] rounded-[8px] border border-[#D9D9D9] my-[9px] object-cover">
                        </td>
                        <td class="text-black text-[16px] font-semibold">
                            {{ $item->product->code }}
                        </td>
                        <td class="w-[560px] text-black text-[16px] font-light leading-[150%]">
                            {{ $item->product->display_title }}
                        </td>
                        <td class="text-black text-[16px] font-light">
                            ${{ number_format($item->price, 2, ',', '.') }}
                        </td>
                        <td class="text-black text-[16px] font-light">
                            {{ $item->discount_percentage }}%
                        </td>
                        <td class="text-black text-[16px] font-light">
                            ${{ number_format($item->price - ($item->price * $item->discount_percentage / 100), 2, ',', '.') }}
                        </td>
                        <td class="text-center">
                            <input type="number" 
                                   name="quantity" 
                                   value="{{ $item->quantity }}" 
                                   min="1" 
                                   class="form-control mx-auto quantity-input" 
                                   style="width:80px; border-radius: 40px; text-align: center;"
                                   data-cart-item-id="{{ $item->id }}">
                        </td>
                        <td class="text-black text-[16px] font-semibold">
                            ${{ number_format($item->price_with_discount * $item->quantity, 2, ',', '.') }}
                        </td>
                        <td class="text-center ">
                            <button class=" remove-item" 
                                    data-cart-item-id="{{ $item->id }}"
                                    title="Eliminar">
                                    <svg width="61" height="39" viewBox="0 0 61 39" fill="none" xmlns="http://www.w3.org/2000/svg">
                                      <rect x="0.5" y="0.5" width="60" height="38" rx="19" stroke="#BC6935"/>
                                      <path d="M24.715 15.571L25.858 27H35L36.143 15.571M31.929 22.5V17.5M28.929 22.5V17.5M23 13.286H27.572M27.572 13.286L27.954 11.757C28.0082 11.5408 28.133 11.3488 28.3088 11.2117C28.4845 11.0745 28.7011 11 28.924 11H31.934C32.1569 11 32.3735 11.0745 32.5492 11.2117C32.725 11.3488 32.8498 11.5408 32.904 11.757L33.286 13.286M27.572 13.286H33.286M33.286 13.286H37.858" stroke="#BC6935" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                      </svg>
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
      </div>

      <div class="w-[215px] h-[44px] rounded-[20px] bg-black/60 text-white text-center text-[15px] font-semibold leading-normal flex items-center justify-center mb-[106px] max-[1199px]:mb-[32px]">
        <a href="#tabs-1">Agregar productos</a>
      </div>

      <form action="{{ route('order.store') }}" method="POST" enctype="multipart/form-data" id="order-form" class="w-full">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-[24px]">
            
          <div class="flex flex-col border border-[#EDEDED] rounded-[8px] overflow-hidden min-h-[210px]">
            <div class="bg-[#D9D9D9] pl-[24px] pt-[16px] h-[56px] text-black text-[20px] font-semibold">Información importante</div>
            <div class="p-6">
              <div class="text-[#333] leading-relaxed">
                @if($carritoContent && $carritoContent->description)
                  {!! nl2br(e($carritoContent->description)) !!}
                @else
                  <p>- Venta sujeta a disponibilidad en stock</p>
                  <p>- Los precios se encuentran expresados en pesos</p>
                  <p>- El plazo de entrega se coordina con la empresa</p>
                @endif
              </div>
            </div>
          </div>
    
          <div class="flex flex-col border border-[#EDEDED] rounded-[8px] overflow-hidden min-h-[210px]">
            <div class="bg-[#D9D9D9] pl-[24px] pt-[16px] h-[56px] text-black text-[20px] font-semibold">Entrega *</div>
            <div class="p-6">
              <ul class="list-none space-y-3">
                @if($carritoContent && $carritoContent->entregas && $carritoContent->entregas->count() > 0)
                  @foreach($carritoContent->entregas as $entrega)
                    <li class="flex items-center gap-3">
                      <input type="radio" 
                             name="delivery_type" 
                             value="{{ $entrega->id }}" 
                             required 
                             class="w-4 h-4 accent-[#BC6935]"
                             data-costo="{{ $entrega->costo }}"> 
                      <span>{{ $entrega->title }}@if($entrega->costo > 0) (+${{ number_format($entrega->costo, 2, ',', '.') }})@endif</span>
                    </li>
                  @endforeach
                @else
                  <li class="flex items-center gap-3">
                    <input type="radio" name="delivery_type" value="retiro" required class="w-4 h-4 accent-[#BC6935]">
                    <span>Retiro cliente</span>
                  </li>
                  <li class="flex items-center gap-3">
                    <input type="radio" name="delivery_type" value="reparto" required class="w-4 h-4 accent-[#BC6935]">
                    <span>Reparto Idea Iluminación</span>
                  </li>
                  <li class="flex items-center gap-3">
                    <input type="radio" name="delivery_type" value="convenir" required class="w-4 h-4 accent-[#BC6935]">
                    <span>A Convenir (interior del país)</span>
                  </li>
                @endif
              </ul>
            </div>
          </div>
    
          <div class="flex flex-col border border-[#EDEDED] rounded-[8px] overflow-hidden min-h-[210px]">
            <div class="bg-[#D9D9D9] pl-[24px] pt-[16px] h-[56px] text-black text-[20px] font-semibold">Escribinos un mensaje</div>
            <div class="p-6">
              <textarea name="message" 
                        rows="4" 
                        class="w-full border-0 focus:ring-0 p-0 text-[#757575] resize-none" 
                        placeholder="{{ $carritoContent && $carritoContent->description2 ? $carritoContent->description2 : 'Días especiales de entrega, cambios de domicilio, expresos, requerimientos especiales en la mercadería, exenciones.' }}"></textarea>
            </div>
          </div>
    
          <div class="flex flex-col border border-[#EDEDED] rounded-[8px] overflow-hidden min-h-[210px]">
            <div class="bg-[#D9D9D9] pl-[24px] pt-[16px] h-[56px] text-black text-[20px] font-semibold">Formas de pago *</div>
            <div class="p-6">
              <ul class="list-none space-y-3">
                @if($carritoContent && $carritoContent->formasPago && $carritoContent->formasPago->count() > 0)
                  @foreach($carritoContent->formasPago as $formaPago)
                    <li class="flex items-start gap-3">
                      <input type="radio" 
                             name="payment_method" 
                             value="{{ $formaPago->id }}" 
                             required 
                             class="w-4 h-4 mt-1 accent-[#BC6935]"> 
                      <div class="flex-1">
                        <div>{{ $formaPago->title }}</div>
                        @if($formaPago->desc)
                          <div class="text-sm text-gray-500 mt-1">{{ $formaPago->desc }}</div>
                        @endif
                      </div>
                    </li>
                  @endforeach
                @else
                  <li class="flex items-center gap-3">
                    <input type="radio" name="payment_method" value="mercadopago" required class="w-4 h-4 accent-[#BC6935]">
                    <span>Mercado pago</span>
                  </li>
                  <li class="flex items-center gap-3">
                    <input type="radio" name="payment_method" value="transferencia" required class="w-4 h-4 accent-[#BC6935]">
                    <span>Transferencia</span>
                  </li>
                  <li class="flex items-center gap-3">
                    <input type="radio" name="payment_method" value="efectivo" required class="w-4 h-4 accent-[#BC6935]">
                    <span>Efectivo</span>
                  </li>
                @endif
              </ul>
            </div>
          </div>
    
          <div class="flex flex-col">
            <div class="text-black text-[20px] pt-[16px] h-[56px] font-semibold">Adjunta un archivo</div>
            
            <div class="flex items-center border border-[#EDEDED] rounded-[8px] overflow-hidden bg-white cursor-pointer" 
                 onclick="document.getElementById('file-input').click()">
                
                <input type="file" name="attachment" id="file-input" class="hidden" onchange="updateFileName(this)">
                
                <div id="file-text" class="flex-1 p-3 text-[#B1B1B1] text-sm">Seleccionar archivo</div>
                
                <button type="button" class="bg-[#F7F7F7] px-6 py-3 border-l border-[#EDEDED] font-bold text-sm text-black">
                    Adjuntar
                </button>
            </div>
        </div>
    
          <div class="flex flex-col gap-[39px]">
            <div class="border border-[#EDEDED] rounded-[8px] overflow-hidden">
              <div class="bg-[#D9D9D9] pl-[24px] h-[56px] pt-[16px] text-black text-[20px] font-semibold">TU PEDIDO</div>
              <div class="p-6 space-y-4">
                <div class="flex justify-between text-[18px]">
                  <span>Subtotal</span>
                  <span id="cart-subtotal">${{ number_format($subtotal, 2, ',', '.') }}</span>
                </div>
                @if($totalDescuento > 0)
                  <div class="flex justify-between text-[18px] text-green-600">
                    <span>Descuento</span>
                    <span>-${{ number_format($totalDescuento, 2, ',', '.') }}</span>
                  </div>
                @endif
                <div class="flex justify-between text-[18px]">
                  <span>IVA 21%</span>
                  <span id="cart-iva">${{ number_format($iva, 2, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-baseline pt-4 border-t border-gray-100">
                  <div class="flex items-center gap-2">
                    <span class="text-[24px] font-bold">Total</span>
                    <span class="text-sm font-bold">(IVA incluido)</span>
                  </div>
                  <span class="text-[24px] font-bold" id="cart-total">${{ number_format($total, 2, ',', '.') }}</span>
                </div>
              </div>
            </div>
    
            <div class="grid grid-cols-2 gap-[24px] mb-[82px]">
              <a href="#" onclick="event.preventDefault(); if(confirm('¿Vaciar el carrito?')) document.getElementById('clear-form').submit();" 
                 class="h-[44px] rounded-[20px] border border-[#BC6935] text-[#BC6935] flex items-center justify-center text-center text-[15px] font-semibold leading-normal hover:bg-[#BC6935] hover:text-white transition-all">
                Cancelar
              </a>
              <button type="submit" class="h-[44px] rounded-[20px] bg-[#BC6935] flex items-center justify-center text-white text-center text-[15px] font-semibold leading-normal hover:bg-[#a05a2d] transition-all">
                Realizar pedido
              </button>
            </div>
          </div>
        </div>
      </form>

      <form id="clear-form" action="{{ route('cart.clear') }}" method="POST" style="display: none;">
        @csrf
      </form>

    </div>

</div>

<style>
  .img-muestra {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 4px;
  }
  .bg-gray-1 { background-color: #F7F7F7; }
  .bg-gray-2 { background-color: #00000099; }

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
    color: #333;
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

<script>
  function updateFileName(input) {
    const textContainer = document.getElementById('file-text');
    if (input.files && input.files[0]) {
        textContainer.textContent = input.files[0].name;
        textContainer.style.color = "#333";
    } else {
        textContainer.textContent = "Seleccionar archivo";
        textContainer.style.color = "#B1B1B1";
    }
}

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

document.addEventListener('DOMContentLoaded', function() {
  
  @if(session('success'))
    showAlert('success', '{{ session('success') }}');
  @endif
  
  @if(session('error'))
    showAlert('danger', '{{ session('error') }}');
  @endif
  
  document.querySelectorAll('.quantity-input').forEach(input => {
    let timeout;
    input.addEventListener('input', function() {
      clearTimeout(timeout);
      if (this.value < 1) this.value = 1;
      
      const cartItemId = this.dataset.cartItemId;
      timeout = setTimeout(() => {
        fetch(`/carrito/actualizar/${cartItemId}`, {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          },
          body: JSON.stringify({ quantity: this.value })
        })
        .then(r => r.json())
        .then(data => {
          if (data.success) {
            const row = document.querySelector(`tr[data-cart-item-id="${cartItemId}"]`);
            const subtotalCell = row.querySelector('td:nth-child(8)');
            if (subtotalCell) {
              subtotalCell.textContent = `$${data.item_subtotal}`;
            }
            
            if (document.getElementById('cart-subtotal')) {
              document.getElementById('cart-subtotal').textContent = `$${data.subtotal}`;
            }
            if (document.getElementById('cart-iva')) {
              document.getElementById('cart-iva').textContent = `$${data.iva}`;
            }
            if (document.getElementById('cart-total')) {
              document.getElementById('cart-total').textContent = `$${data.total}`;
            }
            
            showAlert('success', 'Cantidad actualizada');
          }
        })
        .catch(error => {
          console.error('Error:', error);
          showAlert('danger', 'Error al actualizar la cantidad');
        });
      }, 500);
    });
  });
  
  document.querySelectorAll('.remove-item').forEach(btn => {
    btn.addEventListener('click', function() {
      if (!confirm('¿Eliminar este producto?')) return;
      
      fetch(`/carrito/eliminar/${this.dataset.cartItemId}`, {
        method: 'DELETE',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
      })
      .then(r => r.json())
      .then(data => {
        if (data.success) {
          if (data.is_empty) {
            showAlert('success', 'Producto eliminado del carrito');
            setTimeout(() => location.reload(), 1500);
          } else {
            document.querySelector(`tr[data-cart-item-id="${this.dataset.cartItemId}"]`).remove();
            
            if (document.getElementById('cart-subtotal')) {
              document.getElementById('cart-subtotal').textContent = `$${data.subtotal}`;
            }
            if (document.getElementById('cart-iva')) {
              document.getElementById('cart-iva').textContent = `$${data.iva}`;
            }
            if (document.getElementById('cart-total')) {
              document.getElementById('cart-total').textContent = `$${data.total}`;
            }
            
            showAlert('success', 'Producto eliminado del carrito');
          }
        }
      })
      .catch(error => {
        console.error('Error:', error);
        showAlert('danger', 'Error al eliminar el producto');
      });
    });
  });

  const orderForm = document.getElementById('order-form');
  if (orderForm) {
    orderForm.addEventListener('submit', function(e) {
      const deliveryType = document.querySelector('input[name="delivery_type"]:checked');
      const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
      
      if (!deliveryType) {
        e.preventDefault();
        showAlert('danger', 'Por favor selecciona un tipo de entrega');
        return false;
      }
      
      if (!paymentMethod) {
        e.preventDefault();
        showAlert('danger', 'Por favor selecciona una forma de pago');
        return false;
      }
    });
  }
});
</script>