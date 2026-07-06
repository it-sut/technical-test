<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = [];
        return view('category.index', compact('categories'));
    }

    public function create()
    {
        return view('category.create');
    }

    public function store()
    {
        return redirect()->route('category.index')
            ->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit()
    {
        $category = [];
        return view('category.edit', compact('category'));
    }

    public function update()
    {
        return redirect()->route('category.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy()
    {
        return redirect()->route('category.index')
            ->with('success', 'Data berhasil dihapus.');
    }
}
