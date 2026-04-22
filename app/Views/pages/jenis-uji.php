<?= $this->extend('layouts/template') ?>

<?= $this->section('content') ?>

<div class="page-content">
    <div class="container-fluid">
        <!-- Page Title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Jenis Uji</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="hstack gap-2 mt-2 ms-2">
                        <!-- Button Tambah Data -->
                        <div class="tambah-modal" id="btnAdd">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-jenisUji"><i class="fas fa-plus me-2"></i>Tambah</button>
                        </div>
                        <button class="btn btn-warning" id="btnRefresh"><i class="fas fa-sync-alt me-2"></i>Refresh</button>
                    </div>

                    <div class="card-body">
                        <!-- Table Daftar Spesimen -->
                        <table id="datatable-rowReorder" class="table table-hover table-bordered table-striped dt-responsive nowrap" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Spesimen</th>
                                    <th>Harga Umum</th>
                                    <th>Harga Mahasiswa</th>
                                    <th>Satuan</th>
                                    <th>Status</th>
                                    <th>Tindakan</th>
                                </tr>
                            </thead>
                            <tbody id="spesimenTable">
                                <!-- Data akan dimuat menggunakan AJAX -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div> <!-- End Col -->
        </div> <!-- End Row -->

    </div> <!-- Container -->
</div>
<!-- End Page Content -->

<!-- Modal Tambah Jenis Uji -->
<div class="modal fade" id="modal-jenisUji" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Jenis Uji</h5>
            </div>
            <div class="card">
                <div class="card-body">
                    <form id="spesimenForm" method="post">
                        <div class="d-grid gap-3">
                            <div class="form-floating">
                                <input type="text" name="nama_spesimen" class="form-control" id="nama-spesimen" required />
                                <label for="nama-spesimen">Nama Spesimen</label>
                            </div>
                            <div class="form-floating">
                                <input type="number" name="harga_spesimen_umum" class="form-control" id="harga-umum" required />
                                <label for="harga-umum">Harga Umum</label>
                            </div>
                            <div class="form-floating">
                                <input type="number" name="harga_spesimen_mahasiswa" class="form-control" id="harga-mahasiswa" required />
                                <label for="harga-mahasiswa">Harga Mahasiswa</label>
                            </div>
                            <div class="form-floating">
                                <input type="text" name="satuan" class="form-control" id="satuan" required />
                                <label for="satuan">Satuan</label>
                            </div>
                            <div class="form-floating">
                                <select name="status_spesimen" class="form-select" id="status-spesimen" required>
                                    <option value="" disabled selected>Pilih Status</option>
                                    <option value="Aktif">Aktif</option>
                                    <option value="Tidak Aktif">Tidak Aktif</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary" id="saveBtn">Simpan</button>
                            <button class="btn btn-outline-danger" data-bs-dismiss="modal">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Jenis Uji -->
<div class="modal fade" id="modal-jenisUjiEdit" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Jenis Uji</h5>
            </div>
            <div class="card">
                <div class="card-body">
                    <form id="spesimenFormEdit" method="post">
                        <div class="d-grid gap-3">
                            <div class="form-floating">
                                <input type="text" name="nama_spesimen" class="form-control" id="nama-spesimen-edit" required />
                                <label for="nama-spesimen-edit">Nama Spesimen</label>
                            </div>
                            <div class="form-floating">
                                <input type="number" name="harga_spesimen_umum" class="form-control" id="harga-umum-edit" required />
                                <label for="harga-umum-edit">Harga Umum</label>
                            </div>
                            <div class="form-floating">
                                <input type="number" name="harga_spesimen_mahasiswa" class="form-control" id="harga-mahasiswa-edit" required />
                                <label for="harga-mahasiswa-edit">Harga Mahasiswa</label>
                            </div>
                            <div class="form-floating">
                                <input type="text" name="satuan" class="form-control" id="satuan-edit" required />
                                <label for="satuan-edit">Satuan</label>
                            </div>
                            <div class="form-floating">
                                <select name="status_spesimen" class="form-select" id="status-spesimen-edit" required>
                                    <option value="" disabled selected>Pilih Status</option>
                                    <option value="Aktif">Aktif</option>
                                    <option value="Tidak Aktif">Tidak Aktif</option>
                                </select>
                            </div>
                            <!-- Hidden input untuk ID spesimen -->
                            <input type="hidden" id="id_spesimen-edit" name="id_spesimen">
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary" id="saveEditBtn">Simpan</button>
                            <button class="btn btn-outline-danger" data-bs-dismiss="modal">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Include DataTables JS -->
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>


