<div class="max-w-[1224px] mx-auto min-h-[550px] max-[1199px]:px-4">
  @if($orders->count() > 0)
    <div class="mt-[114px]">
      <div class="overflow-hidden rounded-t-[8px] border-t border-[#EDEDED] pedidos-table-wrap">
        <table class="w-full border-separate" style="border-spacing: 0;">
          <thead class="bg-[#D9D9D9] h-[52px] text-black text-[16px] leading-normal" style="font-weight: 300;">
            <tr>
              <th class="border-0 px-4"></th>
              <th class="border-0 text-left">Nº de pedido</th>
              <th class="border-0 text-left">Fecha de compra</th>
              <th class="border-0 ">Fecha de entrega</th>
              <th class="border-0 text-end pr-4">Estado</th>
              <th class="border-0 text-center w-[350px]"></th>
            </tr>
          </thead>
          <tbody class="">
            @foreach($orders as $order)
                <tr style="vertical-align:middle">
                    <td class="px-4 border-b border-[#EDEDED]">
                        <div class="rounded-[10px] bg-[#F5F5F5] w-[80px] h-[80px] my-[9px] flex items-center justify-center">
                            <img src="{{ asset('/list.svg') }}" alt="Mis pedidos" class="w-[43px] h-[43px] rounded-[8px] object-cover">
                        </div>
                    </td>
                    <td class="text-black text-[16px] font-semibold border-b border-[#EDEDED]">
                        {{ $order->order_number }}
                    </td>
                    <td class="text-black text-[16px] font-light border-b border-[#EDEDED]">
                        {{ $order->purchase_date->format('d/m/Y') }}
                    </td>
                    <td class="text-black text-[16px] font-light border-b border-[#EDEDED]">
                        {{ $order->delivery_date ? $order->delivery_date->format('d/m/Y') : 'Pendiente' }}
                    </td>
                    <td class="text-end border-b border-[#EDEDED]">
                        @if($order->status === 'cancelado' || $order->status === 'cancelled')
                            <span class="text-[#EF4444] text-[16px] font-medium pr-5">Cancelado</span>
                        @else
                            <div class="inline-block relative pr-5">
                                <svg width="38" height="38" viewBox="0 0 38 38" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M37.5 0.5V37.5H0.5V0.5H37.5Z" fill="white" stroke="#D9D9D9"/>
                                    <path d="M36.9436 1.05566H1.05469V36.9446H36.9436V1.05566Z" stroke="#D9D9D9"/>
                                </svg>
                                @if($order->status === 'delivered' || $order->status === 'entregado' || $order->delivery_date)
                                <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg" class="absolute top-1/2 left-1/2 -translate-x-[85%] -translate-y-1/2">
                                  <path d="M8.83075 22.3134L0.380745 13.8634C-0.126915 13.3557 -0.126915 12.5326 0.380745 12.0249L2.21918 10.1864C2.72684 9.6787 3.55 9.6787 4.05766 10.1864L9.74999 15.8787L21.9423 3.68641C22.45 3.17875 23.2731 3.17875 23.7808 3.68641L25.6192 5.52489C26.1269 6.03255 26.1269 6.85567 25.6192 7.36338L10.6692 22.3134C10.1615 22.8211 9.33841 22.8211 8.83075 22.3134Z" fill="#BC6935"/>
                              </svg>
                                @endif
                            </div>
                        @endif
                    </td>
                    <td class="border-b border-[#EDEDED]">
                        <div class="flex justify-end gap-3">
                            <a href="{{ route('order.show', $order->id) }}" 
                                class="w-[130px] h-[44px] rounded-[20px] border border-black/60 text-[#606060] text-center flex items-center justify-center text-[15px] font-semibold leading-normal hover:bg-black/5 transition-colors no-underline inline-block">
                                Detalle
                            </a>
                            <form action="{{ route('order.reorder', $order->id) }}" method="POST" class="inline-block m-0">
                                @csrf
                                <button type="submit" class="w-[130px] h-[44px] rounded-[20px] bg-black/60 text-white text-center flex items-center justify-center text-[15px] font-semibold leading-normal hover:bg-black/80 transition-colors border-0">
                                    Recomprar
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
        </table>
      </div>
    </div>
  @else
    <div class="text-center py-5">
      <img src="{{ asset('img/clipboard-list.png') }}" alt="Sin pedidos" class="mb-4" style="max-width: 100px; opacity: 0.5;">
      <h4>No tienes pedidos realizados</h4>
      <p class="text-muted mb-4">Cuando realices un pedido aparecerá aquí</p>
      <a href="#tabs-1" class="px-4 py-2 bg-gray-2 text-white text-decoration-none" style="border-radius: 30px">
        Ver productos
      </a>
    </div>
  @endif
<style>
  .bg-gray-1 { background-color: #F7F7F7; }
  .bg-gray-2 { background-color: #00000099; }

  @media (max-width: 1199px) {
    .pedidos-table-wrap { overflow-x: auto !important; }
    .pedidos-table-wrap table { min-width: 580px; }
    .pedidos-table-wrap .w-\[130px\] { min-width: 100px !important; width: 100px !important; font-size: 13px !important; }
  }
</style>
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