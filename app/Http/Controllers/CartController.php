<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
 
    public function index()
    {
        $cliente = Auth::guard('cliente')->user();
        
        if (!$cliente) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para ver tu carrito');
        }

        $cartItems = CartItem::with('product.images')
            ->where('cliente_id', $cliente->id)
            ->get();

        $subtotal = $cartItems->sum('subtotal');
        $totalDescuento = $cartItems->sum('discount_amount');
        $subtotalConDescuento = $subtotal - $totalDescuento;
        $iva = $subtotalConDescuento * 0.21;
        $total = $subtotalConDescuento + $iva;

        return view('carrito', compact('cartItems', 'subtotal', 'totalDescuento', 'subtotalConDescuento', 'iva', 'total'));
    }

 
    public function add(Request $request)
    {
        $cliente = Auth::guard('cliente')->user();
        
        if (!$cliente) {
            return response()->json([
                'success' => false,
                'message' => 'Debes iniciar sesión para agregar productos al carrito'
            ], 401);
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);

        if (!$product->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Este producto no está disponible'
            ], 400);
        }

        $cartItem = CartItem::where('cliente_id', $cliente->id)
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            $cartItem->quantity += $request->quantity;
            $cartItem->save();
        } else {
            $cartItem = CartItem::create([
                'cliente_id' => $cliente->id,
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'price' => $product->price ?? 0,
                'discount_percentage' => 0,
            ]);
        }

        $cartCount = $cliente->cartItems()->sum('quantity');

        return response()->json([
            'success' => true,
            'message' => 'Producto agregado al carrito',
            'cart_count' => $cartCount,
            'cart_item' => $cartItem
        ]);
    }

   
    public function updateQuantity(Request $request, $id)
    {
        $cliente = Auth::guard('cliente')->user();
        
        if (!$cliente) {
            return response()->json([
                'success' => false,
                'message' => 'No autorizado'
            ], 401);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cartItem = CartItem::where('id', $id)
            ->where('cliente_id', $cliente->id)
            ->firstOrFail();

        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        $cartItems = CartItem::where('cliente_id', $cliente->id)->get();
        $subtotal = $cartItems->sum('subtotal');
        $totalDescuento = $cartItems->sum('discount_amount');
        $subtotalConDescuento = $subtotal - $totalDescuento;
        $iva = $subtotalConDescuento * 0.21;
        $total = $subtotalConDescuento + $iva;
        $cartCount = $cartItems->sum('quantity');

        return response()->json([
            'success' => true,
            'message' => 'Cantidad actualizada',
            'item_subtotal' => number_format($cartItem->subtotal, 2, ',', '.'),
            'item_price_with_discount' => number_format($cartItem->price_with_discount, 2, ',', '.'),
            'subtotal' => number_format($subtotal, 2, ',', '.'),
            'total_descuento' => number_format($totalDescuento, 2, ',', '.'),
            'subtotal_con_descuento' => number_format($subtotalConDescuento, 2, ',', '.'),
            'iva' => number_format($iva, 2, ',', '.'),
            'total' => number_format($total, 2, ',', '.'),
            'cart_count' => $cartCount
        ]);
    }

   
    public function remove($id)
    {
        $cliente = Auth::guard('cliente')->user();
        
        if (!$cliente) {
            return response()->json([
                'success' => false,
                'message' => 'No autorizado'
            ], 401);
        }

        $cartItem = CartItem::where('id', $id)
            ->where('cliente_id', $cliente->id)
            ->firstOrFail();

        $cartItem->delete();

        $cartItems = CartItem::where('cliente_id', $cliente->id)->get();
        $subtotal = $cartItems->sum('subtotal');
        $totalDescuento = $cartItems->sum('discount_amount');
        $subtotalConDescuento = $subtotal - $totalDescuento;
        $iva = $subtotalConDescuento * 0.21;
        $total = $subtotalConDescuento + $iva;
        $cartCount = $cartItems->sum('quantity');

        return response()->json([
            'success' => true,
            'message' => 'Producto eliminado del carrito',
            'subtotal' => number_format($subtotal, 2, ',', '.'),
            'total_descuento' => number_format($totalDescuento, 2, ',', '.'),
            'subtotal_con_descuento' => number_format($subtotalConDescuento, 2, ',', '.'),
            'iva' => number_format($iva, 2, ',', '.'),
            'total' => number_format($total, 2, ',', '.'),
            'cart_count' => $cartCount,
            'is_empty' => $cartCount === 0
        ]);
    }

   
    public function clear()
    {
        $cliente = Auth::guard('cliente')->user();
        
        if (!$cliente) {
            return redirect()->route('login');
        }

        CartItem::where('cliente_id', $cliente->id)->delete();

        return redirect()->route('cart.index')->with('success', 'Carrito vaciado exitosamente');
    }

   
    public function count()
    {
        $cliente = Auth::guard('cliente')->user();
        
        if (!$cliente) {
            return response()->json(['count' => 0]);
        }

        $count = $cliente->cartItems()->sum('quantity');

        return response()->json(['count' => $count]);
    }
}