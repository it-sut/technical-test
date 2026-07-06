<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $inventories = [];
        return view('inventory.index', compact('inventories'));
    }

    public function create()
    {
        $products = [];
        return view('inventory.create', compact('products'));
    }

    public function store(Request $request)
    {
        return redirect()->route('inventory.index')
            ->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $inventory = [];
        return view('inventory.edit', compact('inventory'));
    }

    public function update(Request $request, $id)
    {
        return redirect()->route('inventory.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        return redirect()->route('inventory.index')
            ->with('success', 'Data berhasil dihapus.');
    }
}
