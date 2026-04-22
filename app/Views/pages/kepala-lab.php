<?= $this->extend('layouts/template') ?>

<?= $this->section('content') ?>

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Kepala Lab</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="hstack gap-2 mt-2 ms-2">
                        <button class="btn btn-warning" id="refreshData"><i class="fas fa-sync-alt me-2"></i>Refresh</button>
                    </div>
                    <div class="card-body">
                        <table id="datatable-rowReorder" class="table table-hover table-bordered table-striped dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Kepala Lab</th>
                                    <th>Nomor Induk Pegawai</th>
                                    <th>Status</th>
                                    <th>Tindakan</th>
                                </tr>
                            </thead>
                            <tbody id="kalabData">
                                <!-- Data will be dynamically loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div> <!-- end col -->
        </div>
        <!-- end row -->

    </div> <!-- container-fluid -->
</div>
<!-- End Page-content -->

<!-- Modal Edit Kepala Lab -->
<div class="modal fade" id="modalKepalaLab" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Kepala Lab</h5>
            </div>
            <div class="card">
                <div class="card-body">
                    <form id="kalabForm" method="post">
                        <div class="d-grid gap-3">
                            <input type="hidden" id="kalabId" name="kalabId">
                            <div class="form-floating">
                                <input type="text" name="nama_kalab" class="form-control" id="nama-kalab" required />
                                <label for="nama-kalab">Nama Kepala Lab</label>
                            </div>
                            <div class="form-floating">
                                <input type="number" name="nis" class="form-control" id="nis" required />
                                <label for="nis">NIS</label>
                            </div>
                            <div class="form-floating">
                                <select name="status" class="form-select" required>
                                    <option value="" disabled>Pilih Status</option>
                                    <option value="Aktif">Aktif</option>
                                    <option value="Tidak Aktif">Tidak Aktif</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Simpan</button>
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
    // load data kalab
    function loadData() {
        $.ajax({
            url: '/kalab/getData',
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                let rows = '';
                data.forEach(function(item, index) {
                    rows += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${item.nama_kalab}</td>
                            <td>${item.nis}</td>
                            <td>${item.status}</td>
                            <td>
                                <button class="btn btn-primary editBtn" data-id="${item.id_kalab}" data-bs-toggle="modal" data-bs-target="#modalKepalaLab"><i class="fas fa-wrench"></i></button>
                                <button class="btn btn-danger deleteBtn" data-id="${item.id_kalab}"><i class="fas fa-trash-alt"></i></button>
                            </td>
                        </tr>
                    `;
                });
                $('#kalabData').html(rows);
            }
        });
    }

    // Load data initially
    loadData();

    // Event untuk tombol refresh
    $('#refreshData').on('click', function() {
        // Tambahkan animasi spinner ke tombol Refresh
        $(this).html('<i class="fas fa-spinner fa-spin me-2"></i> Refreshing...').prop('disabled', true);

        // Panggil fungsi loadData untuk memuat ulang data
        loadData();

        // Setelah data selesai dimuat, kembalikan tombol ke semula
        setTimeout(() => {
            $(this).html('<i class="fas fa-sync-alt me-2"></i> Refresh').prop('disabled', false);
        }, 1000); // Delay 1 detik untuk efek loading
    });


    // Edit kalab
    $(document).on('click', '.editBtn', function() {
        let kalabId = $(this).data('id');
        $.ajax({
            url: '/kalab/edit/' + kalabId,
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                $('#kalabId').val(data.id_kalab);
                $('#nama-kalab').val(data.nama_kalab);
                $('#nis').val(data.nis);
                $('select[name="status"]').val(data.status);
            }
        });
    });

    // Submit kalab edit
    $('#kalabForm').submit(function(e) {
        e.preventDefault(); // Mencegah form submit langsung

        let kalabId = $('#kalabId').val();
        const formData = $(this).serialize();

        // SweetAlert2 untuk konfirmasi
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
                // Jika pengguna memilih "Save"
                $.ajax({
                    url: '/kalab/update/' + kalabId,
                    method: 'POST',
                    data: formData,
                    success: function(response) {
                        Swal.fire('Saved!', 'Your changes have been saved.', 'success');
                        loadData(); // Reload data
                        $('#modalKepalaLab').modal('hide'); // Tutup modal
                    },
                    error: function(xhr, status, error) {
                        console.error('Error updating data:', error);
                        Swal.fire('Error!', 'An error occurred while saving.', 'error');
                    }
                });
            } else if (result.isDenied) {
                // Jika pengguna memilih "Don't save"
                Swal.fire('Changes not saved', '', 'info');
            } else {
                // Jika pengguna memilih "Cancel"
                console.log('Update cancelled by the user.');
            }
        });
    });


    // Delete kalab
    $(document).on('click', '.deleteBtn', function() {
        let kalabId = $(this).data('id');

        // Tampilkan SweetAlert2 sebagai konfirmasi
        Swal.fire({
            icon: 'warning',
            title: 'Apakah Anda yakin?',
            text: "Data ini akan dihapus dan tidak dapat dikembalikan!",
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Jika dikonfirmasi, lakukan AJAX request untuk menghapus data
                $.ajax({
                    url: '/kalab/delete/' + kalabId,
                    method: 'POST',
                    success: function(response) {
                        // Reload data setelah penghapusan berhasil
                        Swal.fire(
                            'Terhapus!',
                            'Data berhasil dihapus.',
                            'success'
                        );
                        loadData(); // Memuat ulang data
                    },
                    error: function(xhr, status, error) {
                        // Tampilkan pesan error jika terjadi masalah
                        Swal.fire(
                            'Error!',
                            'Terjadi kesalahan saat menghapus data.',
                            'error'
                        );
                        console.error('Error deleting data:', error);
                    }
                });
            }
        });
    });
</script>

<?= $this->endSection() ?>