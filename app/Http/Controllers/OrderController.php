<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\Product;
use App\Mail\OrderConfirmation;
use App\Mail\OrderStatusUpdated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class OrderController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('auth'),
        ];
    }

    public function index()
    {
        $orders = Order::with('user')->latest()->paginate(20);
        return view('orders.index', compact('orders'));
    }

    public function myOrders()
    {
        $orders = Order::where('user_id', auth()->id())->latest()->paginate(10);
        return view('orders.my-orders', compact('orders'));
    }

    public function show(Order $order)
    {
        if (auth()->user()->role !== 'admin' && $order->user_id !== auth()->id()) {
            abort(403);
        }
        $order->load('items.product');
        return view('orders.show', compact('order'));
    }

    // CHECKOUT FORM - DISPLAY THE CHECKOUT PAGE
    public function checkoutForm()
    {
        $cartItems = Cart::where('user_id', auth()->id())->with('product')->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }
        
        $total = 0;
        foreach ($cartItems as $item) {
            $price = $item->product->sale_price && $item->product->sale_price < $item->product->price 
                ? $item->product->sale_price 
                : $item->product->price;
            $total += $price * $item->quantity;
        }
        
        return view('orders.checkout', compact('cartItems', 'total'));
    }

    public function checkout(Request $request)
    {
        $cartItems = Cart::where('user_id', auth()->id())->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $request->validate([
            'shipping_address' => 'required|string',
            'payment_method' => 'required|in:cash,gcash,card'
        ]);

        DB::beginTransaction();

        try {
            $subtotal = 0;
            foreach ($cartItems as $item) {
                $price = $item->product->sale_price && $item->product->sale_price < $item->product->price 
                    ? $item->product->sale_price 
                    : $item->product->price;
                $subtotal += $price * $item->quantity;
            }

            $tax = round($subtotal * 0.12, 2);
            $shippingFee = 50;
            $total = $subtotal + $tax + $shippingFee;

            $order = Order::create([
                'user_id' => auth()->id(),
                'subtotal' => $subtotal,
                'tax' => $tax,
                'shipping_fee' => $shippingFee,
                'total' => $total,
                'shipping_address' => $request->shipping_address,
                'payment_method' => $request->payment_method,
                'status' => 'pending',
                'payment_status' => 'pending',
                'order_number' => 'ORD-' . strtoupper(uniqid()),
            ]);

            foreach ($cartItems as $item) {
                $price = $item->product->sale_price && $item->product->sale_price < $item->product->price 
                    ? $item->product->sale_price 
                    : $item->product->price;
                    
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $price,
                    'subtotal' => $price * $item->quantity
                ]);

                // Update stock
                $product = Product::find($item->product_id);
                $product->stock_quantity -= $item->quantity;
                $product->save();
            }

            Cart::where('user_id', auth()->id())->delete();

            DB::commit();

            // Send order confirmation email
            try {
                Mail::to(auth()->user()->email)->queue(new OrderConfirmation($order));
            } catch (\Exception $e) {
                \Log::error('Order confirmation email failed: ' . $e->getMessage());
            }

            return redirect()->route('orders.show', $order)
                ->with('success', 'Order placed successfully! Check your email for confirmation.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled'
        ]);

        $oldStatus = $order->status;
        $newStatus = $request->status;

        // Update order status
        $order->update(['status' => $newStatus]);

        // Send email to customer about status update
        try {
            Mail::to($order->user->email)->queue(new OrderStatusUpdated($order, $oldStatus, $newStatus));
            \Log::info('Status update email sent to: ' . $order->user->email);
        } catch (\Exception $e) {
            \Log::error('Status update email failed: ' . $e->getMessage());
        }

        $message = "Order status updated from " . ucfirst($oldStatus) . " to " . ucfirst($newStatus);
        
        if ($newStatus == 'completed') {
            $message .= "! Customer has been notified via email.";
        }

        return redirect()->back()->with('success', $message);
    }
}