<?php

namespace App\Http\Controllers;

use App\Models\Shoe;
use App\Models\ShoeVariant;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $items = [];
        $total = 0;

        foreach ($cart as $key => $cartItem) {
            if (is_array($cartItem)) {
                $shoe = Shoe::find($cartItem['shoe_id']);
                $variant = ShoeVariant::find($cartItem['variant_id'] ?? null);
                $quantity = $cartItem['quantity'];
                $price = $variant ? $variant->price : ($shoe?->price ?? 0);
                $subtotal = $price * $quantity;

                if (! $shoe) {
                    continue;
                }

                $items[] = [
                    'shoe' => $shoe,
                    'variant' => $variant,
                    'size' => $cartItem['size'] ?? null,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];

                $total += $subtotal;
            } else {
                $shoe = Shoe::find($key);
                if (! $shoe) {
                    continue;
                }

                $quantity = $cartItem;
                $subtotal = $shoe->price * $quantity;
                $items[] = [
                    'shoe' => $shoe,
                    'variant' => null,
                    'size' => null,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];
                $total += $subtotal;
            }
        }

        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request, Shoe $shoe)
    {
        // Determine if variant and size are required
        $hasVariants = $shoe->variants->isNotEmpty();
        $hasSizes = !empty($shoe->sizes);

        // Build validation rules based on shoe configuration
        $rules = [];
        
        if ($hasVariants) {
            $rules['variant_id'] = ['required', 'integer'];
        } else {
            $rules['variant_id'] = ['nullable', 'integer'];
        }
        
        if ($hasVariants || $hasSizes) {
            $rules['size'] = ['required', 'string'];
        } else {
            $rules['size'] = ['nullable', 'string'];
        }

        $data = $request->validate($rules);

        $variant = null;
        $variantId = $data['variant_id'] ?? null;

        if ($variantId) {
            $variant = ShoeVariant::where('shoe_id', $shoe->id)->find($variantId);
            if (! $variant) {
                return back()->with('error', 'Varian sepatu tidak ditemukan.');
            }
        }

        // Check stock availability
        $currentQuantity = 0;
        $cart = session('cart', []);
        $key = $shoe->id . '|' . ($variant?->id ?? 'default') . '|' . ($data['size'] ?? '');

        if (isset($cart[$key])) {
            $currentQuantity = $cart[$key]['quantity'];
        }

        $requestedQuantity = $currentQuantity + 1;
        $availableStock = $variant ? $variant->stock : $shoe->stock;

        if ($availableStock < $requestedQuantity) {
            $itemName = $variant ? "{$variant->name} ({$shoe->name})" : $shoe->name;
            return back()->with('error', "Stok {$itemName} tidak mencukupi. Tersedia: {$availableStock}.");
        }

        $cart[$key] = [
            'shoe_id' => $shoe->id,
            'variant_id' => $variant?->id,
            'size' => $data['size'] ?? null,
            'quantity' => $requestedQuantity,
        ];

        session(['cart' => $cart]);

        return back()->with('success', 'Sepatu berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'key' => ['required', 'string'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = session('cart', []);

        if (! isset($cart[$data['key']])) {
            return back()->with('error', 'Item tidak ditemukan di keranjang.');
        }

        $item = $cart[$data['key']];
        $shoe = Shoe::find($item['shoe_id']);

        if (! $shoe) {
            return back()->with('error', 'Sepatu tidak ditemukan.');
        }

        // Check stock availability
        $availableStock = 0;
        if (! empty($item['variant_id'])) {
            $variant = ShoeVariant::find($item['variant_id']);
            if ($variant) {
                $availableStock = $variant->stock;
            }
        } else {
            $availableStock = $shoe->stock;
        }

        if ($availableStock < $data['quantity']) {
            $itemName = ! empty($item['variant_id']) && isset($variant) ? "{$variant->name} ({$shoe->name})" : $shoe->name;
            return back()->with('error', "Stok {$itemName} tidak mencukupi. Tersedia: {$availableStock}.");
        }

        $cart[$data['key']]['quantity'] = $data['quantity'];
        session(['cart' => $cart]);

        return back()->with('success', 'Jumlah item berhasil diperbarui.');
    }

    public function remove(Request $request)
    {
        $data = $request->validate([
            'key' => ['required', 'string'],
        ]);

        $cart = session('cart', []);
        unset($cart[$data['key']]);
        session(['cart' => $cart]);

        return back()->with('success', 'Item keranjang dihapus.');
    }
}
