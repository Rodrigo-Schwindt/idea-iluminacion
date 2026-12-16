    <div class="table-wrapper">
      <table class="modern-table">
        <thead>
          <tr>
            @if($modoOrden)
            <th style="width:90px;">Orden</th>
            @endif
            @if(!$modoOrden)
            <th>Código</th>
            @endif
            <th>Nombre</th>
            @if(!$modoOrden)
            <th>Color</th>
            <th>Aplicación</th>
            <th>Uso</th>
            @endif
            @if(!$modoOrden)
            <th>Personalizado</th>
            <th>Disponible</th>
            <th>Estado</th>
            @endif
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($products as $product)
          @php
            $color = $product->pimcore_data['color'] ?? null;
            $use   = $product->pimcore_data['use'] ?? null;
          @endphp
          <tr>
            @if($modoOrden)
            <td>
              <input type="text"
                     class="sort-order-input"
                     value="{{ $product->sort_order }}"
                     data-id="{{ $product->id }}"
                     data-url="{{ route('admin.products.sort-order', $product) }}"
                     maxlength="10"
                     placeholder="—"
                     style="width:70px; text-align:center; font-weight:600; font-size:13px; letter-spacing:1px; text-transform:uppercase; border:1px solid #e5e7eb; border-radius:6px; padding:4px 8px;">
            </td>
            @endif
            @if(!$modoOrden)
            <td><span class="table-text-bold">{{ $product->code }}</span></td>
            @endif
            <td>
              <div class="product-cell">
                @if($product->hasImage())
                  <img src="{{ $product->display_image }}" alt="{{ $product->display_title }}" class="product-thumb">
                @else
                  <div class="product-thumb-empty">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                      <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                      <circle cx="8.5" cy="8.5" r="1.5"></circle>
                      <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                  </div>
                @endif
                <div class="product-info">
                  <span class="table-text-bold">{{ $product->display_title }}</span>
                  @if($product->custom_title)
                    <span class="badge-custom">Custom</span>
                  @endif
                </div>
              </div>
            </td>
            @if(!$modoOrden)
            <td>
              @if($color)
                <div class="color-cell">
                  <span class="text-secondary-small">{{ $color }}</span>
                  @if($product->color_image)
                    <span class="color-img-dot dot-ok" title="Tiene imagen de color">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    </span>
                  @else
                    <span class="color-img-dot dot-warn" title="Sin imagen de color">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                    </span>
                  @endif
                </div>
              @else
                <span class="text-secondary-small">—</span>
              @endif
            </td>
            <td><span class="text-secondary-small">{{ $product->category }}</span></td>
            <td>
              @if($use)
                <span class="use-badge use-{{ Str::slug($use) }}">{{ $use }}</span>
              @else
                <span class="text-secondary-small">—</span>
              @endif
            </td>
            @endif
            @if(!$modoOrden)
            <td>
              @if($product->custom_title || $product->custom_description || $product->custom_image || $product->color_image)
                <span class="status-badge status-active">Sí</span>
              @else
                <span class="status-badge status-inactive">No</span>
              @endif
            </td>
            <td>
              @if($product->disponible)
                <span class="status-badge status-active">Disponible</span>
              @else
                <span class="status-badge status-sold">No disponible</span>
              @endif
            </td>
            <td>
              @if($product->is_active)
                <span class="status-badge status-active">Activo</span>
              @elseif($product->oculto_por_jerarquia)
                <span class="status-badge status-inactive" title="Oculto porque un producto superior está inactivo">Oculto por jerarquía</span>
              @else
                <span class="status-badge status-inactive">Inactivo</span>
              @endif
            </td>
            @endif
            <td>
              <div class="action-buttons">
                <a href="{{ route('admin.products.edit', $product) . (request()->getQueryString() ? '?_back_query=' . urlencode(request()->getQueryString()) : '') }}" class="btn-action-edit">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                  </svg>
                </a>
                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" style="display:inline">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-action-delete" onclick="return confirm('¿Estás seguro?')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                      <polyline points="3 6 5 6 21 6"></polyline>
                      <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    </svg>
                  </button>
                </form>
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="pagination-wrapper">
      {{ $products->appends(request()->query())->links() }}
    </div>
