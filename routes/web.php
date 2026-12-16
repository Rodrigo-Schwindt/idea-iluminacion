<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\LocalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Cliente\LoginController;
use App\Http\Controllers\Cliente\RegisterController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductCategoryController;
use App\Http\Controllers\Admin\ColorConfigController;
use App\Http\Controllers\Admin\ProductExplorerController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Admin\CarritoContentController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminInvoiceController;
use App\Http\Controllers\SampleRequestController;
use App\Http\Controllers\Admin\Newsletter\NewsletterCrud;
use App\Http\Controllers\ProductoDownloadController;



Route::get('/',                 [PageController::class, 'index'])->name('index');
Route::get('/quienes-somos',    [PageController::class, 'quienesSomos']);
Route::get('/contacto',         [PageController::class, 'contacto']);
Route::get('/donde-comprar',    [PageController::class, 'dondeComprar']);
Route::get('/solicita-tu-cuenta-profesional', [PageController::class, 'solicitaTuCuentaProfesional']);

Route::get('products/explorer', [ProductExplorerController::class, 'index'])->name('products.explorer');
Route::get('products/search/{field}/{value}', [ProductExplorerController::class, 'search'])->name('products.search');

Route::get('/blog',             [PageController::class, 'blog']);
Route::get('inspiracion', [App\Http\Controllers\InspirationPageController::class, 'index'])->name('inspiracion.index');
Route::get('/proyectos', [PageController::class, 'proyectos'])->name('proyectos');
Route::get('/proyecto/{id?}',   [PageController::class, 'proyecto']);
Route::get('/comparador',       [PageController::class, 'comparador']);
Route::get('/productos',        [PageController::class, 'productos']);
Route::get('/productos/{id}',   [PageController::class, 'productosGrupo'])->whereNumber('id')->name('productos.grupo');
Route::get('/producto/{id}/ficha-tecnica', [PageController::class, 'fichaTecnica']);
Route::get('/producto/{productId}/descargar/{type}', [ProductoDownloadController::class, 'download'])->name('producto.descargar');
Route::get('/producto/{id?}',   [PageController::class, 'producto']);

Route::post('/registrar-cliente',   [RegisterController::class, 'register'])->name('registrar.cliente');
Route::post('/login-cliente',       [LoginController::class, 'login'])->name('login.cliente');
Route::get('/locales',              [LocalController::class, 'index'])->name('locales.index');
Route::post('/locales/geocode',     [LocalController::class, 'geocode'])->name('locales.geocode');
Route::post('/locales/store',       [LocalController::class, 'store'])->name('locales.store');

Route::post('/api/filter-products', [PageController::class, 'filterProductsAjax'])->name('filter.products.ajax');


Route::get('/api/buscar-productos', [App\Http\Controllers\PageController::class, 'apiSearch']);

Route::get('/api/producto/{id}', [PageController::class, 'getProductData'])->name('producto.data');
Route::get('/api/producto/{id}/hijos', [PageController::class, 'getHijosDePadre'])->name('producto.hijos');

Route::get('/api/comparador/products', [PageController::class, 'getComparadorProducts']);
Route::get('/api/comparador/color-variants/{id}', [PageController::class, 'getProductColorVariantsForComparador']);
Route::get('/api/comparador/inspirations', [PageController::class, 'getComparadorInspirations']);





Route::middleware(['checkcliente'])->group(function () {
    Route::get('/configuracion',    [PageController::class, 'configuracion']);
    Route::get('/logout-cliente',   [LoginController::class, 'logout'])->name('logout.cliente');
    Route::get('/mi-perfil',        [PageController::class, 'miPerfil'])->name('cliente.mi-perfil');
    Route::get('/proceso-compra',   [PageController::class, 'procesoCompra'])->name('client.proceso-compra');
    Route::post('/actualizar-cliente', [PageController::class, 'actualizarCuenta'])->name('cliente.actualizar');
    Route::post('/eliminar-cliente',   [PageController::class, 'eliminarCliente'])->name('cliente.eliminar');
    
    Route::get('/mis-carpetas', [App\Http\Controllers\FolderController::class, 'index'])->name('client.folders.index');
    Route::post('/folders', [App\Http\Controllers\FolderController::class, 'store'])->name('client.folders.store');
    Route::put('/folders/{id}', [App\Http\Controllers\FolderController::class, 'update'])->name('client.folders.update');
    Route::delete('/folders/{id}', [App\Http\Controllers\FolderController::class, 'destroy'])->name('client.folders.destroy');
    Route::get('/folders/{id}', [App\Http\Controllers\FolderController::class, 'show'])->name('client.folders.show');
    Route::post('/folders/{id}/items', [App\Http\Controllers\FolderController::class, 'addItem'])->name('client.folders.add-item');
    Route::delete('/folders/{folderId}/items/{itemId}', [App\Http\Controllers\FolderController::class, 'removeItem'])->name('client.folders.remove-item');
    
    Route::get('/api/user-folders', [App\Http\Controllers\FolderController::class, 'getUserFolders']);
    Route::get('/api/check-favorited/{type}/{id}', [App\Http\Controllers\FolderController::class, 'checkFavorited']);
    Route::get('/carrito', [CartController::class, 'index'])->name('cart.index');
    
    Route::post('/carrito/agregar', [CartController::class, 'add'])->name('cart.add');
    
    Route::put('/carrito/actualizar/{id}', [CartController::class, 'updateQuantity'])->name('cart.update');
    
    Route::delete('/carrito/eliminar/{id}', [CartController::class, 'remove'])->name('cart.remove');
    
    Route::post('/carrito/vaciar', [CartController::class, 'clear'])->name('cart.clear');
    
    Route::get('/carrito/count', [CartController::class, 'count'])->name('cart.count');
    Route::get('/carrito', [PageController::class, 'carrito'])->name('cart.index')->middleware('auth:cliente');

    Route::get('/descargar/{id}', [\App\Http\Controllers\Cliente\DownloadController::class, 'download'])->name('cliente.download');
    
    Route::post('/sample-request', [SampleRequestController::class, 'store'])->name('sample-request.store');
    Route::get('/mis-solicitudes-muestra', [SampleRequestController::class, 'index'])->name('sample-requests.index');
});

