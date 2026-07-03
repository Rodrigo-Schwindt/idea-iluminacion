<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
 
    public function store(Request $request)
    {
        $cliente = Auth::guard('cliente')->user();
        
        if (!$cliente) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión');
        }

        // Obtener IDs válidos dinámicamente desde la base de datos
        $carritoContent = \App\Models\CarritoContent::with(['entregas', 'formasPago'])->first();
        
        $validDeliveryIds = $carritoContent && $carritoContent->entregas 
            ? $carritoContent->entregas->where('visible', 1)->pluck('id')->toArray()
            : ['retiro', 'reparto', 'convenir'];
        
        $validPaymentIds = $carritoContent && $carritoContent->formasPago 
            ? $carritoContent->formasPago->where('visible', 1)->pluck('id')->toArray()
            : ['mercadopago', 'transferencia', 'efectivo'];

        // Validación con IDs dinámicos
        $validated = $request->validate([
            'delivery_type' => ['required', Rule::in($validDeliveryIds)],
            'payment_method' => ['required', Rule::in($validPaymentIds)],
            'message' => 'nullable|string|max:1000',
            'attachment' => 'nullable|file|max:10240',
        ], [
            'delivery_type.required' => 'Debes seleccionar un tipo de entrega',
            'delivery_type.in' => 'El tipo de entrega seleccionado no es válido',
            'payment_method.required' => 'Debes seleccionar una forma de pago',
            'payment_method.in' => 'La forma de pago seleccionada no es válida',
        ]);

        $cartItems = CartItem::with('product')
            ->where('cliente_id', $cliente->id)
            ->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Tu carrito está vacío');
        }

        DB::beginTransaction();
        
        try {
            $subtotal = $cartItems->sum('subtotal');
            $totalDescuento = $cartItems->sum('discount_amount');
            $subtotalConDescuento = $subtotal - $totalDescuento;
            $iva = $subtotalConDescuento * 0.21;
            
            // Obtener costo de entrega si existe
            $costoEntrega = 0;
            if ($carritoContent && $carritoContent->entregas) {
                $entregaSeleccionada = $carritoContent->entregas()
                    ->where('id', $request->delivery_type)
                    ->where('visible', 1)
                    ->first();
                
                if ($entregaSeleccionada) {
                    $costoEntrega = $entregaSeleccionada->costo;
                }
            }
            
            $total = $subtotalConDescuento + $iva + $costoEntrega;

            $attachmentPath = null;
            if ($request->hasFile('attachment')) {
                $attachmentPath = $request->file('attachment')->store('orders/attachments', 'public');
            }

            // Obtener títulos de entrega y pago para guardarlos
            $deliveryTypeText = $request->delivery_type;
            $paymentMethodText = $request->payment_method;
            
            if ($carritoContent) {
                if ($carritoContent->entregas) {
                    $entrega = $carritoContent->entregas()->find($request->delivery_type);
                    if ($entrega) {
                        $deliveryTypeText = $entrega->title;
                    }
                }
                
                if ($carritoContent->formasPago) {
                    $pago = $carritoContent->formasPago()->find($request->payment_method);
                    if ($pago) {
                        $paymentMethodText = $pago->title;
                    }
                }
            }

            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'cliente_id' => $cliente->id,
                'subtotal' => $subtotal,
                'discount_amount' => $totalDescuento,
                'iva' => $iva,
                'delivery_cost' => $costoEntrega,
                'total' => $total,
                'delivery_type' => $deliveryTypeText,
                'delivery_type_id' => $request->delivery_type,
                'message' => $request->message,
                'payment_method' => $paymentMethodText,
                'payment_method_id' => $request->payment_method,
                'attachment' => $attachmentPath,
                'delivery_address' => $cliente->direccion,
                'delivery_postal_code' => $cliente->codigo_postal,
                'status' => 'pendiente',
                'purchase_date' => now(),
            ]);

            foreach ($cartItems as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'product_code' => $cartItem->product->code,
                    'product_name' => $cartItem->product->display_title,
                    'product_image' => $cartItem->product->display_image,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $cartItem->price,
                    'discount_percentage' => $cartItem->discount_percentage,
                    'subtotal' => $cartItem->subtotal,
                    'discount_amount' => $cartItem->discount_amount,
                    'total' => $cartItem->price_with_discount * $cartItem->quantity,
                ]);
            }

            CartItem::where('cliente_id', $cliente->id)->delete();

            DB::commit();

            return redirect()->route('client.proceso-compra')
                ->with('success', 'Pedido realizado exitosamente. Número de pedido: ' . $order->order_number)
                ->with('show_orders_tab', true);

        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($attachmentPath) {
                Storage::disk('public')->delete($attachmentPath);
            }

            return back()->with('error', 'Error al procesar el pedido: ' . $e->getMessage());
        }
    }

   
    public function show($id)
    {
        $cliente = Auth::guard('cliente')->user();
        
        $order = Order::with(['items.product', 'cliente'])
            ->where('id', $id)
            ->where('cliente_id', $cliente->id)
            ->firstOrFail();

        return view('pedido_detalle', compact('order'));
    }

   
    public function reorder($id)
    {
        $cliente = Auth::guard('cliente')->user();
        
        if (!$cliente) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión');
        }

        $order = Order::with('items.product')
            ->where('id', $id)
            ->where('cliente_id', $cliente->id)
            ->firstOrFail();

        DB::beginTransaction();
        
        try {
            $addedProducts = 0;
            
            foreach ($order->items as $item) {
                if (!$item->product || !$item->product->is_active) {
                    continue;
                }

                $cartItem = CartItem::where('cliente_id', $cliente->id)
                    ->where('product_id', $item->product_id)
                    ->first();

                if ($cartItem) {
                    $cartItem->quantity += $item->quantity;
                    $cartItem->save();
                } else {
                    CartItem::create([
                        'cliente_id' => $cliente->id,
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                        'price' => $item->product->price ?? $item->unit_price,
                        'discount_percentage' => 0,
                    ]);
                }
                
                $addedProducts++;
            }

            DB::commit();

            if ($addedProducts > 0) {
                return redirect()->route('client.proceso-compra')
                    ->with('success', "Se agregaron {$addedProducts} producto(s) al carrito")
                    ->with('show_cart_tab', true);
            } else {
                return back()->with('error', 'No se pudieron agregar productos al carrito. Los productos pueden no estar disponibles.');
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al recomprar: ' . $e->getMessage());
        }
    }
}