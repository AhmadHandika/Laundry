@extends('adminlte::page')

@section('title', 'Data Transaksi')

@section('content_header')
    <h1>Data Transaksi Laundry</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ route('transaksi.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Transaksi
        </a>
    </div>

    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pelanggan</th>
                    <th>Service</th>
                    <th>Berat (Kg)</th>
                    <th>Total</th>
                    <th>Aksi</th>
                    <th>Status</th>
                    <th>Tgl Masuk</th>   
                </tr>
            </thead>
            <tbody>
                @foreach($transaksis as $index => $transaksi)
                <tr>
                    <td>{{ $index + $transaksis->firstItem() }}</td>
                    <td>{{ $transaksi->pelanggan->nama_pelanggan }}</td>
                    <td>{{ $transaksi->service->nama_service }}</td>
                    <td>{{ $transaksi->berat }}</td>
                    <td>Rp {{ number_format($transaksi->total_harga) }}</td>
                    <td>
                        <a  href="{{ route('transaksi.edit', $transaksi->id) }}"
                            class="btn btn-warning btn-sm">
                        <i  class="fas fa-edit"></i>
                        </a>
                    </td>

                    <td>
                        <span class="badge badge-info">
                            {{ $transaksi->status }}
                        </span>
                    </td>
                    <td>{{ $transaksi->tanggal_masuk }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $transaksis->links() }}
    </div>
</div>
@stop
