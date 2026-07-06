@extends('layouts.app')

@section('content')
<h1 class="h3 mb-2 text-gray-800">Tambah Inventaris</h1>
<p class="mb-4">Isi form berikut untuk menambahkan data baru.</p>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Form Tambah Inventaris</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('inventory.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="kode">Produk</label>
                <select class="form-control @error('kode') is-invalid @enderror" id="kode" name="kode">
                    <option value="">Pilih Produk</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->kode }}" {{ old('kode') == $product->kode ? 'selected' : '' }}>
                            {{ $product->kode }} - {{ $product->nama }}
                        </option>
                    @endforeach
                </select>
                @error('kode')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="nama">Kuantitas</label>
                <input type="number" min="0" max="100000" class="form-control @error('nama') is-invalid @enderror"
                       id="nama" name="nama" value="{{ old('nama') }}" placeholder="Masukkan kuantitas">
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('inventory.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
