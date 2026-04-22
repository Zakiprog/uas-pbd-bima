<?= $this->extend('layouts/template') ?>

<?= $this->section('content') ?>

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Nota Pengujian</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="hstack gap-2 mt-2 ms-2">
                        <a href="/transaksi-umum"><button class="btn btn-primary"><i class="mdi mdi-cash me-2"></i>Transaksi Umum</button></a>
                        <a href="/transaksi-mahasiswa"><button class="btn btn-warning"><i class="mdi mdi-cash-lock-open me-2"></i>Transaksi Mahasiswa</button></a>
                        <button class="btn btn-info" id="btnRefreshTransaksi"><i class="fas fa-sync-alt me-2"></i>Refresh</button>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover table-bordered table-striped dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <th>No</th>
                                <th>Nomor Nota</th>
                                <th>Penerima</th>
                                <th>Tanggal Nota</th>
                                <th>Status Pengguna</th>
                                <th>Tindakan</th>
                            </thead>
                            <tbody id="transaksiTableBody">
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

<div class="modal fade" id="modalEditTransaksi">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="container-fluid">
                <div class="modal-header">
                    <h5 class="modal-title">Data Customer</h5>
                </div>
                <div class="card">
                    <div class="card-body">
                        <form class="row g-3" id="editNotaForm" method="post">
                            <div class="col-md-6">
                                <label for="nota" class="form-label">No Nota</label>
                                <input type="text" placeholder="Nomor Nota Otomatis" class="form-control" id="nota" name="nota" disabled />
                            </div>
                            <div class="col-md-6">
                                <label for="tanggal_nota" class="form-label">Tanggal Nota</label>
                                <input type="date" class="form-control" id="tanggal_nota" name="tanggal_nota" required />
                            </div>
                            <div class="col-md-6">
                                <label for="nama_penerima" class="form-label">Nama Penerima</label>
                                <input type="text" class="form-control" id="nama_penerima" name="nama_penerima" required />
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success me-2" id="updateDataCustomer">update Data Customer</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            </div>
                            <input type="text" name="status_user" value="Umum" hidden>
                        </form>
                    </div>
                </div>

                <div class="modal-header">
                    <h5 class="modal-title">Data Transaksi</h5>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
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
                                    <tbody id="transaksiTableEdit">
                                        <!-- Data transaksi akan dimuat di sini -->
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-body">
                                <form class="row g-3" id="formTambahSpesimen" method="post">
                                    <input type="hidden" name="nota" id="notaTambahSpesimen" />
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
    </div>
</div>

<!-- Include jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Include DataTables JS -->
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>


