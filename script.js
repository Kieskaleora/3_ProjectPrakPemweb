// =====================================================
// SCRIPT UTAMA PETSHOP
// Diletakkan sebelum </body> di setiap halaman
// =====================================================

// Fungsi bantu: tampilkan pesan error di dalam form
const tampilkanError = (form, pesan) => {
    const box = form.querySelector('.js-error');
    if (box) {
        box.innerHTML = pesan;
    } else {
        alert(pesan);
    }
};

// Format angka ke Rupiah
const formatRupiah = (angka) => `Rp ${angka.toLocaleString('id-ID')}`;

// -----------------------------------------------------
// GANTI TEMA (LIGHT / DARK MODE)
// -----------------------------------------------------
const btnTema = document.querySelector('#btnTema');

if (btnTema) {
    btnTema.addEventListener('click', () => {
        document.body.classList.toggle('dark-mode');

        const temaBaru = document.body.classList.contains('dark-mode') ? 'dark' : 'light';
        document.documentElement.setAttribute('data-bs-theme', temaBaru);

        // Simpan ke cookie agar dibaca PHP lewat $_COOKIE['tema'] (30 hari)
        document.cookie = `tema=${temaBaru}; path=/; max-age=${60 * 60 * 24 * 30}`;

        btnTema.innerHTML = temaBaru === 'dark' ? '☀️ Light' : '🌙 Dark';
    });
}

// -----------------------------------------------------
// VALIDASI LOGIN
// -----------------------------------------------------
const formLogin = document.querySelector('#formLogin');

if (formLogin) {
    formLogin.addEventListener('submit', (e) => {
        const usn  = formLogin.querySelector('#usn').value.trim();
        const pass = formLogin.querySelector('#pass').value.trim();

        if (usn === '' || pass === '') {
            e.preventDefault();
            tampilkanError(formLogin, 'Username dan password wajib diisi.');
        }
    });
}

// -----------------------------------------------------
// VALIDASI REGISTER
// -----------------------------------------------------
const formRegister = document.querySelector('#formRegister');

if (formRegister) {
    formRegister.addEventListener('submit', (e) => {
        const nama    = formRegister.querySelector('#nama').value.trim();
        const usn     = formRegister.querySelector('#usn').value.trim();
        const email   = formRegister.querySelector('#email').value.trim();
        const alamat  = formRegister.querySelector('#alamat').value.trim();
        const pass    = formRegister.querySelector('#pass').value;
        const confirm = formRegister.querySelector('#confirm').value;

        let pesan = '';

        if (nama === '' || usn === '' || email === '' || alamat === '' || pass.trim() === '') {
            pesan = 'Semua kolom wajib diisi.';
        } else if (usn.includes(' ')) {
            pesan = 'Username tidak boleh mengandung spasi.';
        } else if (!email.includes('@') || !email.includes('.')) {
            pesan = 'Format email tidak valid.';
        } else if (pass.length < 6) {
            pesan = 'Password minimal 6 karakter.';
        } else if (pass !== confirm) {
            pesan = 'Konfirmasi password berbeda.';
        }

        if (pesan !== '') {
            e.preventDefault();
            tampilkanError(formRegister, pesan);
        }
    });
}

// -----------------------------------------------------
// HITUNG TOTAL HARGA OTOMATIS (CHECKOUT)
// -----------------------------------------------------
const inputJumlah = document.querySelector('#jumlah');
const totalHarga  = document.querySelector('#totalHarga');
const formBeli    = document.querySelector('#formBeli');

if (inputJumlah && totalHarga && formBeli) {
    const harga = parseInt(inputJumlah.dataset.harga, 10);
    const stok  = parseInt(inputJumlah.dataset.stok, 10);
    const btnBeli = formBeli.querySelector('button[type="submit"]');

    const hitungTotal = () => {
        const jumlah = parseInt(inputJumlah.value, 10) || 0;

        if (jumlah > stok) {
            totalHarga.innerHTML = `<span class="text-danger fs-6">Melebihi stok (${stok})</span>`;
            btnBeli.disabled = true;
        } else if (jumlah < 1) {
            totalHarga.innerHTML = formatRupiah(0);
            btnBeli.disabled = true;
        } else {
            totalHarga.innerHTML = formatRupiah(harga * jumlah);
            btnBeli.disabled = false;
        }
    };

    inputJumlah.addEventListener('input', hitungTotal);
    hitungTotal();

    formBeli.addEventListener('submit', (e) => {
        const jumlah = parseInt(inputJumlah.value.trim(), 10);

        if (isNaN(jumlah) || jumlah < 1 || jumlah > stok) {
            e.preventDefault();
            tampilkanError(formBeli, `Jumlah beli harus antara 1 sampai ${stok}.`);
        }
    });
}

// -----------------------------------------------------
// VALIDASI FORM POSTINGAN KOMUNITAS
// -----------------------------------------------------
const formPost = document.querySelector('#formPost');

if (formPost) {
    formPost.addEventListener('submit', (e) => {
        const judul = formPost.querySelector('#judul').value.trim();
        const isi   = formPost.querySelector('#isi').value.trim();

        if (judul === '' || isi === '') {
            e.preventDefault();
            tampilkanError(formPost, 'Judul dan isi postingan wajib diisi.');
        }
    });
}

