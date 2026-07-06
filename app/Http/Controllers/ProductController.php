<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = [];
        return view('product.index', compact('products'));
    }

    public function create()
    {
        return view('product.create');
    }

    public function store()
    {
        return redirect()->route('product.index')
            ->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit()
    {
        $product = [];
        return view('product.edit', compact('product'));
    }

    public function update()
    {
        return redirect()->route('product.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy()
    {
        return redirect()->route('product.index')
            ->with('success', 'Data berhasil dihapus.');
    }
}
