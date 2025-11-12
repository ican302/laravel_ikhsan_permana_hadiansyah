<x-app-layout>
    <div class="container my-5">
        <!-- Filter Rumah Sakit + Tombol Tambah -->
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

            <h5 class="fw-semibold">Daftar Pasien</h5>

            <div class="d-flex align-items-center gap-2">
                <span class="fw-semibold">Filter:</span>
                <select id="filterRumahSakit" class="form-select" style="width: 250px;">
                    <option value="">Semua Rumah Sakit</option>
                    @foreach ($rumahsakit as $rs)
                        <option value="{{ $rs->id }}">{{ $rs->nama_rumah_sakit }}</option>
                    @endforeach
                </select>
            </div>

            <button class="btn btn-primary d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="bi bi-plus-circle me-1"></i> Tambah Pasien
            </button>
        </div>

        <!-- Tabel -->
        <div class="table-responsive shadow-sm rounded" id="pasienContent">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-primary text-center text-nowrap">
                    <tr>
                        <th>ID</th>
                        <th>Nama Pasien</th>
                        <th>Alamat</th>
                        <th>No Telpon</th>
                        <th>Rumah Sakit</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody id="pasienTable" class="text-nowrap">
                    @foreach ($pasiens as $pasien)
                        <tr id="row-{{ $pasien->id }}">
                            <td class="text-center">{{ $pasien->id }}</td>
                            <td>{{ $pasien->nama_pasien }}</td>
                            <td>{{ $pasien->alamat }}</td>
                            <td>{{ $pasien->no_telpon }}</td>
                            <td>{{ $pasien->rumahSakit->nama_rumah_sakit ?? '-' }}</td>
                            <td class="text-center">
                                <button class="btn btn-warning btn-sm edit-btn" data-id="{{ $pasien->id }}"
                                    data-nama="{{ $pasien->nama_pasien }}" data-alamat="{{ $pasien->alamat }}"
                                    data-telpon="{{ $pasien->no_telpon }}" data-rs="{{ $pasien->rumah_sakit_id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-danger btn-sm delete-btn" data-id="{{ $pasien->id }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Pagination -->
            <div id="paginationPasien" class="mt-2">
                {{ $pasiens->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

    <!-- Modal Tambah -->
    <div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="addForm">
                    @csrf
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">Tambah Pasien</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="text" name="nama_pasien" class="form-control mb-2" placeholder="Nama Pasien"
                            required>
                        <input type="text" name="alamat" class="form-control mb-2" placeholder="Alamat" required>
                        <input type="text" name="no_telpon" class="form-control mb-2" placeholder="No Telpon"
                            required>
                        <select name="rumah_sakit_id" class="form-select" required>
                            <option value="">Pilih Rumah Sakit</option>
                            @foreach ($rumahsakit as $rs)
                                <option value="{{ $rs->id }}">{{ $rs->nama_rumah_sakit }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="editForm">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="editId">
                    <div class="modal-header bg-warning text-white">
                        <h5 class="modal-title">Edit Pasien</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="text" id="editNama" name="nama_pasien" class="form-control mb-2" required>
                        <input type="text" id="editAlamat" name="alamat" class="form-control mb-2" required>
                        <input type="text" id="editTelpon" name="no_telpon" class="form-control mb-2" required>
                        <select id="editRS" name="rumah_sakit_id" class="form-select" required>
                            <option value="">Pilih Rumah Sakit</option>
                            @foreach ($rumahsakit as $rs)
                                <option value="{{ $rs->id }}">{{ $rs->nama_rumah_sakit }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-warning text-white">Perbarui</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Tambah
            $('#addForm').off('submit').on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    url: "{{ route('pasien.store') }}",
                    method: "POST",
                    data: $(this).serialize(),
                    success: function() {
                        location.reload();
                    }
                });
            });

            // Edit - Buka Modal
            $(document).on('click', '.edit-btn', function() {
                const id = $(this).data('id');
                $('#editId').val(id);
                $('#editNama').val($(this).data('nama') ?? '');
                $('#editAlamat').val($(this).data('alamat') ?? '');
                $('#editTelpon').val($(this).data('telpon') ?? '');
                $('#editRS').val($(this).data('rs') ?? '');
                var editModal = new bootstrap.Modal(document.getElementById('editModal'));
                editModal.show();
            });

            // Edit - Submit
            $('#editForm').off('submit').on('submit', function(e) {
                e.preventDefault();
                let id = $('#editId').val();
                $.ajax({
                    url: '/pasien/' + id,
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function() {
                        location.reload();
                    }
                });
            });

            // Hapus
            $(document).on('click', '.delete-btn', function() {
                if (!confirm('Yakin ingin menghapus data ini?')) return;
                const id = $(this).data('id');
                $.ajax({
                    url: '/pasien/' + id,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function() {
                        $('#row-' + id).fadeOut(300, function() {
                            $(this).remove();
                        });
                    },
                    error: function(xhr) {
                        alert('Gagal menghapus: ' + (xhr.responseJSON?.message || xhr
                            .statusText));
                    }
                });
            });

            // Filter Dropdown
            $('#filterRumahSakit').off('change').on('change', function() {
                let rumah_sakit_id = $(this).val();
                $.ajax({
                    url: "{{ route('pasien.filter') }}",
                    type: 'GET',
                    data: {
                        rumah_sakit_id: rumah_sakit_id
                    },
                    success: function(data) {
                        $('#pasienTable').empty();

                        if (!data.length) {
                            $('#pasienTable').append(
                                '<tr><td colspan="6" class="text-center text-muted">Tidak ada data</td></tr>'
                            );
                            return;
                        }

                        $.each(data, function(i, pasien) {
                            let rs = pasien.rumahSakit ?? pasien.rumah_sakit ?? null;
                            let namaRS = rs ? (rs.nama_rumah_sakit ?? rs
                                .namaRumahSakit ?? '-') : '-';
                            const esc = (s) => s == null ? '' : String(s)
                                .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(
                                    />/g, '&gt;')
                                .replace(/"/g, '&quot;').replace(/'/g, '&#39;');

                            let row = `
                        <tr id="row-${pasien.id}">
                            <td class="text-center">${pasien.id}</td>
                            <td>${esc(pasien.nama_pasien)}</td>
                            <td>${esc(pasien.alamat)}</td>
                            <td>${esc(pasien.no_telpon)}</td>
                            <td>${esc(namaRS)}</td>
                            <td class="text-center">
                                <button class="btn btn-warning btn-sm edit-btn"
                                    data-id="${pasien.id}"
                                    data-nama="${esc(pasien.nama_pasien)}"
                                    data-alamat="${esc(pasien.alamat)}"
                                    data-telpon="${esc(pasien.no_telpon)}"
                                    data-rs="${pasien.rumah_sakit_id ?? pasien.rumahSakit?.id ?? ''}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-danger btn-sm delete-btn" data-id="${pasien.id}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                            $('#pasienTable').append(row);
                        });
                    },
                    error: function(xhr) {
                        alert('Gagal memuat data filter: ' + (xhr.responseJSON?.message || xhr
                            .statusText));
                    }
                });
            });

            // Pagination AJAX Pasien
            $(document).on('click', '#paginationPasien a', function(e) {
                e.preventDefault();
                let url = $(this).attr('href');
                fetchPasien(url);
            });

            function fetchPasien(url) {
                $.ajax({
                    url: url,
                    type: 'GET',
                    dataType: 'html',
                    success: function(data) {
                        let newContent = $(data).find('#pasienContent').html();
                        $('#pasienContent').html(newContent);
                    },
                    error: function(xhr) {
                        alert('Gagal memuat halaman: ' + xhr.statusText);
                    }
                });
            }
        });
    </script>


</x-app-layout>
