@extends('adminlte::page')

@section('title', 'Edit Transaksi')

@section('content_header')
    <h1>Edit Transaksi Laundry</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Pelanggan</label>
                <select name="pelanggan_id" class="form-control" required>
                    @foreach($pelanggans as $pelanggan)
                        <option value="{{ $pelanggan->id }}"
                            {{ $pelanggan->id == $transaksi->pelanggan_id ? 'selected' : '' }}>
                            {{ $pelanggan->nama_pelanggan}}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Service</label>
                <select name="service_id" class="form-control" required>
                    @foreach($services as $service)
                        <option value="{{ $service->id }}"
                            {{ $service->id == $transaksi->service_id ? 'selected' : '' }}>
                            {{ $service->nama_service }} - Rp {{ number_format($service->harga) }}/Kg
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Berat (Kg)</label>
                <input type="number" name="berat" class="form-control"
                       value="{{ $transaksi->berat }}" required>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="proses" {{ $transaksi->status == 'proses' ? 'selected' : '' }}>Proses</option>
                    <option value="selesai" {{ $transaksi->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="diambil" {{ $transaksi->status == 'diambil' ? 'selected' : '' }}>Diambil</option>
                </select>
            </div>

            <div class="form-group">
                <label>Catatan</label>
                <textarea name="catatan" class="form-control">{{ $transaksi->catatan }}</textarea>
            </div>

            <button class="btn btn-success">
                <i class="fas fa-save"></i> Update
            </button>
            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>
@stop
