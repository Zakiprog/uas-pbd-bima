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

                                        <h4 class="font-size-18 mt-4">Welcome Back !</h4>
                                        <p class="text-muted">Sign in to continue to Laboratorium</p>
                                    </div>

                                    <?php if (session()->getFlashdata('error')): ?>
                                        <div id="alert-error" class="alert alert-danger" role="alert">
                                            <?= session()->getFlashdata('error') ?>
                                        </div>

                                        <script>
                                            // Menunggu 3 detik (3000 milidetik) setelah halaman dimuat
                                            setTimeout(function() {
                                                // Menghapus elemen alert setelah 3 detik
                                                var alertElement = document.getElementById('alert-error');
                                                if (alertElement) {
                                                    alertElement.style.display = 'none';
                                                }
                                            }, 3000); // 3000 milidetik = 3 detik
                                        </script>
                                    <?php endif; ?>


                                    <div class="p-2 mt-5">
                                        <form class="" action="<?= site_url('authenticate') ?>" method="post">

                                            <div class="mb-3 auth-form-group-custom mb-4">
                                                <i class="ri-user-2-line auti-custom-input-icon"></i>
                                                <label for="username" class="fw-semibold">Username</label>
                                                <input type="text" class="form-control" id="username" name="username" placeholder="Enter username">
                                            </div>

                                            <div class="mb-3 auth-form-group-custom mb-4">
                                                <i class="ri-lock-2-line auti-custom-input-icon"></i>
                                                <label for="userpassword">Password</label>
                                                <input type="password" class="form-control" id="userpassword" name="password" placeholder="Enter password">
                                            </div>

                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="customControlInline">
                                                <label class="form-check-label" for="customControlInline">Remember me</label>
                                            </div>

                                            <div class="mt-4 text-center">
                                                <button class="btn btn-primary w-md waves-effect waves-light" type="submit">Log In</button>
                                            </div>

                                            <div class="mt-4 text-center">
                                                <a href="auth-recoverpw.html" class="text-muted"><i class="mdi mdi-lock me-1"></i> Forgot your password?</a>
                                            </div>
                                        </form>
                                    </div>

                                    <div class="mt-5 text-center">
                                        <p>Don't have an account ? <a href="/register" class="fw-medium text-primary"> Register </a> </p>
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
                <div class="authentication-bg">
                    <div class="bg-overlay"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>