Auth::routes();

Route::redirect('/admin', '/admin/home');

Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::post('home/update', [App\Http\Controllers\HomeController::class, 'store'])
    ->name('admin.home.update');

    Route::get('quienes-somos', [App\Http\Controllers\QuienesSomosController::class, 'index'])->name('quienes-somos.index');
    
    Route::get('/content/{content}/delete-icon', [App\Http\Controllers\AdminController::class, 'deleteIcon'])->name('admin.content.delete-icon');
    
    Route::get('clientes', [App\Http\Controllers\ClienteController::class, 'index'])->name('admin.cliente.index');
    Route::post('clientes', [App\Http\Controllers\ClienteController::class, 'store'])->name('admin.cliente.store');
    Route::get('clientes/exportar', [App\Http\Controllers\ClienteController::class, 'export'])->name('admin.cliente.export');
    Route::get('proyectos', [App\Http\Controllers\ProyectoController::class, 'index'])->name('admin.proyecto.index');
    Route::get('proyectos/crear', [App\Http\Controllers\ProyectoController::class, 'create'])->name('admin.proyecto.create');
    Route::get('proyectos/{id}', [App\Http\Controllers\ProyectoController::class, 'edit'])->name('admin.proyecto.edit');
    
    Route::get('blog-notas', [App\Http\Controllers\BlogController::class, 'notas'])->name('blog.notas');
    Route::get('blog-notas/crear', [App\Http\Controllers\BlogController::class, 'crearNota'])->name('blog.crearNota');
    Route::post('blog-notas/store', [App\Http\Controllers\BlogController::class, 'storeNota'])->name('blog.storeNota');
    Route::get('blog-notas/{id}/editar', [App\Http\Controllers\BlogController::class, 'editarNota'])->name('blog.editarNota');
    Route::get('blog-agenda', [App\Http\Controllers\BlogController::class, 'agenda'])->name('blog.agenda');
    Route::get('blog-videos', [App\Http\Controllers\BlogController::class, 'videos'])->name('blog.videos');
    Route::get('blog-academia', [App\Http\Controllers\BlogController::class, 'academia'])->name('blog.academia');
    Route::post('blog-academia/notas/post', [App\Http\Controllers\BlogController::class, 'guardarNotasEnAcademia'])->name('blog.academia-notas.store');
    Route::post('blog-academia/excel', [App\Http\Controllers\BlogController::class, 'importarExcel'])->name('blog.glosario.importar-excel');
    Route::get('blog-academia/glosario/plantilla', [App\Http\Controllers\BlogController::class, 'exportPlantillaGlosario'])->name('blog.glosario.export-plantilla');
    Route::post('glosario', [App\Http\Controllers\BlogController::class, 'storeGlosario'])->name('blog.glosario.store');
    Route::put('glosario/{id}', [App\Http\Controllers\BlogController::class, 'updateGlosario'])->name('blog.glosario.update');
    Route::delete('glosario/{id}', [App\Http\Controllers\BlogController::class, 'destroyGlosario'])->name('blog.glosario.destroy');
    
    Route::post('content/store', [App\Http\Controllers\AdminController::class, 'store'])->name('admin.content.store');
    Route::get('content/destroy/{content}', [App\Http\Controllers\AdminController::class, 'delete'])->name('admin.content.delete');

    Route::get('contacto', [App\Http\Controllers\ContactoController::class, 'index'])->name('contacto');
    Route::post('/admin/contacto/update', [App\Http\Controllers\ContactoController::class, 'update'])
    ->name('admin.contacto.update');
    Route::get('donde-comprar', [App\Http\Controllers\DondeComrparController::class, 'index'])->name('admin.donde-comprar');
    Route::get('comparador', [App\Http\Controllers\ComparadorController::class, 'index'])->name('admin.comparador');
    Route::get('cuenta-profesional', [App\Http\Controllers\CuentaProfesionalController::class, 'index'])->name('admin.cuenta-profesional');

    Route::get('intra', [App\Http\Controllers\IntraController::class, 'intra'])->name('admin.intra');
    Route::get('intra/mi-perfil', [App\Http\Controllers\IntraController::class, 'miPerfil'])->name('admin.intra.mi-perfil');
    Route::get('intra/mis-proyectos', [App\Http\Controllers\IntraController::class, 'misProyectos'])->name('admin.intra.mis-proyectos');
    Route::get('intra/mis-descargas', [App\Http\Controllers\IntraController::class, 'misDescargas'])->name('admin.intra.mis-descargas');
    Route::get('intra/mis-favoritos', [App\Http\Controllers\IntraController::class, 'misFavoritos'])->name('admin.intra.mis-favoritos');
    Route::get('intra/muestras', [App\Http\Controllers\IntraController::class, 'muestras'])->name('admin.intra.muestras');
    
    Route::get('productos', [App\Http\Controllers\ProductoController::class, 'index'])->name('admin.producto.index');
    Route::get('productos/{id}', [App\Http\Controllers\ProductoController::class, 'edit'])->name('admin.producto.edit');
    Route::post('productos', [App\Http\Controllers\ProductoController::class, 'update'])->name('admin.producto.update');

    Route::get('/usuarios', [UsuarioController::class, 'index'])->name('admin.usuario.index');
    Route::get('/usuarios/crear', [UsuarioController::class, 'create'])->name('admin.usuario.create');
    Route::post('/usuarios', [UsuarioController::class, 'store'])->name('admin.usuario.store');
    Route::get('/usuarios/{id}', [UsuarioController::class, 'delete'])->name('admin.usuario.delete');
    
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/change-password', [ProfileController::class, 'changepassword'])->name('profile.change-password');
    Route::put('/profile/password', [ProfileController::class, 'password'])->name('profile.password');

    Route::get('inspiration', [App\Http\Controllers\InspirationController::class, 'index'])->name('admin.inspiration.index');
    Route::get('inspiration/create', [App\Http\Controllers\InspirationController::class, 'create'])->name('admin.inspiration.create');
    Route::post('inspiration/store', [App\Http\Controllers\InspirationController::class, 'store'])->name('admin.inspiration.store');
    Route::get('inspiration/edit/{id}', [App\Http\Controllers\InspirationController::class, 'edit'])->name('admin.inspiration.edit');
    Route::put('inspiration/update/{id}', [App\Http\Controllers\InspirationController::class, 'update'])->name('admin.inspiration.update');
    Route::delete('inspiration/destroy/{id}', [App\Http\Controllers\InspirationController::class, 'destroy'])->name('admin.inspiration.destroy');

    Route::get('/asignacion-proyectos', [App\Http\Controllers\Admin\AsignacionProyectoController::class, 'index'])
    ->name('admin.asignacion-proyectos.index');
