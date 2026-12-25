<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar | DompetKu</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('template/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f3f6f5; color: #1f2d2c; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 1.5rem; }
        .kotak { width: 100%; max-width: 920px; background: #fff; border-radius: 24px; overflow: hidden; box-shadow: 0 20px 50px rgba(15,61,62,.12); }
        .sisi { background: #0f3d3e; color: #fff; padding: 3rem; }
        .sisi h2 { font-weight: 800; line-height: 1.3; }
        .form-control { border-radius: 12px; height: 48px; border-color: #e2eae8; }
        .form-control:focus { border-color: #2fbf8f; box-shadow: 0 0 0 .2rem rgba(47,191,143,.2); }
        .btn-daftar { background: #137a5b; color: #fff; border-radius: 12px; height: 48px; font-weight: 700; }
        .btn-daftar:hover, .btn-daftar:focus { background: #0f3d3e; color: #fff; }
        a { color: #137a5b; font-weight: 600; }
    </style>
</head>
<body>
    <div class="kotak row no-gutters">
        <div class="col-md-5 sisi d-none d-md-flex flex-column justify-content-between">
            <strong>DompetKu</strong>
            <div class="my-5">
                <h2>Mulai catat keuangan Anda.</h2>
                <p class="mb-0 text-white-50">Pemasukan, pengeluaran, dan wishlist di satu tempat.</p>
            </div>
            <span></span>
        </div>

        <div class="col-md-7 p-4 p-lg-5">
            <h1 class="h3 font-weight-bold mb-4">Buat akun</h1>

            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form action="{{ url('/post-register') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="name">Nama lengkap</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="form-row">
                    <div class="form-group col-sm-6">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control" minlength="8" required>
                    </div>
                    <div class="form-group col-sm-6">
                        <label for="password_confirmation">Ulangi password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" minlength="8" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-daftar btn-block mt-3">Daftar</button>
            </form>

            <p class="text-center mt-4 mb-0">Sudah punya akun? <a href="{{ url('/login') }}">Masuk</a></p>
        </div>
    </div>
</body>
</html>