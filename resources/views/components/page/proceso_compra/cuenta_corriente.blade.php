<div class="max-w-[1224px] mx-auto min-h-[550px] max-[1199px]:px-4">
  @if(isset($invoices) && $invoices->count() > 0)
    <div class="mt-[114px]">
      <div class="overflow-hidden rounded-t-[8px] border-t border-[#EDEDED] cc-table-wrap">
        <table class="w-full border-separate" style="border-spacing: 0;">
          <thead class="bg-[#D9D9D9] h-[52px] text-black text-[16px] leading-normal" style="font-weight: 300;">
            <tr>
              <th class="border-0 px-4"></th>
              <th class="border-0 text-left">Fecha</th>
              <th class="border-0 text-left">Tipo de comprobante</th>
              <th class="border-0 ">Nº de comprobante</th>
              <th class="border-0 ">Nº de factura</th>
              <th class="border-0 text-end">Importe</th>
              <th class="border-0 text-center"></th>
            </tr>
          </thead>
          <tbody>
            @foreach($invoices as $invoice)
              <tr style="vertical-align:middle">
                <td class="px-4 border-b border-[#EDEDED]">
                  <div class="rounded-[10px] bg-[#F5F5F5] w-[80px] h-[80px] my-[9px] flex items-center justify-center">
                    <img src="{{ asset('/cards.svg') }}" alt="Cuenta corriente" class="w-[43px] h-[43px] rounded-[8px] object-cover">
                  </div>
                </td>
                <td class="text-black text-[16px] font-light border-b border-[#EDEDED]">
                  {{ $invoice->invoice_date->format('d/m/Y') }}
                </td>
                <td class="text-black text-[16px] font-light border-b border-[#EDEDED]">
                  {{ $invoice->receipt_type }}
                </td>
                <td class="text-black text-[16px] font-light  border-b border-[#EDEDED]">
                  {{ $invoice->receipt_number }}
                </td>
                <td class="text-black text-[16px] font-light  border-b border-[#EDEDED]">
                  {{ $invoice->invoice_number }}
                </td>
                <td class="text-black text-[16px] font-semibold text-end border-b border-[#EDEDED]">
                  ${{ number_format($invoice->amount, 2, ',', '.') }}
                </td>
                <td class="text-center border-b border-[#EDEDED]">
                  <div class="flex justify-center">
                    <a href="{{ url($invoice->file_path) }}"
                       target="_blank" 
                       download 
                       class="w-[130px] h-[44px] rounded-[20px] bg-black/60 text-white text-center flex items-center justify-center text-[15px] font-semibold leading-normal hover:bg-black/80 transition-colors no-underline">
                      Descargar
                    </a>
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
      <img src="{{ asset('img/Vector_cc.png') }}" alt="Sin facturas" class="mb-4" style="max-width: 100px; opacity: 0.5;">
      <h4>No tienes facturas disponibles</h4>
      <p class="text-muted mb-4">Cuando se genere una factura aparecerá aquí</p>
    </div>
  @endif
</div>

<style>
  .bg-gray-1 { background-color: #F7F7F7; }
  .bg-gray-2 { background-color: #00000099; }
  .img-muestra { width: 60px; height: 60px; }

  @media (max-width: 1199px) {
    .cc-table-wrap { overflow-x: auto !important; }
    .cc-table-wrap table { min-width: 680px; }
    .cc-table-wrap a[class*="w-[130px]"] { min-width: 100px !important; font-size: 13px !important; }
  }
</style>