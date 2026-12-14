<?php
// Mengembalikan [berhasil, nama file atau pesan error]
function upload_foto($file)
{
    $ekstensi = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [false, "Upload gambar gagal"];
    }
    if ($file['size'] > 1000000) {
        return [false, "Ukuran gambar maksimal 1 MB"];
    }
    if (!in_array($ekstensi, ['jpg', 'jpeg', 'png', 'gif']) || getimagesize($file['tmp_name']) === false) {
        return [false, "Hanya file JPG, JPEG, PNG, atau GIF"];
    }

    $nama = "artikel_" . date("YmdHis") . "_" . bin2hex(random_bytes(3)) . "." . $ekstensi;
    if (!move_uploaded_file($file['tmp_name'], "img/" . $nama)) {
        return [false, "Gambar tidak bisa disimpan"];
    }
    return [true, $nama];
}

// Hanya hapus gambar hasil upload, foto bawaan website tetap aman
function hapus_foto($nama)
{
    if (strpos($nama, "artikel_") === 0 && is_file("img/" . $nama)) {
        unlink("img/" . $nama);
    }
}
