<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Input Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Formulir Input Mahasiswa</h2>
    <form action="proses_input.php" method="POST">
        <div class="form-group">
            <label>NIM:</label>
            <input type="text" name="nim" required>
        </div>
        <div class="form-group">
            <label>Nama Mahasiswa:</label>
            <input type="text" name="nama_mhs" required>
        </div>
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Jurusan:</label>
            <select name="id_jurusan_fk">
                <?php
                $stmt = $pdo->query("SELECT * FROM tb_jurusan");
                while ($r = $stmt->fetch()) echo "<option value='{$r['id_jurusan']}'>{$r['nama_jurusan']}</option>";
                ?>
            </select>
        </div>
        <div class="form-group">
            <label>Dosen Wali:</label>
            <select name="id_dosenwali_fk">
                <?php
                $stmt = $pdo->query("SELECT * FROM tb_dosen");
                while ($r = $stmt->fetch()) echo "<option value='{$r['id_dosen']}'>{$r['nama_dosen']}</option>";
                ?>
            </select>
        </div>
        <button type="submit" class="btn">Simpan Data Mahasiswa</button>
    </form>
</div>
</body>
</html>