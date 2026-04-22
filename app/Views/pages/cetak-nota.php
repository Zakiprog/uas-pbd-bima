<?= $this->extend('layouts/template') ?>

<?= $this->section('content') ?>
<style>
    @media print {

        /* Sembunyikan tombol dan elemen lain saat mencetak */
        .btn {
            display: none;
        }

        /* Sembunyikan elemen lain yang tidak ingin dicetak */
        .no-print {
            display: none;
        }

        /* Anda bisa menambahkan lebih banyak aturan di sini untuk menyesuaikan tampilan cetak */
    }
</style>
<div class="d-flex justify-content-center align-items-center min-vh-100 bg-light">
    <div class="container py-3 bg-white shadow rounded" style="max-width: 1100px;">
        <!-- Page Title -->
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="fw-bold text-center">Nota Transaksi</h2>
            </div>
        </div>

        <!-- Invoice Info -->
        <div class="row mb-4">
            <div class="col-md-8 mb-4">
                <div>
                    <p class="fw-bold mb-1">Hello, <?= esc($nota['nama_penerima']); ?></p>
                    <p class="text-muted mb-0 ">Terima kasih telah menggunakan layanan kami. Di bawah ini adalah rincian tagihan Anda. Jika ada pertanyaan atau membutuhkan bantuan, tim kami selalu siap membantu.</p>
                </div>
            </div>
            <div class="col-md-4 text-md-end">
                <p class="me-4"><strong>Tanggal Nota:</strong> <?= esc($nota['tanggal_nota']); ?></p>
                <p class="me-4"><strong>Status Pengguna:</strong> <span class=" badge bg-success"><?= esc($nota['status_user']); ?></span></p>
                <p class="me-4"><strong>Id Nota:</strong> <?= esc($nota['no_nota']); ?></p>
            </div>
        </div>

        <!-- Table Content -->
        <div class=" row">
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nomor Nota</th>
                                <th>Nama Spesimen</th>
                                <th>Jumlah</th>
                                <th>Harga Spesimen</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $grandTotal = 0;
                            ?>
                            <?php foreach ($transaksiSpesimen as $item): ?>
                                <?php
                                $total = $item['jumlah_spesimen'] * $item['harga'];
                                $grandTotal += $total;
                                ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= esc($item['nota']); ?></td>
                                    <td><?= esc($item['nama_spesimen']); ?></td>
                                    <td><?= esc($item['jumlah_spesimen']); ?></td>
                                    <td>Rp <?= number_format($item['harga'], 2, ',', '.'); ?></td>
                                    <td>Rp <?= number_format($total, 2, ',', '.'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Invoice Total -->
        <div class="row justify-content-end mt-4">
            <div class="col-md-6">
                <div class="border p-3 rounded bg-light">
                    <!-- Sub-total -->
                    <p class="mb-2"><strong>Sub-total:</strong>
                        <span class="float-end">Rp <?= number_format($grandTotal, 2, ',', '.'); ?></span>
                    </p>

                    <!-- Diskon 3% -->
                    <?php $diskon = $grandTotal * 0.03; ?>
                    <p class="mb-2"><strong>Diskon (3%):</strong>
                        <span class="float-end">Rp <?= number_format($diskon, 2, ',', '.'); ?></span>
                    </p>

                    <!-- Total Setelah Diskon -->
                    <?php $totalSetelahDiskon = $grandTotal - $diskon; ?>
                    <h4 class="mb-2"><strong>Total Pembayaran:</strong>
                        <span class="float-end fw-bold">Rp <?= number_format($totalSetelahDiskon, 2, ',', '.'); ?></span>
                    </h4>
                </div>
            </div>
        </div>

        <!-- Buttons -->
        <div class="row mt-4">
            <div class="col-12 text-end">
                <a href="javascript:window.print()" class="btn btn-primary me-2">
                    <i class="ri-printer-line me-1"></i> Print
                </a>
                <a href="<?= base_url('nota_pengujian'); ?>" class="btn btn-secondary">
                    Back
                </a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>