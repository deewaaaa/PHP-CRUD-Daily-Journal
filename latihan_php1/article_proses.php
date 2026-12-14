<?php
include "upload_foto.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (!hash_equals($_SESSION['token'], $_POST['token'] ?? "")) {
        die("Permintaan tidak valid, muat ulang halaman.");
    }

    $aksi  = $_POST['aksi'] ?? "";
    $id    = (int) ($_POST['id'] ?? 0);
    $pesan = "";

    // Ambil nama gambar lama (untuk update dan delete)
    $lama = "";
    if ($id > 0) {
        $stmt = $conn->prepare("SELECT gambar FROM article WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $lama = $stmt->get_result()->fetch_assoc()['gambar'] ?? "";
        $stmt->close();
    }

    if ($aksi == "hapus") {
        // DELETE
        $stmt = $conn->prepare("DELETE FROM article WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        hapus_foto($lama);
        $pesan = "Artikel berhasil dihapus";
    } elseif ($aksi == "simpan") {
        $judul    = trim($_POST['judul'] ?? "");
        $isi      = trim($_POST['isi'] ?? "");
        $tanggal  = date("Y-m-d H:i:s");
        $username = $_SESSION['username'];
        $gambar   = $lama;

        if ($judul == "" || $isi == "") {
            $pesan = "Judul dan isi wajib diisi";
        } elseif (!empty($_FILES['gambar']['name'])) {
            [$berhasil, $hasil] = upload_foto($_FILES['gambar']);
            if ($berhasil) {
                $gambar = $hasil;
            } else {
                $pesan = $hasil;
            }
        }

        if ($pesan == "") {
            if ($id > 0) {
                // UPDATE
                $stmt = $conn->prepare("UPDATE article SET judul=?, isi=?, gambar=?, tanggal=?, username=? WHERE id=?");
                $stmt->bind_param("sssssi", $judul, $isi, $gambar, $tanggal, $username, $id);
                $stmt->execute();
                if ($gambar != $lama) {
                    hapus_foto($lama);
                }
                $pesan = "Artikel berhasil diubah";
            } else {
                // CREATE
                $stmt = $conn->prepare("INSERT INTO article (judul, isi, gambar, tanggal, username) VALUES (?,?,?,?,?)");
                $stmt->bind_param("sssss", $judul, $isi, $gambar, $tanggal, $username);
                $stmt->execute();
                $pesan = "Artikel berhasil ditambahkan";
            }
            $stmt->close();
        }
    }

    // Redirect supaya refresh tidak mengirim form dua kali
    $_SESSION['pesan'] = $pesan;
    header("Location: admin.php");
    exit;
}
