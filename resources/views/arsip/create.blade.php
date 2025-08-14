@extends('layout.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Tambah Data Arsip</h2>

    {{-- Tampilkan pesan error validasi --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('arsip.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="no_arsip" class="form-label">No Arsip</label>
            <input type="text" class="form-control" id="no_arsip" name="no_arsip" value="{{ old('no_arsip') }}" required>
        </div>

        <div class="mb-3">
            <label for="id_rak" class="form-label">ID Rak</label>
            <input type="text" class="form-control" id="id_rak" name="id_rak" value="{{ old('id_rak') }}" required>
        </div>

        <div class="mb-3">
            <label for="peg_nama" class="form-label">Nama Pegawai</label>
            <input type="text" class="form-control" id="peg_nama" name="peg_nama" value="{{ old('peg_nama') }}" required>
        </div>

        <div class="mb-3">
            <label for="peg_nip" class="form-label">NIP</label>
            <input type="text" class="form-control" id="peg_nip" name="peg_nip" value="{{ old('peg_nip') }}" required>
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('arsip.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-success">Simpan</button>
        </div>
    </form>
</div>
@endsection