<script>
    $(document).ready(function() {
        // Load data spesimen
        function loadData() {
            $.ajax({
                url: '/spesimen/data', // URL untuk mengambil data dari server
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    let rows = '';
                    response.forEach(function(item, index) {
                        rows += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${item.nama_spesimen}</td>
                            <td>${item.harga_spesimen_umum}</td>
                            <td>${item.harga_spesimen_mahasiswa}</td>
                            <td>${item.satuan}</td>
                            <td>${item.status_spesimen}</td>
                            <td>
                                <button class="btn btn-success btn-sm edit-btn" data-bs-toggle="modal" data-bs-target="#modal-jenisUjiEdit" data-id="${item.id_spesimen}" data-nama="${item.nama_spesimen}" data-harga-umum="${item.harga_spesimen_umum}" data-harga-mahasiswa="${item.harga_spesimen_mahasiswa}" data-satuan="${item.satuan}" data-status="${item.status_spesimen}"><i class=" fas fa-edit"></i></button>
                                <button class="btn btn-danger btn-sm delete-btn" data-id="${item.id_spesimen}"><i class=" fas fa-trash"></i></button>
                            </td>
                        </tr>
                    `;
                    });

                    $('#spesimenTable').html(rows); // Update table content

                    // Initialize DataTable if not already initialized
                    if (!$.fn.dataTable.isDataTable('#datatable-rowReorder')) {
                        $('#datatable-rowReorder').DataTable({
                            responsive: true,
                            rowReorder: true
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error loading data:', error);
                }
            });
        }

        // Load data initially
        loadData();

        // Event listener untuk tombol refresh
        $('#btnRefresh').on('click', function() {
            // Tambahkan animasi spinner ke tombol
            $(this).html('<i class="fas fa-spinner fa-spin me-2"></i> Refreshing...').prop('disabled', true);

            // Panggil fungsi loadData untuk memuat ulang data
            loadData();

            // Setelah data selesai dimuat, kembalikan tombol ke semula
            setTimeout(() => {
                $(this).html('<i class="fas fa-sync-alt me-2"></i> Refresh').prop('disabled', false);
            }, 1000); // Delay 1 detik untuk efek loading
        });


        // Edit Button - populate data for editing
        $(document).on('click', '.edit-btn', function() {
            const id = $(this).data('id');
            const nama_spesimen = $(this).data('nama');
            const harga_umum = $(this).data('harga-umum');
            const harga_mahasiswa = $(this).data('harga-mahasiswa');
            const satuan = $(this).data('satuan');
            const status = $(this).data('status');

            $('#id_spesimen-edit').val(id);
            $('#nama-spesimen-edit').val(nama_spesimen);
            $('#harga-umum-edit').val(harga_umum);
            $('#harga-mahasiswa-edit').val(harga_mahasiswa);
            $('#satuan-edit').val(satuan);
            $('#status-spesimen-edit').val(status);
        });

        // Handle form submit (Add and Edit)
        $('#spesimenForm, #spesimenFormEdit').on('submit', function(e) {
            e.preventDefault(); // Mencegah form disubmit secara default
            console.log('Form Submit Triggered'); // Debug log

            const formData = $(this).serialize();
            let url = '/spesimen/store'; // Default URL for adding
            let method = 'POST'; // Default method for adding

            // Check if this is an edit operation
            if ($('#id_spesimen-edit').val()) {
                url = '/spesimen/update/' + $('#id_spesimen-edit').val();
                method = 'POST';
            }

            console.log('Sending data to: ' + url); // Debug log

            // SweetAlert2 Konfirmasi Sebelum Submit
            Swal.fire({
                title: 'Do you want to save the changes?',
                icon: 'question',
                showDenyButton: true,
                showCancelButton: true,
                confirmButtonText: 'Save',
                denyButtonText: `Don't save`,
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#3085d6',
                denyButtonColor: '#aaa',
                cancelButtonColor: '#d33'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Jika "Save" diklik, lakukan AJAX request
                    $.ajax({
                        url: url,
                        method: method,
                        data: formData,
                        success: function(response) {
                            console.log('Response:', response); // Menampilkan respons server di konsol
                            if (response.status === 'success') {
                                $('#modal-jenisUji').modal('hide');
                                $('#modal-jenisUjiEdit').modal('hide');
                                Swal.fire('Saved!', 'Your changes have been saved.', 'success');
                                loadData(); // Reload table data
                            } else {
                                console.log('Error response from server');
                                Swal.fire('Error!', 'Failed to save changes.', 'error');
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Error saving data:', error);
                            Swal.fire('Error!', 'An error occurred while saving.', 'error');
                        }
                    });
                } else if (result.isDenied) {
                    Swal.fire('Changes not saved', '', 'info');
                } else {
                    console.log('Form submission cancelled.');
                }
            });
        });


        // Delete button
        $(document).on('click', '.delete-btn', function() {
            const id = $(this).data('id'); // Ambil ID dari atribut data-id

            // Tampilkan SweetAlert2 sebagai konfirmasi
            Swal.fire({
                icon: 'warning',
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Jika dikonfirmasi, lakukan AJAX request untuk menghapus data
                    $.ajax({
                        url: '/spesimen/delete/' + id,
                        method: 'POST',
                        success: function(response) {
                            // Reload data setelah penghapusan berhasil
                            Swal.fire(
                                'Deleted!',
                                'Your file has been deleted.',
                                'success'
                            );
                            loadData(); // Reload data
                        },
                        error: function(xhr, status, error) {
                            // Tampilkan pesan error jika terjadi masalah
                            Swal.fire(
                                'Error!',
                                'An error occurred while deleting the item.',
                                'error'
                            );
                            console.error('Error deleting data:', error);
                        }
                    });
                }
            });
        });


        // Reset form when modal is hidden
        $('#modal-jenisUji, #modal-jenisUjiEdit').on('hidden.bs.modal', function() {
            $(this).find('form')[0].reset(); // Reset form
        });
    });
</script>
<?= $this->endSection() ?>