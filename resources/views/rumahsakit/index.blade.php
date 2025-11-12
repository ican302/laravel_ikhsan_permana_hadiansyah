<x-app-layout>
    <div class="container my-5">
        <!-- Tombol Tambah -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-semibold">Daftar Rumah Sakit</h5>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="bi bi-plus-circle me-1"></i> Tambah Rumah Sakit
            </button>
        </div>

        <!-- Tabel -->
        <div class="table-responsive shadow-sm rounded" id="tableContent">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-primary">
                    <tr class="text-center text-nowrap">
                        <th>ID</th>
                        <th>Nama Rumah Sakit</th>
                        <th>Alamat</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody id="rsTable">
                    @foreach ($rumahSakit as $rs)
                        <tr id="row-{{ $rs->id }}">
                            <td class="text-center">{{ $rs->id }}</td>
                            <td>{{ $rs->nama_rumah_sakit }}</td>
                            <td>{{ $rs->alamat }}</td>
                            <td>{{ $rs->email }}</td>
                            <td>{{ $rs->telepon }}</td>
                            <td class="text-center">
                                <button class="btn btn-warning btn-sm edit-btn" data-id="{{ $rs->id }}"
                                    data-nama="{{ $rs->nama_rumah_sakit }}" data-alamat="{{ $rs->alamat }}"
                                    data-email="{{ $rs->email }}" data-telepon="{{ $rs->telepon }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-danger btn-sm delete-btn" data-id="{{ $rs->id }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div id="paginationLinks" class="mt-2">
                {{ $rumahSakit->links('pagination::bootstrap-5') }}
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
                        <h5 class="modal-title">Tambah Rumah Sakit</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="text" name="nama_rumah_sakit" class="form-control mb-2"
                            placeholder="Nama Rumah Sakit" required>
                        <input type="text" name="alamat" class="form-control mb-2" placeholder="Alamat" required>
                        <input type="email" name="email" class="form-control mb-2" placeholder="Email">
                        <input type="text" name="telepon" class="form-control" placeholder="Telepon">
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
                        <h5 class="modal-title">Edit Rumah Sakit</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="text" id="editNama" name="nama_rumah_sakit" class="form-control mb-2" required>
                        <input type="text" id="editAlamat" name="alamat" class="form-control mb-2" required>
                        <input type="email" id="editEmail" name="email" class="form-control mb-2">
                        <input type="text" id="editTelepon" name="telepon" class="form-control">
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-warning text-white">Perbarui</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Tambah
        $('#addForm').submit(function(e) {
            e.preventDefault();
            $.ajax({
                url: "{{ route('rumahsakit.store') }}",
                method: "POST",
                data: $(this).serialize(),
                success: function() {
                    location.reload();
                }
            });
        });

        // Edit - Buka Modal
        $(document).on('click', '.edit-btn', function() {
            $('#editId').val($(this).data('id'));
            $('#editNama').val($(this).data('nama'));
            $('#editAlamat').val($(this).data('alamat'));
            $('#editEmail').val($(this).data('email'));
            $('#editTelepon').val($(this).data('telepon'));
            $('#editModal').modal('show');
        });

        // Edit - Submit
        $('#editForm').submit(function(e) {
            e.preventDefault();
            let id = $('#editId').val();
            $.ajax({
                url: '/rumahsakit/' + id,
                method: 'POST',
                data: $(this).serialize(),
                success: function() {
                    location.reload();
                }
            });
        });

        // Hapus
        $(document).on('click', '.delete-btn', function() {
            if (confirm('Yakin ingin menghapus data ini?')) {
                let id = $(this).data('id');
                $.ajax({
                    url: '/rumahsakit/' + id,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function() {
                        $('#row-' + id).fadeOut();
                    }
                });
            }
        });

        // Pagination AJAX
        $(document).on('click', '#paginationLinks a', function(e) {
            e.preventDefault();
            let url = $(this).attr('href');
            fetchData(url);
        });

        function fetchData(url) {
            $.ajax({
                url: url,
                type: 'GET',
                success: function(data) {
                    let newContent = $(data).find('#tableContent').html();
                    $('#tableContent').html(newContent);
                }
            });
        }
    </script>
</x-app-layout>
