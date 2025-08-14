@extends('layout.app')

@section('content')
<h2>Edit Arsip</h2>

<form action="{{ route('arsip.update', $arsip->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>No Arsip</label>
        <input type="text" name="no_arsip" class="form-control" value="{{ $arsip->no_arsip }}" required>
    </div>

    <div class="mb-3">
        <label>ID Rak</label>
        <input type="text" name="id_rak" class="form-control" value="{{ $arsip->id_rak }}" required>
    </div>

    <div class="mb-3">
        <label>NIP Pegawai</label>
        <input type="text" name="peg_nip" class="form-control" value="{{ $arsip->peg_nip }}" required>
    </div>

    <div class="mb-3">
        <label>Nama Pegawai</label>
        <input type="text" name="peg_nama" class="form-control" value="{{ $arsip->peg_nama }}" required>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('arsip.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