Route::get('/asignacion-proyectos/{id}/edit', [App\Http\Controllers\Admin\AsignacionProyectoController::class, 'edit'])
    ->name('admin.asignacion-proyectos.edit');
Route::put('/asignacion-proyectos/{id}', [App\Http\Controllers\Admin\AsignacionProyectoController::class, 'update'])
    ->name('admin.asignacion-proyectos.update');
    
    Route::post('space/store', [App\Http\Controllers\SpaceController::class, 'store'])->name('admin.space.store');
    Route::delete('space/destroy/{id}', [App\Http\Controllers\SpaceController::class, 'destroy'])->name('admin.space.destroy');

    Route::get('product-categories/export-template', [ProductCategoryController::class, 'exportTemplate'])->name('admin.product-categories.export-template');
    Route::post('product-categories/import-template', [ProductCategoryController::class, 'importTemplate'])->name('admin.product-categories.import-template');
    Route::resource('product-categories', ProductCategoryController::class, ['as' => 'admin'])->only(['index', 'edit', 'update']);
    
    Route::get('colors', [ColorConfigController::class, 'index'])->name('admin.colors.index');
    Route::post('colors', [ColorConfigController::class, 'store'])->name('admin.colors.store');
    Route::post('colors/reorder', [ColorConfigController::class, 'reorder'])->name('admin.colors.reorder');
    Route::put('colors/{color}', [ColorConfigController::class, 'update'])->name('admin.colors.update');
    Route::delete('colors/{color}', [ColorConfigController::class, 'destroy'])->name('admin.colors.destroy');

    Route::get('products/sync', [ProductController::class, 'sync'])->name('admin.products.sync');
    Route::patch('products/{product}/sort-order', [ProductController::class, 'updateSortOrder'])->name('admin.products.sort-order');
    Route::resource('products', ProductController::class, ['as' => 'admin'])->except(['create', 'store']);

    Route::get('/carrito-content', [CarritoContentController::class, 'index'])->name('carrito-content.index');
    Route::post('/carrito-content', [CarritoContentController::class, 'store'])->name('carrito-content.store');
    
    Route::post('/carrito-content/entregas', [CarritoContentController::class, 'storeEntrega'])->name('carrito-content.entregas.store');
    Route::put('/carrito-content/entregas/{entrega}', [CarritoContentController::class, 'updateEntrega'])->name('carrito-content.entregas.update');
    Route::delete('/carrito-content/entregas/{entrega}', [CarritoContentController::class, 'deleteEntrega'])->name('carrito-content.entregas.delete');
    
    Route::post('/carrito-content/formas-pago', [CarritoContentController::class, 'storeFormaPago'])->name('carrito-content.formas-pago.store');
    Route::put('/carrito-content/formas-pago/{formaPago}', [CarritoContentController::class, 'updateFormaPago'])->name('carrito-content.formas-pago.update');
    Route::delete('/carrito-content/formas-pago/{formaPago}', [CarritoContentController::class, 'deleteFormaPago'])->name('carrito-content.formas-pago.delete');

    Route::post('/pedido/crear', [OrderController::class, 'store'])->name('order.store');
    Route::get('/pedido/{id}', [OrderController::class, 'show'])->name('order.show');
    Route::post('/pedido/{id}/recomprar', [OrderController::class, 'reorder'])->name('order.reorder');

    Route::get('/pedidos', [AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/pedidos/{id}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
    Route::put('/pedidos/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::put('/pedidos/{id}/delivery-date', [AdminOrderController::class, 'updateDeliveryDate'])->name('orders.update-delivery-date');
    Route::get('/pedidos/{id}/adjunto', [AdminOrderController::class, 'downloadAttachment'])->name('orders.download-attachment');
    Route::get('/pedidos/{id}/factura', [AdminOrderController::class, 'generateInvoice'])->name('admin.orders.invoice');
    Route::get('/pedidos/exportar/excel', [AdminOrderController::class, 'exportExcel'])->name('admin.orders.export');
    Route::delete('/pedidos/{id}', [AdminOrderController::class, 'destroy'])->name('admin.orders.destroy');

    Route::get('/facturas', [AdminInvoiceController::class, 'index'])->name('admin.invoices.index');
    Route::get('/facturas/crear', [AdminInvoiceController::class, 'create'])->name('admin.invoices.create');
    Route::post('/facturas', [AdminInvoiceController::class, 'store'])->name('admin.invoices.store');
    Route::delete('/facturas/{id}', [AdminInvoiceController::class, 'destroy'])->name('admin.invoices.destroy');

    Route::get('downloads/{download}/clientes', [\App\Http\Controllers\Admin\DownloadController::class, 'showClientes'])->name('admin.downloads.clientes');
    Route::resource('downloads', \App\Http\Controllers\Admin\DownloadController::class, ['as' => 'admin']);

    Route::get('/sample-requests', [\App\Http\Controllers\Admin\SampleRequestController::class, 'index'])->name('admin.sample-requests.index');
    Route::post('/sample-requests/{id}/update-status', [\App\Http\Controllers\Admin\SampleRequestController::class, 'updateStatus'])->name('admin.sample-requests.update-status');
    Route::post('/products/{id}/toggle-sample', [\App\Http\Controllers\Admin\SampleRequestController::class, 'toggleProductAvailability'])->name('admin.products.toggle-sample');

    Route::get('locales', [\App\Http\Controllers\LugarController::class, 'index'])->name('admin.lugares.index');
    Route::post('locales/store', [\App\Http\Controllers\LugarController::class, 'store'])->name('admin.lugares.store');
    Route::get('locales/delete/{id}', [\App\Http\Controllers\LugarController::class, 'delete'])->name('admin.lugares.delete');

    Route::controller(NewsletterCrud::class)->group(function () {
        Route::get('/newsletter', 'index')->name('admin.newsletter');
        Route::post('/newsletter/send', 'send')->name('admin.newsletter.send');
        Route::post('/newsletter/{id}/toggle', 'toggleActive')->name('admin.newsletter.toggle');
        Route::delete('/newsletter/{id}', 'deleteSubscriber')->name('admin.newsletter.delete');
    });
});