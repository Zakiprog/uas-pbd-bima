<?= $this->extend('layouts/template') ?>

<?= $this->section('content') ?>
<div class="page-content">
    <div class="container-fluid">
        <div class="card">
            <div class="modal-header ms-3 mt-3">
                <h5 class="modal-title">Data Customer</h5>
            </div>
            <div class="card-body">
                <form class="row g-3" id="notaForm" method="post">
                    <div class="col-md-6">
                        <label for="no_nota" class="form-label">No Nota</label>
                        <input type="text" placeholder="Nomor Nota Otomatis" class="form-control" id="no_nota" name="no_nota" disabled />
                    </div>
                    <div class="col-md-6">
                        <label for="inputDate4" class="form-label">Tanggal Nota</label>
                        <input type="date" class="form-control" id="tanggal_nota" name="tanggal_nota" required />
                    </div>
                    <div class="col-md-6">
                        <label for="inputNama" class="form-label">Nama Penerima</label>
                        <input type="text" placeholder="Masukkan Nama Penerima" class="form-control" id="nama_penerima" name="nama_penerima" required />
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success me-2">Simpan Dan Cetak</button>
                        <a href="nota_pengujian"><button type="button" class="btn btn-secondary">Batal</button></a>
                    </div>
                    <input type="text" name="status_user" value="Umum" hidden>
                </form>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="modal-header ms-3 mt-3">
                        <h5 class="modal-title">Data Transaksi</h5>
                    </div>
                    <div class="card-body">
                        <table id="datatable-rowReorder" class="table table-hover table-bordered table-striped dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Spesimen</th>
                                    <th>Jumlah</th>
                                    <th>Harga</th>
                                    <th>Total Harga</th>
                                    <th>Status Pengguna</th>
                                    <th>Tindakan</th>
                                </tr>
                            </thead>
                            <tbody id="transaksiTableBody">
                                <!-- Data transaksi akan dimuat di sini -->
                            </tbody>
                        </table>
                    </div>

                    <div class="card-body">
                        <form class="row g-3" id="formTambahSpesimen" method="post">
                            <div class="col-sm-8">
                                <select class="form-select select2" name="id_spesimen" id="spesimen" required>
                                    <option value="">Pilih Jenis Spesimen</option>
                                    <!-- Option akan diisi dinamis oleh AJAX -->
                                </select>

                            </div>

                            <div class="col-md-4">
                                <input type="number" name="jumlah" placeholder="Jumlah Spesimen" class="form-control" min="1" id="inputJumlah4" required>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-primary" id="tambahSpesimenBtn">Tambah Spesimen</button>
                            </div>
                        </form>
                    </div>

                </div>
            </div> <!-- end col -->
        </div>
    </div>
</div>
<!-- Include jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Include DataTables JS -->
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>

