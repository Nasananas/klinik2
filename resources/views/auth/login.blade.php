<x-guest-layout>
    <style>
        .left-bg {
            background: linear-gradient(135deg, #d5f6fb, #4ED7F1);
        }
    </style>

    <div class="d-flex min-vh-100">
        <!-- Left Section -->
        <div class="left-bg d-flex flex-column justify-content-center text-white p-5 col-lg-6">
            <h1 class="fw-bold display-4 mb-3">LOGIN</h1>
            <p class="fs-5">Masuk untuk melakukan booking layanan klinik olahraga dan konsultasi dokter.</p>

            <div class="mt-4">
                <p class="small opacity-75 mb-2">Belum punya akun?</p>
                <a href="{{ route('register') }}" 
                class="btn btn-light fw-bold px-4 py-2 rounded-pill"
                style="color: #89e1e3;">
                    Daftar Sekarang
                </a>
            </div>
        </div>

        <!-- Right Section / Form -->
    <div class="col-lg-6 d-flex justify-content-center align-items-center p-5 bg-white">
        <div style="width: 100%; max-width: 350px;">

            <div class="text-center mb-4">
                <img src="/logoklinik.png" alt="logo" class="mb-3 img-fluid" style="max-width: 110px;">
                <h3 class="fw-bold" style="color:#4bc8e1">Selamat Datang</h3>
                <p class="text-muted">Silakan masukkan email dan password Anda</p>
            </div>

            <x-auth-session-status class="mb-3" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="mb-3">
                <label class="form-label fw-semibold small">Email</label>
                <input type="email" name="email" required autofocus
                    class="form-control bg-light border-0 rounded"
                    style="padding: 8px 12px; font-size: 14px;">
                </div>

                <!-- Password -->
                <div class="mb-3">
                <label class="form-label fw-semibold small">Password</label>
                <input type="password" name="password" required autocomplete="current-password"
                    class="form-control bg-light border-0 rounded"
                    style="padding: 8px 12px; font-size: 14px;">
                </div>

                <!-- Remember & Forgot -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <label>
                        <input type="checkbox" name="remember" class="form-check-input me-2">
                        <span class="text-muted">Ingat Saya</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="small fw-semibold" style="color: #08dadd;">Lupa Password?</a>
                    @endif
                </div>

                <!-- Button -->
                <button type="submit"
                    class="btn w-100 rounded-pill fw-bold"
                    style="background-color: #4bc8e1; border:none; color:white; padding: 10px 12px; font-size: 14px;">
                    Login
                </button>
                <p class="text-center small text-muted mt-3">Atau login dengan</p>

                <div class="d-flex justify-content-center gap-3 mt-2">
                    <button type="button" class="btn btn-outline-secondary py-2 px-3 rounded-pill">
                        Google
                    </button>
                    <button type="button" class="btn btn-outline-secondary py-2 px-3 rounded-pill">
                        Facebook
                    </button>
                </div>
            </form>
        </div>
    </div>
    </div>
</x-guest-layout>
