<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = [];
        return view('order.index', compact('orders'));
    }

    public function create()
    {
        $products = [];
        return view('order.create', compact('products'));
    }

    public function store()
    {
        return redirect()->route('order.index')
            ->with('success', 'Data berhasil ditambahkan.');
    }

    public function destroy()
    {
        return redirect()->route('order.index')
            ->with('success', 'Data berhasil dihapus.');
    }
}
