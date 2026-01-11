<?php
include 'db_connect.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nim = $_POST['nim'];
    $email = $_POST['email'];

    if (!empty($nim) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = $pdo->prepare("INSERT INTO tb_mahasiswa VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nim, $_POST['nama_mhs'], $email, $_POST['id_jurusan_fk'], $_POST['id_dosenwali_fk']]);
        header("Location: daftar_mahasiswa.php");
    } else {
        echo "Data tidak valid!";
    }
}
?>