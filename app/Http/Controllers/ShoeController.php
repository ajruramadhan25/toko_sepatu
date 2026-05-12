<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Shoe;
use App\Models\ShoeType;
use App\Models\ShoeVariant;
use App\Models\ShoeVariantSize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ShoeController extends Controller
{
    public function index(Request $request)
    {
        $query = Shoe::query();

        if ($request->has('q') && $request->q) {
            $search = $request->q;
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('type', 'like', "%{$search}%");
            });
        }

        return view('shoes.index', [
            'shoes' => $query->latest()->paginate(12)->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('shoes.form', [
            'shoe' => new Shoe(),
            'brands' => Brand::orderBy('name')->pluck('name'),
            'types' => ShoeType::orderBy('name')->pluck('name'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'brand' => ['required', 'string', 'max:120'],
            'type' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'url'],
            'image_file' => ['nullable', 'image', 'max:2048'],
            'sizes' => ['nullable', 'string'],
            'variant_name' => ['nullable', 'array'],
            'variant_name.*' => ['nullable', 'string', 'max:120'],
            'variant_price' => ['nullable', 'array'],
            'variant_price.*' => ['nullable', 'numeric', 'min:0'],
            'variant_stock' => ['nullable', 'array'],
            'variant_stock.*' => ['nullable', 'integer', 'min:0'],
            'variant_image' => ['nullable', 'array'],
            'variant_image.*' => ['nullable', 'image', 'max:2048'],
        ]);

        $data['slug'] = str()->slug($data['name']);

        // Make slug unique if it already exists
        $originalSlug = $data['slug'];
        $counter = 1;
        while (Shoe::where('slug', $data['slug'])->exists()) {
            $data['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('shoes', 'public');
            $data['image'] = Storage::url($path);
        }

        $data['image'] = $data['image'] ?? 'https://images.unsplash.com/photo-1528701800489-20b4abb56b4c?auto=format&fit=crop&w=900&q=80';

        $this->syncBrandAndType($data);

        $shoe = Shoe::create($data);

        $this->saveVariants($shoe, $request);

        return redirect()->route('shoes.admin.index')->with('success', 'Sepatu berhasil ditambahkan.');
    }

    public function edit(Shoe $shoe)
    {
        return view('shoes.form', [
            'shoe' => $shoe,
            'brands' => Brand::orderBy('name')->pluck('name'),
            'types' => ShoeType::orderBy('name')->pluck('name'),
        ]);
    }

    public function update(Request $request, Shoe $shoe)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'brand' => ['required', 'string', 'max:120'],
            'type' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'url'],
            'image_file' => ['nullable', 'image', 'max:2048'],
            'sizes' => ['nullable', 'string'],
            'variant_name' => ['nullable', 'array'],
            'variant_name.*' => ['nullable', 'string', 'max:120'],
            'variant_price' => ['nullable', 'array'],
            'variant_price.*' => ['nullable', 'numeric', 'min:0'],
            'variant_stock' => ['nullable', 'array'],
            'variant_stock.*' => ['nullable', 'integer', 'min:0'],
            'variant_image' => ['nullable', 'array'],
            'variant_image.*' => ['nullable', 'image', 'max:2048'],
        ]);

        $data['slug'] = str()->slug($data['name']);

        // Make slug unique if it already exists
        $originalSlug = $data['slug'];
        $counter = 1;
        while (Shoe::where('slug', $data['slug'])->where('id', '!=', $shoe->id)->exists()) {
            $data['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('shoes', 'public');
            $data['image'] = Storage::url($path);
        }

        $data['image'] = $data['image'] ?? $shoe->image;

        $this->syncBrandAndType($data);

        $shoe->update($data);
        $shoe->variants()->delete();
        $this->saveVariants($shoe, $request);

        return redirect()->route('shoes.admin.index')->with('success', 'Data sepatu diperbarui.');
    }

    private function saveVariants(Shoe $shoe, Request $request)
    {
        $variantNames = array_filter($request->input('variant_name', []));
        $variantPrices = $request->input('variant_price', []);
        $variantStocks = $request->input('variant_stock', []);
        $variantImages = $request->file('variant_image', []);

        $totalStock = 0;

        foreach ($variantNames as $index => $name) {
            if (trim($name) === '') {
                continue;
            }

            $price = $variantPrices[$index] ?? $shoe->price;
            $stock = $variantStocks[$index] ?? 0;
            $imagePath = null;

            if (! empty($variantImages[$index])) {
                $path = $variantImages[$index]->store('shoe_variants', 'public');
                $imagePath = Storage::url($path);
            }

            ShoeVariant::create([
                'shoe_id' => $shoe->id,
                'name' => $name,
                'price' => $price,
                'stock' => $stock,
                'image' => $imagePath,
            ]);

            $totalStock += $stock;
        }

        if ($totalStock > 0) {
            $shoe->update(['stock' => $totalStock]);
        }
    }

    private function syncBrandAndType(array &$data): void
    {
        if (! empty($data['brand'])) {
            Brand::firstOrCreate(['name' => $data['brand']]);
        }

        if (! empty($data['type'])) {
            ShoeType::firstOrCreate(['name' => $data['type']]);
        }
    }

    public function destroy(Shoe $shoe)
    {
        $shoe->delete();

        return back()->with('success', 'Sepatu berhasil dihapus.');
    }
}
