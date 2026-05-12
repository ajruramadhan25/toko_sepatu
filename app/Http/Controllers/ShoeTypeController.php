<?php

namespace App\Http\Controllers;

use App\Models\ShoeType;
use Illuminate\Http\Request;

class ShoeTypeController extends Controller
{
    public function index()
    {
        return view('types.index', [
            'types' => ShoeType::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:shoe_types,name'],
        ]);

        ShoeType::create(['name' => $request->input('name')]);

        return back()->with('success', 'Tipe sepatu berhasil ditambahkan.');
    }

    public function destroy(ShoeType $type)
    {
        $type->delete();

        return back()->with('success', 'Tipe sepatu berhasil dihapus.');
    }
}
