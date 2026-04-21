@extends('adminlte::page')

@section('title', 'Tambah Transaksi')

@section('content_header')
    <h1>Tambah Transaksi Laundry</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('transaksi.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Pelanggan</label>
                <select name="pelanggan_id" class="form-control" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach($pelanggans as $pelanggan)
                        <option value="{{ $pelanggan->id }}">
                            {{ $pelanggan->nama_pelanggan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Service</label>
                <select name="service_id" class="form-control" required>
                    <option value="">-- Pilih Service --</option>
                    @foreach($services as $service)
                        <option value="{{ $service->id }}">
                        {{ $service->nama_service }}
                </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Berat (Kg)</label>
                <input type="number" name="berat" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Catatan</label>
                <textarea name="catatan" class="form-control"></textarea>
            </div>

            <button class="btn btn-success">
                <i class="fas fa-save"></i> Simpan
            </button>
            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>
@stop
