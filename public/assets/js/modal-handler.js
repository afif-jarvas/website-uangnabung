document.addEventListener('DOMContentLoaded', function() {
    // ---- Elemen Modal Login ----
    const gabungButton = document.getElementById('gabungButton');
    const loginModalOverlay = document.getElementById('loginModalOverlay');
    const closeLoginModal = document.getElementById('closeLoginModal');
    const daftarDisiniLink = document.getElementById('daftarDisiniLink'); // Link "Daftar disini" di modal login

    // ---- Elemen Modal Signup ----
    const signupModalOverlay = document.getElementById('signupModalOverlay');
    const closeSignupModal = document.getElementById('closeSignupModal');
    const openLoginFromSignup = document.getElementById('openLoginFromSignup'); // Link "Masuk di sini" di modal signup

    // Fungsi untuk membuka modal
    function openModal(modalOverlay) {
        modalOverlay.classList.add('active'); // Tambahkan kelas 'active' untuk menampilkan modal
        document.body.style.overflow = 'hidden'; // Nonaktifkan scroll halaman utama
    }

    // Fungsi untuk menutup modal
    function closeModal(modalOverlay) {
        modalOverlay.classList.remove('active'); // Hapus kelas 'active' untuk menyembunyikan modal
        document.body.style.overflow = ''; // Aktifkan kembali scroll halaman utama
    }

    // ---- Event Listeners untuk Modal Login ----

    // Membuka modal login saat tombol 'Gabung' diklik
    if (gabungButton) {
        gabungButton.addEventListener('click', function() {
            openModal(loginModalOverlay);
        });
    }

    // Menutup modal login saat tombol 'X' (closeLoginModal) diklik
    if (closeLoginModal) {
        closeLoginModal.addEventListener('click', function() {
            closeModal(loginModalOverlay);
        });
    }

    // Menutup modal login saat overlay diklik (kecuali klik di dalam modal-card)
    if (loginModalOverlay) {
        loginModalOverlay.addEventListener('click', function(event) {
            if (event.target === loginModalOverlay) {
                closeModal(loginModalOverlay);
            }
        });
    }

    // Mengganti dari modal Login ke modal Signup
    if (daftarDisiniLink) {
        daftarDisiniLink.addEventListener('click', function(e) {
            e.preventDefault(); // Mencegah link meloncat
            closeModal(loginModalOverlay); // Tutup modal login
            openModal(signupModalOverlay); // Buka modal signup
        });
    }

    // ---- Event Listeners untuk Modal Signup ----

    // Menutup modal signup saat tombol 'X' (closeSignupModal) diklik
    if (closeSignupModal) {
        closeSignupModal.addEventListener('click', function() {
            closeModal(signupModalOverlay);
        });
    }

    // Menutup modal signup saat overlay diklik (kecuali klik di dalam modal-card)
    if (signupModalOverlay) {
        signupModalOverlay.addEventListener('click', function(event) {
            if (event.target === signupModalOverlay) {
                closeModal(signupModalOverlay);
            }
        });
    }

    // Mengganti dari modal Signup ke modal Login
    if (openLoginFromSignup) {
        openLoginFromSignup.addEventListener('click', function(e) {
            e.preventDefault(); // Mencegah link meloncat
            closeModal(signupModalOverlay); // Tutup modal signup
            openModal(loginModalOverlay); // Buka modal login
        });
    }
});