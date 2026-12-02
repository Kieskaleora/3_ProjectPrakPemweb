<?php
// =====================================================
// FUNGSI BANTU UPLOAD & HAPUS GAMBAR (folder uploads/)
// =====================================================

/*
 * Mengembalikan:
 * - nama file baru (string) jika upload berhasil
 * - ''    jika user tidak memilih file
 * - false jika file tidak valid / gagal diupload
 */
function uploadGambar($file)
{
    if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return '';
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    // Maksimal 2 MB
    if ($file['size'] > 2 * 1024 * 1024) {
        return false;
    }

    $ekstensi = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $izin     = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($ekstensi, $izin)) {
        return false;
    }

    // Pastikan isi file benar-benar gambar
    if (getimagesize($file['tmp_name']) === false) {
        return false;
    }

    $folder = __DIR__ . '/../uploads/';
    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

    $namaBaru = date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ekstensi;

    if (move_uploaded_file($file['tmp_name'], $folder . $namaBaru)) {
        return $namaBaru;
    }

    return false;
}

function hapusGambar($namaFile)
{
    if ($namaFile === null || $namaFile === '') {
        return;
    }

    $path = __DIR__ . '/../uploads/' . basename($namaFile);

    if (file_exists($path)) {
        unlink($path);
    }
}
?>
