<?php

namespace App\Http\Controllers;

use App\Models\Shoe;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q');
        $selectedBrand = $request->input('brand');
        $selectedType = $request->input('type');

        $shoes = Shoe::query();

        if ($query) {
            $shoes->where(function ($builder) use ($query) {
                $builder->where('name', 'like', "%{$query}%")
                    ->orWhere('brand', 'like', "%{$query}%")
                    ->orWhere('type', 'like', "%{$query}%");
            });
        }

        if ($selectedBrand) {
            $shoes->where('brand', $selectedBrand);
        }

        if ($selectedType) {
            $shoes->where('type', $selectedType);
        }

        return view('home', [
            'shoes' => $shoes->latest()->take(12)->get(),
            'query' => $query,
            'brands' => Shoe::select('brand')->distinct()->orderBy('brand')->pluck('brand'),
            'types' => Shoe::select('type')->distinct()->orderBy('type')->pluck('type'),
            'selectedBrand' => $selectedBrand,
            'selectedType' => $selectedType,
            'pageTitle' => request()->routeIs('categories.index') ? 'Kategori Sepatu - Toko Sepatu' : 'Toko Sepatu - Beranda',
        ]);
    }

    public function show(Shoe $shoe)
    {
        return view('shoes.show', [
            'shoe' => $shoe,
        ]);
    }
}