<script>
    $(document).ready(function() {
        // Load data transaksi via AJAX 
        function loadData() {
            $.ajax({
                url: '<?= site_url('transaction/getDataTransaksi'); ?>',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    $('#transaksiTableBody').empty();
                    if (response.success) {
                        if (response.data.length > 0) {
                            $.each(response.data, function(index, transaksi) {
                                var newRow = '<tr>';
                                newRow += '<td>' + (index + 1) + '</td>';
                                newRow += '<td>' + transaksi.nama_spesimen + '</td>';
                                newRow += '<td>' + transaksi.jumlah_spesimen + '</td>';
                                newRow += '<td>Rp ' + transaksi.harga + '</td>';
                                newRow += '<td>Rp ' + transaksi.total_biaya + '</td>';
                                newRow += '<td>' + transaksi.status_user + '</td>';
                                newRow += '<td><a href="#" class="delete" data-id="' + transaksi.id_transaksi_spesimen + '"><i class="fas fa-trash text-danger"></i></a></td>';
                                newRow += '</tr>';
                                $('#transaksiTableBody').append(newRow);
                            });
                        } else {

                        }
                    } else {
                        alert('Gagal memuat data transaksi');
                    }
                },
                error: function() {
                    alert('Terjadi kesalahan saat memuat data');
                }
            });
        }

        // Submit Simpan dan Cetak
        $("#notaForm").on("submit", function(event) {
            event.preventDefault();

            var formData = new FormData(this);

            // Tampilkan SweetAlert2 Loading
            Swal.fire({
                title: 'Processing...',
                text: 'Please wait while saving your data.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: "nota/save",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        // Jika berhasil, tampilkan SweetAlert2 Success
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: 'Nota berhasil disimpan dan dicetak.',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            // Redirect ke halaman nota_pengujian setelah klik OK
                            window.location.href = 'nota_pengujian';
                        });
                    } else {
                        // Jika gagal, tampilkan SweetAlert2 Error
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Terjadi kesalahan. Silakan coba lagi.',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    // Tampilkan SweetAlert2 Error jika terjadi kesalahan AJAX
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Terjadi kesalahan: ' + error,
                        confirmButtonText: 'OK'
                    });
                }
            });
        });



        // Load data Option Spesimen
        $.ajax({
            url: '<?= site_url('transaction/getSpesimenData'); ?>',
            method: 'GET',
            success: function(response) {
                if (Array.isArray(response) && response.length > 0) {
                    let options = '<option value="">Pilih Jenis Spesimen</option>';
                    response.forEach(function(item) {
                        options += `<option value="${item.id_spesimen}" 
                                    data-harga="${item.harga_spesimen_umum}" 
                                    data-harga-mahasiswa="${item.harga_spesimen_mahasiswa}" 
                                    data-nama="${item.nama_spesimen}">
                                    ${item.nama_spesimen} - Rp ${new Intl.NumberFormat().format(item.harga_spesimen_umum)}
                                  </option>`;
                    });
                    $('#spesimen').html(options);
                } else {
                    console.log('Data spesimen tidak ditemukan.');
                }
            },
            error: function() {
                console.log('Gagal mengambil data spesimen.');
            }
        });

        loadData();


        // Mengirim data form tambah spesimen via AJAX
        $('#formTambahSpesimen').submit(function(e) {
            e.preventDefault();

            var formData = $(this).serialize();

            $.ajax({
                url: '<?= site_url('transaction/tambahSpesimen'); ?>',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        var hargaFormatted = new Intl.NumberFormat('id-ID', {
                            style: 'currency',
                            currency: 'IDR'
                        }).format(response.data.harga);
                        var totalBiayaFormatted = new Intl.NumberFormat('id-ID', {
                            style: 'currency',
                            currency: 'IDR'
                        }).format(response.data.total_biaya);

                        // Menambahkan data transaksi baru ke tabel
                        var newRow = '<tr>';
                        newRow += '<td>' + response.data.id_transaksi_spesimen + '</td>';
                        newRow += '<td>' + response.data.nama_spesimen + '</td>';
                        newRow += '<td>' + response.data.jumlah_spesimen + '</td>';
                        newRow += '<td>' + hargaFormatted + '</td>';
                        newRow += '<td>' + totalBiayaFormatted + '</td>';
                        newRow += '<td>' + response.data.status_user + '</td>';
                        newRow += '<td><a href="#" class="delete" data-id="' + response.data.id_transaksi_spesimen + '"><i class="fas fa-trash text-danger"></i></a></td>';
                        newRow += '</tr>';

                        $('#transaksiTableBody').append(newRow);
                        $('#formTambahSpesimen')[0].reset();
                    } else {
                        alert('Terjadi kesalahan saat menambahkan spesimen');
                    }
                },
                error: function() {
                    alert('Error: Gagal mengirim data');
                }
            });

        });

        // Menghapus data spesimen dengan AJAX
        $(document).on('click', '.delete', function(e) {
            e.preventDefault();

            var idTransaksi = $(this).data('id');

            if (confirm('Apakah Anda yakin ingin menghapus spesimen ini?')) {
                $.ajax({
                    url: '<?= site_url('transaction/hapusSpesimen'); ?>/' + idTransaksi,
                    type: 'POST',
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            $('a[data-id="' + idTransaksi + '"]').closest('tr').remove();
                        } else {
                            alert('Terjadi kesalahan saat menghapus spesimen');
                        }
                    },
                    error: function() {
                        alert('Error: Gagal menghapus data');
                    }
                });
            }
        });
    });
</script>


<?= $this->endSection() ?>