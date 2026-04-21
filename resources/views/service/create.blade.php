@extends('adminlte::page')

@section('title', 'Tambah Service')

@section('content_header')
    <h1>Tambah Service</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
             <form action="{{ route('service.store') }}" method="POST" enctype="multipart/form-data">
                @csrf 

                <div class="form-group">
                    <label for="nama_service">Nama Service</label>
                    <input type="text" name="nama_service" class="form-control @error('nama_service') is-invalid @enderror" id="nama_service" required value="{{ old('nama_service') }}">
                    @error('nama_service')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="kg">Kg</label>
                    <input type="text" name="kg" class="form-control @error('kg') is-invalid @enderror" id="kg" required value="{{ old('kg') }}">
                    @error('kg')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="harga">Harga</label>
                    <input type="text" name="harga" class="form-control @error('harga') is-invalid @enderror" id="harga" required value="{{ old('harga') }}">
                    @error('harga')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="estimasi_hari">Estimasi Hari</label>
                    <input type="text" name="estimasi_hari" class="form-control @error('estimasi_hari') is-invalid @enderror" id="estimasi_hari" required value="{{ old('estimasi_hari') }}">
                    @error('estimasi_hari')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('service.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@stop