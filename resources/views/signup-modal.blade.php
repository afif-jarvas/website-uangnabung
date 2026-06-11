{{-- resources/views/partials/signup-modal.blade.php --}}

<div class="modal-overlay" id="signupModalOverlay">
    <div class="modal-card">
        {{-- Tombol close (X) --}}
        <button class="modal-close-btn" id="closeSignupModal">&times;</button>

        {{-- Judul Modal --}}
        <h2 class="modal-title">Daftar Akun Baru</h2>
        <p class="modal-subtitle">Kelola keuangan Anda dengan mudah.</p>

        {{-- Form Pendaftaran --}}
        <form action="{{ route('register') }}" method="POST" class="modal-form">
            @csrf {{-- Token CSRF untuk keamanan Laravel --}}

            <div class="form-group">
                {{-- Field Nama Lengkap --}}
                <input type="text" id="signup-name" name="name" class="form-input" placeholder="Nama Lengkap" required autofocus>
                {{-- Uncomment baris ini jika Anda ingin menampilkan pesan error validasi Laravel --}}
                {{-- @error('name')
                    <span class="error-message">{{ $message }}</span>
                @enderror --}}
            </div>

            <div class="form-group">
                {{-- Field Alamat Email --}}
                <input type="email" id="signup-email" name="email" class="form-input" placeholder="Email" required>
                {{-- Uncomment baris ini jika Anda ingin menampilkan pesan error validasi Laravel --}}
                {{-- @error('email')
                    <span class="error-message">{{ $message }}</span>
                @enderror --}}
            </div>

            <div class="form-group">
                {{-- Field Password --}}
                <input type="password" id="signup-password" name="password" class="form-input" placeholder="Password" required autocomplete="new-password">
                {{-- Uncomment baris ini jika Anda ingin menampilkan pesan error validasi Laravel --}}
                {{-- @error('password')
                    <span class="error-message">{{ $message }}</span>
                @enderror --}}
            </div>

            <div class="form-group">
                {{-- Field Konfirmasi Password --}}
                <input type="password" id="signup-password_confirmation" name="password_confirmation" class="form-input" placeholder="Konfirmasi Password" required autocomplete="new-password">
            </div>

            {{-- Tombol Submit --}}
            <button type="submit" class="btn btn-primary w-100 modal-submit-btn">Daftar Sekarang</button>
        </form>

        {{-- Footer Modal (Link ke Login) --}}
        <p class="modal-footer-text">
            Sudah punya akun? <a href="#" id="openLoginFromSignup" class="toggle-form btn-link">Masuk di sini</a>
        </p>
    </div>
</div>