// -----------------------------------------------------
// VALIDASI FORM KOMENTAR (BISA BANYAK DI SATU HALAMAN)
// -----------------------------------------------------
document.querySelectorAll('.form-komentar').forEach((form) => {
    form.addEventListener('submit', (e) => {
        const isi = form.querySelector('input[name="isi_komentar"]');

        if (isi.value.trim() === '') {
            e.preventDefault();
            isi.classList.add('is-invalid');
        }
    });

    form.querySelector('input[name="isi_komentar"]').addEventListener('input', (e) => {
        e.target.classList.remove('is-invalid');
    });
});

// -----------------------------------------------------
// VALIDASI FORM PRODUK (TAMBAH & EDIT)
// -----------------------------------------------------
const formProduk = document.querySelector('#formProduk');

if (formProduk) {
    formProduk.addEventListener('submit', (e) => {
        const nama      = formProduk.querySelector('#nama_produk').value.trim();
        const kategori  = formProduk.querySelector('#category_id').value;
        const deskripsi = formProduk.querySelector('#deskripsi').value.trim();
        const harga     = parseInt(formProduk.querySelector('#harga').value, 10);
        const stok      = parseInt(formProduk.querySelector('#stok').value, 10);

        let pesan = '';

        if (nama === '' || kategori === '' || deskripsi === '') {
            pesan = 'Nama, kategori, dan deskripsi wajib diisi.';
        } else if (isNaN(harga) || harga <= 0) {
            pesan = 'Harga harus lebih dari 0.';
        } else if (isNaN(stok) || stok < 0) {
            pesan = 'Stok tidak boleh kurang dari 0.';
        }

        if (pesan !== '') {
            e.preventDefault();
            tampilkanError(formProduk, pesan);
        }
    });
}

// -----------------------------------------------------
// VALIDASI FORM KATEGORI
// -----------------------------------------------------
const formKategori = document.querySelector('#formKategori');

if (formKategori) {
    formKategori.addEventListener('submit', (e) => {
        const nama = formKategori.querySelector('#nama_kategori').value.trim();

        if (nama === '') {
            e.preventDefault();
            tampilkanError(formKategori, 'Nama kategori wajib diisi.');
        }
    });
}

// -----------------------------------------------------
// VALIDASI FORM EDIT PROFIL
// -----------------------------------------------------
const formProfil = document.querySelector('#formProfil');

if (formProfil) {
    formProfil.addEventListener('submit', (e) => {
        const nama   = formProfil.querySelector('#nama').value.trim();
        const email  = formProfil.querySelector('#email').value.trim();
        const noHp   = formProfil.querySelector('#no_hp').value.trim();
        const alamat = formProfil.querySelector('#alamat').value.trim();
        const bio    = formProfil.querySelector('#bio').value.trim();

        let pesan = '';

        if (nama === '' || email === '' || alamat === '') {
            pesan = 'Nama, email, dan alamat wajib diisi.';
        } else if (!email.includes('@') || !email.includes('.')) {
            pesan = 'Format email tidak valid.';
        } else if (noHp !== '' && isNaN(noHp.replace('+', ''))) {
            pesan = 'No. HP hanya boleh berisi angka.';
        } else if (bio.length > 300) {
            pesan = 'Bio maksimal 300 karakter.';
        }

        if (pesan !== '') {
            e.preventDefault();
            tampilkanError(formProfil, pesan);
        }
    });
}

// -----------------------------------------------------
// VALIDASI FORM GANTI PASSWORD
// -----------------------------------------------------
const formPassword = document.querySelector('#formPassword');

if (formPassword) {
    formPassword.addEventListener('submit', (e) => {
        const passLama = formPassword.querySelector('#pass_lama').value;
        const passBaru = formPassword.querySelector('#pass_baru').value;
        const confirm  = formPassword.querySelector('#confirm').value;

        let pesan = '';

        if (passLama.trim() === '' || passBaru.trim() === '') {
            pesan = 'Password lama dan baru wajib diisi.';
        } else if (passBaru.length < 6) {
            pesan = 'Password baru minimal 6 karakter.';
        } else if (passBaru !== confirm) {
            pesan = 'Konfirmasi password baru berbeda.';
        }

        if (pesan !== '') {
            e.preventDefault();
            tampilkanError(formPassword, pesan);
        }
    });
}

// -----------------------------------------------------
// KONFIRMASI SEBELUM HAPUS
// -----------------------------------------------------
document.querySelectorAll('.form-hapus').forEach((form) => {
    form.addEventListener('submit', (e) => {
        const pesan = form.dataset.konfirmasi || 'Yakin ingin menghapus data ini?';

        if (!confirm(pesan)) {
            e.preventDefault();
        }
    });
});

// -----------------------------------------------------
// PREVIEW GAMBAR SEBELUM UPLOAD
// -----------------------------------------------------
document.querySelectorAll('.input-gambar').forEach((input) => {
    input.addEventListener('change', () => {
        const preview = document.querySelector(input.dataset.preview);

        if (preview && input.files.length > 0) {
            preview.innerHTML = `<img src="${URL.createObjectURL(input.files[0])}" class="thumb-admin mt-2" alt="Preview">`;
        }
    });
});
