<x-guest-layout>
    <style>
        .left-bg {
            background: linear-gradient(135deg, #d5f6fb, #4ED7F1);
        }
    </style>

    <div class="d-flex min-vh-100">
        <!-- Left Section -->
        <div class="left-bg d-flex flex-column justify-content-center text-white p-5 col-lg-6">
            <h1 class="fw-bold display-4 mb-3">REGISTER</h1>
            <p class="fs-5">Daftar akun untuk melakukan booking layanan klinik olahraga & konsultasi dokter.</p>

            <div class="mt-4">
                <p class="small opacity-75 mb-2">Sudah punya akun?</p>
                <a href="{{ route('login') }}" 
                class="btn btn-light fw-bold px-4 py-2 rounded-pill"
                style="color: #89e1e3;">
                    Login Sekarang
                </a>
            </div>
        </div>

        <!-- Right Section / Form -->
        <div class="col-lg-6 d-flex justify-content-center align-items-center p-5 bg-white">
            <div style="width:100%; max-width:350px;">

                <div class="text-center mb-4">
                    <img src="/logoklinik.png" alt="logo" class="mb-3 img-fluid" style="max-width: 110px;">
                    <h3 class="fw-bold" style="color:#4bc8e1">Buat Akun Baru</h3>
                    <p class="text-muted small">Silakan masukkan data Anda untuk mendaftar</p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Name -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Lengkap</label>
                        <input type="text" name="name" required autofocus
                            class="form-control bg-light border-0 rounded"
                            style="padding: 8px 12px; font-size: 14px;">
                        <x-input-error :messages="$errors->get('name')" class="text-danger small mt-1" />
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Email</label>
                        <input type="email" name="email" required autocomplete="username"
                            class="form-control bg-light border-0 rounded"
                            style="padding: 8px 12px; font-size: 14px;">
                        <x-input-error :messages="$errors->get('email')" class="text-danger small mt-1" />
                    </div>

                    <!-- Password -->
                    <div class="mb-3 position-relative">
                        <label class="form-label fw-semibold small">Password</label>
                        <input type="password" id="password" name="password" required autocomplete="new-password"
                            class="form-control bg-light border-0 rounded"
                            style="padding: 8px 40px 8px 12px; font-size: 14px;">
                        <span class="position-absolute top-50 end-0 translate-middle-y me-3"
                            style="cursor: pointer;" onclick="togglePassword('password', 'iconPass')">
                            <i id="iconPass" class="bi bi-eye-slash"></i>
                        </span>

                        <x-input-error :messages="$errors->get('password')" class="text-danger small mt-1" />
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-4 position-relative">
                        <label class="form-label fw-semibold small">Konfirmasi Password</label>
                        <input type="password" id="password_confirm" name="password_confirmation" required autocomplete="new-password"
                            class="form-control bg-light border-0 rounded"
                            style="padding: 8px 12px; font-size: 14px;">

                        <!-- Toggle Icon -->
                        <span class="position-absolute top-50 end-0 translate-middle-y me-3"
                            style="cursor: pointer;" onclick="togglePassword('password_confirm', 'iconConfirm')">
                            <i id="iconConfirm" class="bi bi-eye-slash"></i>
                        </span>

                        <x-input-error :messages="$errors->get('password_confirmation')" class="text-danger small mt-1" />
                    </div>

                    <!-- Button -->
                    <button type="submit"
                        class="btn w-100 rounded-pill fw-bold"
                        style="background-color:#4bc8e1; border:none; color:white; padding:10px 12px; font-size:14px;">
                        Daftar
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-guest-layout>
