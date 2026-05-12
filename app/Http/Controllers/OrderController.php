<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Shoe;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'customer') {
            $orders = $user->orders()->with('items.shoe')->latest()->get();
        } else {
            $orders = Order::with('user', 'items.shoe')->latest()->get();
        }

        return view('orders.index', compact('orders'));
    }

    public function process()
    {
        $user = auth()->user();

        if (! in_array($user->role, ['admin', 'karyawan'], true)) {
            abort(403, 'Akses ditolak.');
        }

        $orders = Order::with('user', 'items.shoe')->latest()->get();

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if (auth()->user()->role === 'customer' && auth()->id() !== $order->user_id) {
            abort(403, 'Akses ditolak.');
        }

        $order->load('items.shoe', 'user');

        return view('orders.show', compact('order'));
    }

    public function store(Request $request)
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return back()->with('error', 'Keranjang Anda masih kosong.');
        }

        $data = $request->validate([
            'address_id' => ['nullable', 'exists:addresses,id'],
            'shipping_address' => ['nullable', 'string', 'max:500', 'required_without:address_id'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'payment_method' => ['required', 'string', 'in:bca,mandiri,bni,bri,qris'],
            'notes' => ['nullable', 'string'],
        ]);

        $shippingAddress = null;
        if (! empty($data['address_id'])) {
            $address = auth()->user()->addresses()->find($data['address_id']);
            if (! $address) {
                return back()->with('error', 'Alamat tersimpan tidak valid.');
            }
            $shippingAddress = $address->address;
        }

        $shippingAddress = $shippingAddress ?: ($data['shipping_address'] ?? null);

        if (! $shippingAddress) {
            return back()->with('error', 'Pilih alamat tersimpan atau masukkan alamat pengiriman.');
        }

        $data['shipping_address'] = $shippingAddress;

        $total = 0;
        $stockErrors = [];

        // First pass: validate stock availability
        foreach ($cart as $item) {
            $shoe = Shoe::find($item['shoe_id']);
            if (! $shoe) {
                $stockErrors[] = 'Sepatu tidak ditemukan.';
                continue;
            }

            $quantity = $item['quantity'];
            $availableStock = 0;

            if (! empty($item['variant_id'])) {
                $variant = $shoe->variants()->find($item['variant_id']);
                if ($variant) {
                    $availableStock = $variant->stock;
                    if ($availableStock < $quantity) {
                        $stockErrors[] = "Stok {$variant->name} ({$shoe->name}) tidak mencukupi. Tersedia: {$availableStock}, diminta: {$quantity}.";
                    }
                } else {
                    $stockErrors[] = 'Varian sepatu tidak ditemukan.';
                }
            } else {
                $availableStock = $shoe->stock;
                if ($availableStock < $quantity) {
                    $stockErrors[] = "Stok {$shoe->name} tidak mencukupi. Tersedia: {$availableStock}, diminta: {$quantity}.";
                }
            }
        }

        if (! empty($stockErrors)) {
            return back()->with('error', 'Pesanan tidak dapat diproses: ' . implode(' ', $stockErrors));
        }

        // Second pass: calculate total and create order
        foreach ($cart as $item) {
            $shoe = Shoe::find($item['shoe_id']);
            if (! $shoe) {
                continue;
            }

            $price = $shoe->price;
            $variantName = null;
            $variantSize = null;

            if (! empty($item['variant_id'])) {
                $variant = $shoe->variants()->find($item['variant_id']);
                if ($variant) {
                    $price = $variant->price;
                    $variantName = $variant->name;
                }
            }

            if (! empty($item['size'])) {
                $variantSize = $item['size'];
            }

            $total += $price * $item['quantity'];
        }

        $order = Order::create([
            'user_id' => auth()->id(),
            'status' => 'pending',
            'shipping_address' => $data['shipping_address'],
            'customer_phone' => $data['customer_phone'],
            'payment_method' => $data['payment_method'],
            'total' => $total,
            'notes' => $data['notes'] ?? null,
        ]);

        // Third pass: create order items and reduce stock
        foreach ($cart as $item) {
            $shoe = Shoe::find($item['shoe_id']);
            if (! $shoe) {
                continue;
            }

            $price = $shoe->price;
            $variantName = null;
            $variantSize = null;

            if (! empty($item['variant_id'])) {
                $variant = $shoe->variants()->find($item['variant_id']);
                if ($variant) {
                    $price = $variant->price;
                    $variantName = $variant->name;
                    // Reduce variant stock
                    $variant->decrement('stock', $item['quantity']);
                }
            } else {
                // Reduce shoe stock
                $shoe->decrement('stock', $item['quantity']);
            }

            if (! empty($item['size'])) {
                $variantSize = $item['size'];
            }

            OrderItem::create([
                'order_id' => $order->id,
                'shoe_id' => $shoe->id,
                'variant_name' => $variantName,
                'variant_size' => $variantSize,
                'quantity' => $item['quantity'],
                'price' => $price,
            ]);
        }

        session()->forget('cart');

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dibuat.');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => ['required', 'in:pending,processing,completed,cancelled'],
        ]);

        if (! in_array(auth()->user()->role, ['admin', 'karyawan'], true)) {
            abort(403, 'Akses ditolak.');
        }

        $newStatus = $request->input('status');
        $oldStatus = $order->status;

        // Handle stock management based on status changes
        if ($newStatus === 'cancelled' && $oldStatus !== 'cancelled') {
            // Order is being cancelled - restore stock
            foreach ($order->items as $item) {
                if ($item->variant_name) {
                    // This is a variant item - find the variant and restore stock
                    $variant = $item->shoe->variants()->where('name', $item->variant_name)->first();
                    if ($variant) {
                        $variant->increment('stock', $item->quantity);
                    }
                } else {
                    // This is a regular shoe item - restore stock to the shoe
                    $item->shoe->increment('stock', $item->quantity);
                }
            }
        } elseif ($oldStatus === 'cancelled' && $newStatus !== 'cancelled') {
            // Order is being reactivated from cancelled - reduce stock again
            foreach ($order->items as $item) {
                if ($item->variant_name) {
                    // This is a variant item - find the variant and reduce stock
                    $variant = $item->shoe->variants()->where('name', $item->variant_name)->first();
                    if ($variant) {
                        $variant->decrement('stock', $item->quantity);
                    }
                } else {
                    // This is a regular shoe item - reduce stock from the shoe
                    $item->shoe->decrement('stock', $item->quantity);
                }
            }
        }

        $order->update(['status' => $newStatus]);

        $message = 'Status pesanan berhasil diperbarui.';
        if ($newStatus === 'completed') {
            $message .= ' Pesanan telah selesai. Silakan cetak struk untuk pelanggan.';
        }

        return back()->with('success', $message);
    }

    public function printReceipt(Order $order)
    {
        if (auth()->user()->role === 'customer' && auth()->id() !== $order->user_id) {
            abort(403, 'Akses ditolak.');
        }

        if (strtolower($order->status) !== 'completed') {
            abort(403, 'Struk hanya dapat dicetak untuk pesanan yang sudah selesai.');
        }

        $order->load('items.shoe', 'user');

        return view('orders.receipt', compact('order'));
    }
}
