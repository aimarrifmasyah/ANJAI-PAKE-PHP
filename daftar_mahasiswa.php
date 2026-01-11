<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Data Mahasiswa Terdaftar</h2>
    <table>
        <tr><th>NIM</th><th>Nama</th><th>Email</th><th>Jurusan</th><th>Dosen Wali</th></tr>
        <?php
        $sql = "SELECT m.nim, m.nama_mhs, m.email, j.nama_jurusan, d.nama_dosen 
                FROM tb_mahasiswa m 
                INNER JOIN tb_jurusan j ON m.id_jurusan_fk = j.id_jurusan 
                INNER JOIN tb_dosen d ON m.id_dosenwali_fk = d.id_dosen";
        foreach ($pdo->query($sql) as $row) {
            echo "<tr><td>{$row['nim']}</td><td>{$row['nama_mhs']}</td><td>{$row['email']}</td>
                  <td>{$row['nama_jurusan']}</td><td>{$row['nama_dosen']}</td></tr>";
        }
        ?>
    </table>
    <br><a href="form_mahasiswa.php" class="btn">Tambah Data</a>
</div>
</body>
</html>