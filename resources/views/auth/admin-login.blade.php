<!doctype html>
<html lang="id" class="light-style layout-wide customizer-hide" dir="ltr" data-theme="theme-default"
    data-assets-path="/assets/" data-template="vertical-menu-template" data-style="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
    <title>Login Admin</title>
    <link rel="icon" type="image/x-icon" href="/assets/img/favicon/favicon.ico">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/vendor/fonts/remixicon/remixicon.css">
    <link rel="stylesheet" href="/assets/vendor/libs/node-waves/node-waves.css">
    <link rel="stylesheet" href="/assets/vendor/css/core.css">
    <link rel="stylesheet" href="/assets/vendor/css/theme-default.css">
    <link rel="stylesheet" href="/assets/css/demo.css">
    <link rel="stylesheet" href="/assets/vendor/css/pages/page-auth.css">
</head>

<body>
    <div class="position-relative">
        <div class="authentication-wrapper authentication-basic container-p-y p-4 p-sm-0">
            <div class="authentication-inner py-6">
                <div class="card p-md-7 p-1">
                    <div class="app-brand justify-content-center mt-5"><span
                            class="app-brand-text demo text-heading fw-semibold">Surat Desa</span></div>
                    <div class="card-body mt-1">
                        <h4 class="mb-1">Login Admin</h4>
                        <p class="mb-5">Masuk untuk mengelola aplikasi surat desa</p>
                        @if ($errors->any())
                            <div class="alert alert-danger">{{ $errors->first() }}</div>
                        @endif
                        <form method="POST" action="{{ route('admin.login.submit') }}" class="mb-5">@csrf
                            <div class="form-floating form-floating-outline mb-5"><input class="form-control"
                                    type="email" id="email" name="email" placeholder="Email"
                                    value="{{ old('email') }}" autofocus required><label for="email">Email</label>
                            </div>
                            <div class="mb-5">
                                <div class="form-password-toggle">
                                    <div class="input-group input-group-merge">
                                        <div class="form-floating form-floating-outline"><input class="form-control"
                                                type="password" id="password" name="password" placeholder="Password"
                                                required><label for="password">Password</label></div><span
                                            class="input-group-text cursor-pointer"><i
                                                class="ri-eye-off-line"></i></span>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-5"><button class="btn btn-primary d-grid w-100">Masuk</button></div>
                        </form>
                        <p class="text-center"><a href="{{ route('resident.login') }}">Login sebagai penduduk</a></p>
                    </div>
                </div><img alt="mask" src="/assets/img/illustrations/auth-basic-login-mask-light.png"
                    class="authentication-image d-none d-lg-block">
            </div>
        </div>
    </div>
</body>

</html>
