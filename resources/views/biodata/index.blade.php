<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UTS Pem Web</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-white d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ route('biodata.index') }}">UTS Pem Web</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav gap-2">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('biodata.index') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#fitur">Features</a>
                    </li>
                    <li class="nav-item">
                        <span class="nav-link text-muted">(Masukkan Nama)</span>
                    </li>
                    <li class="nav-item">
                        <span class="nav-link text-muted">(Masukkan NIM)</span>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-4 flex-grow-1" id="fitur">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row row-cols-1 row-cols-md-3 g-4">
            <div class="col">
                <div class="card h-100 shadow-sm border-light-subtle d-flex align-items-center justify-content-center p-5">
                    <button
                        type="button"
                        class="btn btn-success rounded-circle d-flex align-items-center justify-content-center fs-1 fw-light"
                        style="width: 72px; height: 72px;"
                        data-bs-toggle="modal"
                        data-bs-target="#modalTambah"
                        title="Tambah Biodata">
                        +
                    </button>
                </div>
            </div>

            @foreach ($biodatas as $item)
                <div class="col">
                    <div class="card h-100 shadow-sm border-light-subtle">
                        <img
                            src="{{ $item->foto ? asset('storage/' . $item->foto) : 'https://via.placeholder.com/400x450?text=No+Photo' }}"
                            class="card-img-top object-fit-cover"
                            style="height: 360px;"
                            alt="{{ $item->nama }}">

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold mb-1">{{ $item->nama }}</h5>
                            <p class="card-text text-muted small mb-4">
                                <strong>{{ $item->nim }}</strong> {{ $item->deskripsi }}
                            </p>

                            <div class="mt-auto d-flex gap-2">
                                <button
                                    type="button"
                                    class="btn btn-outline-primary btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEdit{{ $item->id }}">
                                    Edit
                                </button>

                                <form action="{{ route('biodata.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="modalEdit{{ $item->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <form class="modal-content" action="{{ route('biodata.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Biodata</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Nama</label>
                                    <input type="text" name="nama" class="form-control" value="{{ old('nama', $item->nama) }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">NIM</label>
                                    <input type="text" name="nim" class="form-control" value="{{ old('nim', $item->nim) }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Deskripsi</label>
                                    <textarea name="deskripsi" rows="3" class="form-control" required>{{ old('deskripsi', $item->deskripsi) }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Foto (Opsional)</label>
                                    <input type="file" name="foto" class="form-control" accept="image/*">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </main>

    <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content" action="{{ route('biodata.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Biodata</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">NIM</label>
                        <input type="text" name="nim" class="form-control" placeholder="Masukkan NIM" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" rows="3" class="form-control" placeholder="Contoh: merupakan master dari uts ini..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto</label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <footer class="py-4 mt-5 border-top text-center">
        <ul class="nav justify-content-center mb-2">
            <li class="nav-item"><a href="{{ route('biodata.index') }}" class="nav-link px-2 text-muted small">Home</a></li>
            <li class="nav-item"><a href="#fitur" class="nav-link px-2 text-muted small">Features</a></li>
            <li class="nav-item"><a href="#" class="nav-link px-2 text-muted small">Pricing</a></li>
            <li class="nav-item"><a href="#" class="nav-link px-2 text-muted small">FAQs</a></li>
            <li class="nav-item"><a href="#" class="nav-link px-2 text-muted small">About</a></li>
        </ul>
        <p class="text-muted small mb-0">
            &copy; 2025 Dibuat Sejujurjurnya Oleh Team (Masukkan Nama ketua) dan (Masukkan Nama Anggota) Tanpa Mencotek dari Tim Lain
        </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>