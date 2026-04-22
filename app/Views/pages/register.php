<?= $this->extend('layouts/template-authenticate') ?>

<?= $this->section('content') ?>
<div>
    <div class="container-fluid p-0">
        <div class="row g-0">
            <div class="col-lg-4">
                <div class="authentication-page-content p-4 d-flex align-items-center min-vh-100">
                    <div class="w-100">
                        <div class="row justify-content-center">
                            <div class="col-lg-9">
                                <div>
                                    <div class="text-center">
                                        <div>
                                            <a href="index.html" class="authentication-logo">
                                                <img src="assets/images/icon1.gif" alt="" height="80" class="auth-logo logo-dark mx-auto rounded-circle">
                                                <img src="assets/images/icon1.gif" alt="" height="80" class="auth-logo logo-light mx-auto rounded-circle">
                                            </a>
                                        </div>

                                        <h4 class="font-size-18 mt-4">Register account</h4>
                                    </div>

                                    <div class="p-2 mt-5">
                                        <form action="/register" method="POST">
                                            <?= csrf_field() ?>
                                            <div class="auth-form-group-custom mb-4">
                                                <i class="ri-mail-line auti-custom-input-icon"></i>
                                                <label for="nama_user">Full Name</label>
                                                <input type="text" class="form-control" id="nama_user" name="nama_user" placeholder="Enter FullName">
                                            </div>

                                            <div class="auth-form-group-custom mb-4">
                                                <i class="ri-user-2-line auti-custom-input-icon"></i>
                                                <label for="username">Username</label>
                                                <input type="text" class="form-control" id="username" name="username" placeholder="Enter username">
                                            </div>

                                            <div class="auth-form-group-custom mb-4">
                                                <i class="ri-lock-2-line auti-custom-input-icon"></i>
                                                <label for="userpassword">Password</label>
                                                <input type="password" class="form-control" id="userpassword" name="password" placeholder="Enter password">
                                            </div>

                                            <div class="form-floating mb-2">
                                                <select name="level_pengguna" class="form-select" id="level_pengguna" required>
                                                    <option value="">Pilih Status</option>
                                                    <option value="Mahasiswa">Mahasiswa</option>
                                                    <option value="Umum">Umum</option>
                                                </select>
                                            </div>

                                            <div class="text-center">
                                                <button class="btn btn-primary w-md waves-effect waves-light" type="submit">Register</button>
                                            </div>
                                        </form>
                                    </div>

                                    <div class="mt-5 text-center">
                                        <p>Already have an account ? <a href="/" class="fw-medium text-primary"> Login</a> </p>
                                        <p>© <script>
                                                document.write(new Date().getFullYear())
                                                </script> Created by Bima <i class="fas fa-grin-tongue-wink text-warning"></i>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="authentication-bg position-relative">
                    <div class="bg-overlay"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Page-content -->
<?= $this->endSection() ?>