<script>
    // Fungsi untuk memuat data transaksi ke dalam tabel
    function loadTransaksiData() {
        $.ajax({
            url: '<?= base_url('nota/getTransaksiData'); ?>',
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                console.log(data); // Debug untuk memastikan data yang diterima
                let tableBody = $('#transaksiTableBody'); // Menggunakan ID baru untuk tbody
                tableBody.empty(); // Kosongkan tabel terlebih dahulu

                if (data.length > 0) {
                    data.forEach(function(item, index) {
                        // Menambahkan row baru untuk setiap transaksi
                        tableBody.append(`
                        <tr>
                            <td>${index + 1}</td>
                            <td>${item.nota}</td>
                            <td>${item.nama_penerima}</td>
                            <td>${item.tanggal_nota}</td>
                            <td>${item.status_user}</td>
                            <td>
                                <button class="btn btn-primary btn-edit btn-sm"
                                    data-id="${item.id_nota}"
                                    data-nota="${item.nota}"
                                    data-status_user="${item.status_user}"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEditTransaksi"><i class=" fas fa-edit"></i></button>
                                <a href="<?= site_url('cetak-nota'); ?>${item.id_nota}" class="btn btn-info btn-sm"><i class="fas fa-print"></i></a>
                                <button class="btn btn-danger btn-sm" onclick="hapusTransaksi(${item.id_nota})"><i class=" fas fa-trash"></i></button>
                            </td>
                        </tr>
                    `);
                    });
                } else {
                    tableBody.append('<tr><td colspan="6" class="text-center">Data tidak tersedia.</td></tr>');
                }
            },
            error: function() {
                alert('Gagal memuat data transaksi');
            }
        });
    }

    // Event listener untuk tombol Refresh
    $('#btnRefreshTransaksi').on('click', function() {
        // Tambahkan animasi spinner ke tombol
        $(this).html('<i class="fas fa-spinner fa-spin me-2"></i>Refreshing...').prop('disabled', true);

        // Panggil fungsi loadTransaksiData
        loadTransaksiData();

        // Kembalikan tampilan tombol setelah data selesai dimuat
        setTimeout(() => {
            $(this).html('<i class="fas fa-sync-alt me-2"></i>Refresh').prop('disabled', false);
        }, 1000); // Delay 1 detik untuk efek loading
    });

    // Fungsi hapus data nota pengujian dengan SweetAlert2
    function hapusTransaksi(id_nota) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Mengirim permintaan AJAX untuk menghapus data
                $.ajax({
                    url: '<?= base_url('hapusNota'); ?>/' + id_nota, // URL backend
                    type: 'POST', // Metode pengiriman
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire(
                                'Terhapus!',
                                'Transaksi berhasil dihapus.',
                                'success'
                            );
                            loadTransaksiData(); // Muat ulang data setelah penghapusan
                        } else {
                            Swal.fire(
                                'Gagal!',
                                'Gagal menghapus transaksi.',
                                'error'
                            );
                        }
                    },
                    error: function() {
                        Swal.fire(
                            'Error!',
                            'Terjadi kesalahan saat menghapus transaksi.',
                            'error'
                        );
                    }
                });
            }
        });
    }

    // Fungsi untuk memuat data transaksi
    $(document).ready(function() {
        loadTransaksiData(); // Memuat data transaksi pada awal halaman

        // Inisialisasi DataTables setelah data dimuat
        $('#transaksiTable').DataTable();
    });



    // fungsi tombol edit
    $(document).on('click', '.btn-edit', function() {
        // Ambil data dari atribut tombol yang diklik
        var id_nota = $(this).data('id'); // Ambil ID nota
        var nota = $(this).data('nota'); // Ambil nomor nota
        // Ambil data dari tombol edit
        var ror = $(this).data('status_user'); // Ambil status_user dari tombol edit

        // Setel nilai hidden input dengan status_user yang benar
        $('#acumalaka').val(ror); // Set nilai status_user di elemen hidden

        // Debug tombol yang diklik dan data yang diambil
        console.log('Tombol yang diklik:', this); // Debug elemen tombol
        console.log('ID Nota:', id_nota); // Debug ID Nota
        console.log('ror:', ror); // Debug status_user yang diambil


        // Periksa apakah nomor nota ada
        if (!nota) {
            console.error('Nomor nota tidak ditemukan di tombol edit.');
            return;
        }

        // Periksa keberadaan elemen hidden input #notaTambahSpesimen
        var hiddenNota = $('#notaTambahSpesimen');
        if (hiddenNota.length === 0) {
            console.error('Elemen hidden #notaTambahSpesimen tidak ditemukan.');
            return; // Berhenti jika elemen tidak ditemukan
        }

        // Set nilai hidden input dengan nomor nota
        console.log('Elemen hidden ditemukan, menyetel nota:', nota);
        hiddenNota.val(nota); // Assign nomor nota ke elemen hidden
        $('#nota').data('id', id_nota); // Tambahkan data-id ke elemen #nota

        // Panggil fungsi untuk memuat data nota (detail nota)
        loadNotaData(id_nota);

        // Panggil fungsi untuk memuat data transaksi spesimen (daftar spesimen terkait nota)
        console.log('Memuat data transaksi untuk Nota:', nota);
        loadTransaksiSpesimen(nota);
    });



    // Fungsi untuk memuat data customer di edit nota
    function loadNotaData(id_nota) {
        $.ajax({
            url: '/nota/getNotaData/' + id_nota, // URL untuk mengambil data
            method: 'GET', // HTTP method
            dataType: 'json', // Format data yang diterima
            success: function(response) {
                if (response.status === 'success') {
                    // Mengisi form dengan data yang didapat
                    $('#nota').val(response.data.nota);
                    $('#tanggal_nota').val(response.data.tanggal_nota);
                    $('#nama_penerima').val(response.data.nama_penerima);
                } else {
                    alert('Data tidak ditemukan.');
                }
            },
            error: function() {
                alert('Terjadi kesalahan dalam memuat data.');
            }
        });
    }


    // Update Data Customer di Nota
    $('#updateDataCustomer').on('click', function(e) {
        e.preventDefault();

        let id_nota = $('#nota').data('id'); // Ambil id_nota dari data-id
        let nota = $('#nota').val();
        let tanggal_nota = $('#tanggal_nota').val();
        let nama_penerima = $('#nama_penerima').val();

        console.log("ID Nota (saat update):", id_nota); // Debug

        if (!id_nota) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'ID Nota tidak ditemukan!',
                confirmButtonText: 'OK'
            });
            return;
        }

        let dataToUpdate = {
            id_nota: id_nota
        };
        if (nota) dataToUpdate.nota = nota;
        if (tanggal_nota) dataToUpdate.tanggal_nota = tanggal_nota;
        if (nama_penerima) dataToUpdate.nama_penerima = nama_penerima;

        // Tampilkan SweetAlert2 konfirmasi sebelum update
        Swal.fire({
            title: 'Do you want to save the changes?',
            showDenyButton: true,
            showCancelButton: true,
            confirmButtonText: 'Save',
            denyButtonText: "Don't Save",
            cancelButtonText: 'Cancel',
            icon: 'question'
        }).then((result) => {
            if (result.isConfirmed) {
                // Validasi: Cek jika form tidak diisi
                if (!nota || !tanggal_nota || !nama_penerima) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Pastikan semua kolom diisi dengan benar sebelum menyimpan.',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                // Jika validasi berhasil, kirim AJAX untuk update data
                $.ajax({
                    url: 'nota/updateNotaData',
                    method: 'POST',
                    data: dataToUpdate,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message,
                                confirmButtonText: 'OK'
                            }).then(() => {
                                location.reload(); // Reload halaman setelah sukses
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: response.message,
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Terjadi kesalahan: ' + xhr.responseText,
                            confirmButtonText: 'OK'
                        });
                    }
                });
            } else if (result.isDenied) {
                // Jika Don't Save ditekan, kirim dummy request agar data tidak berubah
                $.ajax({
                    url: 'nota/updateNotaData',
                    method: 'POST',
                    data: {
                        id_nota: id_nota,
                        skipUpdate: true
                    }, // Flag untuk skip update
                    dataType: 'json',
                    success: function() {
                        Swal.fire({
                            icon: 'info',
                            title: 'No Changes Made',
                            text: 'Form submitted but no changes were saved.',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            location.reload(); // Reload halaman
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Terjadi kesalahan: ' + xhr.responseText,
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    });




    // load data transaksi di edit
    function loadTransaksiSpesimen(nota) {
        $.ajax({
            url: '/transaksi/getSpesimenByNota/' + nota, // Endpoint sesuai controller
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                let tableBody = $('#transaksiTableEdit');
                tableBody.empty();

                if (response.status === 'success' && response.data.length > 0) {
                    response.data.forEach(function(item, index) {
                        tableBody.append(`
                        <tr>
                            <td>${index + 1}</td>
                            <td>${item.nama_spesimen ? item.nama_spesimen : 'N/A'}</td>
                            <td>${item.jumlah_spesimen ? item.jumlah_spesimen : 0}</td>
                            <td>${item.harga ? item.harga : 0}</td>
                            <td>${item.total_biaya ? item.total_biaya : 0}</td>
                            <td>${item.status_user ? item.status_user : 'N/A'}
                            <input id="acumalaka" value="${item.status_user ? item.status_user : 'N/A'}" hidden></td>
                            <td>
                                <button class="btn btn-danger btn-sm btn-delete" onclick="hapusSpesimen(${item.id_transaksi_spesimen})"><i class=" fas fa-trash"></i></button>
                            </td>
                        </tr>
                    `);
                    });
                } else {
                    tableBody.append('<tr><td colspan="7" class="text-center">Data tidak tersedia.</td></tr>');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                alert('Gagal memuat data transaksi spesimen.');
            }
        });


        // load data speimen beserta harga nya di option
        $.ajax({
            url: '<?= site_url('getSpesimenHarga'); ?>', // Ganti dengan route yang sesuai
            method: 'GET',
            success: function(response) {
                // Pastikan response berisi data yang benar (array spesimen)
                if (Array.isArray(response) && response.length > 0) {
                    let options = '<option value="">Pilih Jenis Spesimen</option>';

                    // Ambil status user (ror) dari elemen hidden
                    var ror = $('#acumalaka').val();
                    console.log('Status User:', ror);

                    // Loop data spesimen dan buat elemen option untuk select
                    response.forEach(function(item) {
                        // Tentukan harga sesuai dengan status_user
                        let hargaSpesimen;
                        if (ror === 'Mahasiswa') {
                            hargaSpesimen = item.harga_spesimen_mahasiswa;
                        } else {
                            hargaSpesimen = item.harga_spesimen_umum;
                        }

                        // Format harga dengan Intl.NumberFormat untuk format mata uang
                        let formattedHarga = new Intl.NumberFormat().format(hargaSpesimen);

                        // Buat option untuk setiap item spesimen
                        options += `<option value="${item.id_spesimen}" 
                                data-harga="${item.harga_spesimen_umum}" 
                                data-harga-mahasiswa="${item.harga_spesimen_mahasiswa}" 
                                data-nama="${item.nama_spesimen}">
                                ${item.nama_spesimen} - Rp ${formattedHarga}
                              </option>`;
                    });

                    // Masukkan options ke dalam select dengan id "spesimen"
                    $('#spesimen').html(options);
                } else {
                    console.log('Data spesimen tidak ditemukan.');
                }
            },
            error: function() {
                console.log('Gagal mengambil data spesimen.');
            }
        });
    }






    // tambah data transaksi di edit
    $('#formTambahSpesimen').submit(function(e) {
        e.preventDefault();

        var formData = $(this).serialize(); // Ambil data dari form

        $.ajax({
            url: '<?= site_url('transaksi/tambahSpesimen'); ?>',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    setTimeout(function() {
                        loadTransaksiSpesimen($('#notaTambahSpesimen').val());
                    }, 500); // Tunggu 0.5 detik sebelum memuat ulang
                } else {
                    alert(response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', xhr.responseText);
            }
        });
    });

    // Fungsi untuk menghapus data spesimen dengan SweetAlert2
    function hapusSpesimen(idTransaksi) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Jika dikonfirmasi, kirim permintaan AJAX
                $.ajax({
                    url: '<?= site_url('transaksi/deleteSpesimen'); ?>/' + idTransaksi, // Menggunakan idTransaksi
                    type: 'POST',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire(
                                'Terhapus!',
                                'Data berhasil dihapus.',
                                'success'
                            );
                            const nota = $('#notaTambahSpesimen').val(); // Ambil nilai nota yang valid
                            loadTransaksiSpesimen(nota); // Muat ulang data spesimen
                        } else {
                            Swal.fire(
                                'Gagal!',
                                'Gagal menghapus data: ' + response.message,
                                'error'
                            );
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', xhr.responseText);
                        Swal.fire(
                            'Error!',
                            'Terjadi kesalahan dalam menghapus data.',
                            'error'
                        );
                    }
                });
            }
        });
    }
</script>

<?= $this->endSection() ?>