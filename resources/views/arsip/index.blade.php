@extends('layout.app')

@section('content')
    <h2>DAFTAR ARSIP</h2>

    <form action="{{ route('arsip.index') }}" method="GET" class="mb-3" style="display: flex; gap: 8px;">
        <input type="text" name="search" placeholder="Cari arsip..." value="{{ request('search') }}" class="form-control"
            style="max-width: 300px;">
        <button type="submit" class="btn btn-primary">Cari</button>
        <a href="{{ route('arsip.index') }}" class="btn btn-secondary">Reset</a>
    </form>
    {{-- Form Cetak --}}
    <form id="formCetak" action="{{ route('arsip.cetak') }}" method="GET" target="_blank">
        <div class="d-flex justify-content-between mb-3">
            <div class="btn-group" role="group">
                <a href="{{ route('arsip.create') }}" class="btn btn-success">+ Tambah Data</a>
                <button type="button" id="selectAll" class="btn btn-primary">Pilih Semua</button>
                <button type="button" id="btnCetak" class="btn btn-warning">Cetak Arsip</button>
                <a href="{{ route('arsip.cetakKelompok') }}" target="_blank" class="btn"
                    style="background-color:#ff8c00; color:white;">Cetak Kelompok</a>
            </div>
        </div>
    </form>

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th><input type="checkbox" id="checkMaster"></th>
                <th>No Arsip</th>
                <th>ID Rak</th>
                <th>Nama Pegawai</th>
                <th>NIP</th>
                <th style="width: 150px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($arsip as $a)
                <tr>
                    <td><input type="checkbox" name="selected[]" value="{{ $a->id }}"></td>
                    <td>{{ $a->no_arsip }}</td>
                    <td>{{ $a->id_rak }}</td>
                    <td>{{ $a->peg_nama }}</td>
                    <td>{{ $a->peg_nip }}</td>
                    <td>
                        <a href="{{ route('arsip.edit', $a->id) }}" class="btn btn-sm btn-primary">Edit</a>

                        {{-- Form Hapus --}}
                        <form action="{{ route('arsip.destroy', $a->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="confirm('Apakah anda yakin?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data arsip</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="d-flex justify-content-end">
        {{ $arsip->links() }}
    </div>
    </form>

<script>
    // Tombol Pilih Semua
    document.getElementById('selectAll').onclick = function() {
        let checkboxes = document.querySelectorAll('input[name="selected[]"]');
        let allChecked = Array.from(checkboxes).every(cb => cb.checked);
        checkboxes.forEach(cb => cb.checked = !allChecked);
    };

    // Checkbox master di header tabel
    document.getElementById('checkMaster').onclick = function() {
        let checkboxes = document.querySelectorAll('input[name="selected[]"]');
        checkboxes.forEach(cb => cb.checked = this.checked);
    };

    // Tombol Cetak (kirim parameter flat supaya controller yang menggunakan $request->all() aman)
    document.getElementById('btnCetak').onclick = function() {
        // ambil id terpilih
        let selected = Array.from(document.querySelectorAll('input[name="selected[]"]:checked'))
                            .map(cb => cb.value);

        if (selected.length === 0) {
            alert("Pilih minimal 1 data untuk dicetak!");
            return;
        }

        // buat query string dengan kunci numerik: 0=1&1=2&2=3
        let query = selected.map((id, idx) => `${idx}=${encodeURIComponent(id)}`).join('&');

        let url = "{{ route('arsip.cetak') }}" + "?" + query;

        // debug: tampilkan di console (bisa dihapus nanti)
        console.log('URL cetak:', url);
        console.log('Selected flat array:', selected);

        // buka di tab baru
        window.open(url, '_blank');
    };
</script>


@endsection
