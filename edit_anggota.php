<?php

require_once "koneksi.php";
$id = $_GET["id"];


$sql = "SELECT * FROM  anggota where id = ?";
$stmt = mysqli_prepare($koneksi,$sql);
mysqli_stmt_bind_param($stmt,"i",$id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    
    <style>
        input {
            height: 20px;
            width: 200px;
            padding: 5px;
            border-radius: 5px;
            border: solid 1px black;
        }
    </style>
</head>
<body>
    <h2>Edit data anggota</h2>
    <form action="proses_update.php" method="POST">
        <input type="hidden" name="id" value="<?= $row['id']; ?>">
        
        <label for="">Nomor anggota</label>
        <input type="numer" name="no_anggota"
            value="<?= htmlspecialchars($row["no_anggota"]);?>" required>
        <br><br>
        
        <label for="">Nama Lengkap</label>
        <input type="text" name="nama_lengkap"
            value="<?= htmlspecialchars($row["nama_lengkap"]);?>" required>
        <br><br>
        
        <label for="">Email</label>
        <input type="email" name="email"
            value="<?= htmlspecialchars($row['email']);?>" required>
        <br><br>
        
        <label for="">Nomor HP</label>
        <input type="text" name="no_telp"
            value="<?= htmlspecialchars($row['no_hp']);?>" required
        >
        <br><br>
        <label for="">Jenis Anggota</label>
        <select name="jenis_anggota" id="">
            <option value="Mahasiswa">
                <?= $row['jenis_anggota'] == "Mahsiswa" ? "selected" : ""; ?> Mahsiswa
            </option>
            <option value="Dosen">
                <?= $row['jenis_anggota'] == "Dosen" ? "selected" : ""?> dosen
            </option>
            <option value="Tenaga Kependidikan">
                <?= $row['jenis_anggota'] == "Tenaga Kependidikan" ? "selected" : ""?> tenaga Kependidikan
            </option>    
        </select>
        <br><br>
        <label for="">Alamat</label>
        <textarea name="alamat" id="" required>
            <?= htmlspecialchars($row['alamat']);?>
        </textarea>
        <br><br>
        
        <button type="submit">Update</button>
    </form>
</body>
</html>