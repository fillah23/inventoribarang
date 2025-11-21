@extends('layouts.main')

@section('contents')
@include('layouts.sidebar')
<div id="main">
    <header class="mb-3">
        <a href="#" class="burger-btn d-block d-xl-none">
            <i class="bi bi-justify fs-3"></i>
        </a>
    </header>
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Data Barang</h3>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Data Barang</h5>
                    <!-- Tombol Tambah Barang -->
                    <button type="button" class="btn btn-primary btn-icon-text" data-bs-toggle="modal"
                        data-bs-target="#modalTambahBarang">
                        <i class="bi bi-plus-circle-fill me-2"></i> Tambah Barang
                    </button>
                </div>
                <div class="card-body">
                    <table class="table table-striped" id="table1">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Barang</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($barang as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>
                                    <span class="badge {{ $item->stok > 10 ? 'bg-success' : ($item->stok > 0 ? 'bg-warning' : 'bg-danger') }}">
                                        {{ $item->stok }}
                                    </span>
                                </td>
                                <td>
                                    <!-- Tombol Barang Masuk -->
                                    <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#modalBarangMasuk{{ $item->id }}" title="Barang Masuk">
                                        <i class="bi bi-box-arrow-in-down"></i>
                                    </button>

                                    <!-- Tombol Barang Keluar -->
                                    <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#modalBarangKeluar{{ $item->id }}" title="Barang Keluar">
                                        <i class="bi bi-box-arrow-up"></i>
                                    </button>

                                    <!-- Tombol Edit Barang -->
                                    <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#modalEditBarang{{ $item->id }}" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    
                                    <!-- Tombol Hapus Barang -->
                                    <button type="button" class="btn btn-danger btn-sm" 
                                        onclick="confirmDelete('{{ route('barang.destroy', $item->id) }}')" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                    <!-- Modal Barang Masuk -->
                                    <div class="modal fade text-left" id="modalBarangMasuk{{ $item->id }}" tabindex="-1" role="dialog"
                                        aria-labelledby="modalBarangMasukLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-scrollable" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header text-white">
                                                    <h5 class="modal-title" id="modalBarangMasukLabel">Barang Masuk - {{ $item->nama }}</h5>
                                                    <button type="button" class="close rounded-pill" data-bs-dismiss="modal"
                                                        aria-label="Close">
                                                        <i data-feather="x"></i>
                                                    </button>
                                                </div>
                                                <form action="{{ route('barang.masuk', $item->id) }}" method="POST">
                                                    @csrf
                                                    <div class="modal-body">
                                                        <div class="alert alert-info">
                                                            <strong>Stok Saat Ini:</strong> {{ $item->stok }}
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="jumlah">Jumlah Masuk <span class="text-danger">*</span></label>
                                                            <input type="number" class="form-control" name="jumlah" min="1" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="tanggal">Tanggal <span class="text-danger">*</span></label>
                                                            <input type="date" class="form-control" name="tanggal" value="{{ date('Y-m-d') }}" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="keterangan">Keterangan</label>
                                                            <textarea class="form-control" name="keterangan" rows="3" placeholder="Opsional"></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-success">
                                                            <i class="bi bi-check-circle"></i> Simpan
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal Barang Keluar -->
                                    <div class="modal fade text-left" id="modalBarangKeluar{{ $item->id }}" tabindex="-1" role="dialog"
                                        aria-labelledby="modalBarangKeluarLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-scrollable" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header text-white">
                                                    <h5 class="modal-title" id="modalBarangKeluarLabel">Barang Keluar - {{ $item->nama }}</h5>
                                                    <button type="button" class="close rounded-pill" data-bs-dismiss="modal"
                                                        aria-label="Close">
                                                        <i data-feather="x"></i>
                                                    </button>
                                                </div>
                                                <form action="{{ route('barang.keluar', $item->id) }}" method="POST">
                                                    @csrf
                                                    <div class="modal-body">
                                                        <div class="alert alert-warning">
                                                            <strong>Stok Tersedia:</strong> {{ $item->stok }}
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="jumlah">Jumlah Keluar <span class="text-danger">*</span></label>
                                                            <input type="number" class="form-control" name="jumlah" min="1" max="{{ $item->stok }}" required>
                                                            <small class="text-muted">Maksimal: {{ $item->stok }}</small>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="tanggal">Tanggal <span class="text-danger">*</span></label>
                                                            <input type="date" class="form-control" name="tanggal" value="{{ date('Y-m-d') }}" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="keterangan">Keterangan</label>
                                                            <textarea class="form-control" name="keterangan" rows="3" placeholder="Opsional"></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-info">
                                                            <i class="bi bi-check-circle"></i> Simpan
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal Edit Barang -->
                                    <div class="modal fade text-left" id="modalEditBarang{{ $item->id }}" tabindex="-1" role="dialog"
                                        aria-labelledby="modalEditBarangLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-scrollable" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="modalEditBarangLabel">Edit Barang</h5>
                                                    <button type="button" class="close rounded-pill" data-bs-dismiss="modal"
                                                        aria-label="Close">
                                                        <i data-feather="x"></i>
                                                    </button>
                                                </div>
                                                <form action="{{ route('barang.update', $item->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body">
                                                        <div class="form-group">
                                                            <label for="nama">Nama Barang <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" name="nama" value="{{ $item->nama }}" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="stok">Stok <span class="text-danger">*</span></label>
                                                            <input type="number" class="form-control" name="stok" value="{{ $item->stok }}" min="0" required>
                                                            <small class="text-muted">Edit manual stok (gunakan Barang Masuk/Keluar untuk tracking)</small>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>

    <!-- Modal Tambah Barang -->
    <div class="modal fade text-left" id="modalTambahBarang" tabindex="-1" role="dialog"
        aria-labelledby="modalTambahBarangLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahBarangLabel">Tambah Barang</h5>
                    <button type="button" class="close rounded-pill" data-bs-dismiss="modal"
                        aria-label="Close">
                        <i data-feather="x"></i>
                    </button>
                </div>
                <form action="{{ route('barang.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="nama">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama" required>
                        </div>
                        <div class="form-group">
                            <label for="stok">Stok Awal <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="stok" value="0" min="0" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @include('layouts.footer')
    <script>
        @if(session('success'))
        Swal.fire({
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            icon: 'success',
            confirmButtonText: 'OK'
        });
        @endif

        @if(session('error'))
        Swal.fire({
            title: 'Error!',
            text: "{{ session('error') }}",
            icon: 'error',
            confirmButtonText: 'OK'
        });
        @endif
    
        function confirmDelete(url) {
            Swal.fire({
                title: 'Anda yakin?',
                text: "Data barang dan semua transaksinya akan dihapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    var form = document.createElement('form');
                    form.action = url;
                    form.method = 'POST';
                    form.innerHTML = '@csrf @method("DELETE")';
                    document.body.appendChild(form);
                    form.submit();
                }
            })
        }
    </script>
</div>
@endsection
