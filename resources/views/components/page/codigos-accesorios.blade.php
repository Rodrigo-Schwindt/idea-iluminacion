@php
    $urlAsset = function ($asset) {
        $items = is_array($asset) && array_is_list($asset) ? $asset : [$asset];

        foreach ($items as $item) {
            if (!empty($item['fullpath'])) {
                return 'https://pim.ideailuminacion.com.ar' . $item['fullpath'];
            }
        }

        return null;
    };

    $filasAccesorios = collect($sourceProduct->pimcore_data['accesories'] ?? [])
        ->map(fn ($accesorio) => [
            'modelo' => $accesorio['parent']['name'] ?? $accesorio['name'] ?? '',
            'ref' => $accesorio['code'] ?? '',
            'tipo' => implode(', ', array_filter((array) ($accesorio['accesoryCategory'] ?? []))),
            'color' => $accesorio['color'] ?? '',
            'dimensiones' => $accesorio['dimensions'] ?? '',
            'uso' => $accesorio['use'] ?? '',
            'regulacion' => $accesorio['control'] ?? '',
            'estado' => $accesorio['condition'] ?? '',
            'catalogo' => $urlAsset($accesorio['sticker'] ?? null),
            'instrucciones' => $urlAsset($accesorio['installationInstructions'] ?? null),
            'cad' => $urlAsset($accesorio['twoDImage'] ?? null),
        ])
        ->filter(fn ($fila) => $fila['ref'] !== '' || $fila['modelo'] !== '')
        ->unique(fn ($fila) => $fila['ref'] . '|' . $fila['modelo'])
        ->values();

    $columnasDescarga = collect(['catalogo' => 'Catálogo', 'instrucciones' => 'Instrucciones', 'cad' => 'CAD 2D/3D'])
        ->filter(fn ($etiqueta, $clave) => $clave === 'cad' || $filasAccesorios->contains(fn ($fila) => $fila[$clave]));
@endphp

@if($filasAccesorios->isNotEmpty())
<div class="codigos-accesorios-section prod-anim">
  <h2 class="articulos-titulo">Códigos Accesorios</h2>

  <div class="overflow-x-auto mt-[20px] max-[1199px]:mt-[10px] pb-5">
    <table class="w-full text-xs border-collapse" style="table-layout: auto;">
      <thead class="border-b border-black">
        <tr>
          <th class="py-2 px-2 text-left font-semibold">Modelo</th>
          <th class="py-2 px-2 text-left font-semibold">Ref.</th>
          <th class="py-2 px-2 text-left font-semibold">Tipo</th>
          <th class="py-2 px-2 text-left font-semibold">Color</th>
          <th class="py-2 px-2 text-left font-semibold">Dimensiones</th>
          <th class="py-2 px-2 text-left font-semibold">Uso</th>
          <th class="py-2 px-2 text-left font-semibold">Regulación</th>
          <th class="py-2 px-2 text-left font-semibold">Estado</th>
          @foreach($columnasDescarga as $etiqueta)
          <th class="py-2 px-2 text-center font-semibold">{{ $etiqueta }}</th>
          @endforeach
        </tr>
      </thead>
      <tbody>
        @foreach($filasAccesorios as $fila)
          <tr class="border-b border-gray-200 hover:bg-gray-50 transition-colors{{ $loop->index >= 5 ? ' codigos-accesorios-extra hidden' : '' }}">
            <td class="py-3 px-2">{{ $fila['modelo'] ?: 'N/A' }}</td>
            <td class="py-3 px-2 whitespace-nowrap">{{ $fila['ref'] ?: 'N/A' }}</td>
            <td class="py-3 px-2">{{ $fila['tipo'] ?: 'N/A' }}</td>
            <td class="py-3 px-2">{{ $fila['color'] ?: 'N/A' }}</td>
            <td class="py-3 px-2">{{ $fila['dimensiones'] ?: 'N/A' }}</td>
            <td class="py-3 px-2">{{ $fila['uso'] ?: 'N/A' }}</td>
            <td class="py-3 px-2">{{ $fila['regulacion'] ?: 'N/A' }}</td>
            <td class="py-3 px-2">{{ $fila['estado'] ?: 'N/A' }}</td>
            @foreach($columnasDescarga as $clave => $etiqueta)
            <td class="py-3 px-2 text-center">
              @if($fila[$clave])
                <a href="{{ $fila[$clave] }}" target="_blank" rel="noopener" class="codigos-accesorios-descarga" title="{{ $etiqueta }} - {{ $fila['ref'] }}">
                  <svg width="14" height="17" viewBox="0 0 14 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14 6H10V0H4V6H0L7 13L14 6ZM0 15V17H14V15H0Z" fill="black"/></svg>
                </a>
              @else
                <span class="text-gray-400">-</span>
              @endif
            </td>
            @endforeach
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  @if($filasAccesorios->count() > 5)
  <div class="flex justify-center mt-2 mb-2">
    <button type="button" id="codigos-accesorios-ver-mas" class="articulos-ver-mas-btn">Ver más</button>
  </div>
  @endif
</div>

@push('css')
@once
<style>
  .codigos-accesorios-section {
    margin-top: 70px;
  }

  .codigos-accesorios-descarga {
    display: inline-flex;
    align-items: center;
    padding: 4px 6px;
    border-radius: 4px;
    transition: opacity 0.15s ease;
  }

  .codigos-accesorios-descarga:hover {
    opacity: 0.6;
  }
</style>
@endonce
@endpush

@push('scripts')
@once
<script>
  document.addEventListener('click', function (e) {
    const boton = e.target.closest('#codigos-accesorios-ver-mas');
    if (!boton) return;

    const mostrarTodo = boton.dataset.abierto !== '1';
    document.querySelectorAll('.codigos-accesorios-extra').forEach(function (fila) {
      fila.classList.toggle('hidden', !mostrarTodo);
    });
    boton.dataset.abierto = mostrarTodo ? '1' : '0';
    boton.textContent = mostrarTodo ? 'Ver menos' : 'Ver más';
  });
</script>
@endonce
@endpush
@endif
