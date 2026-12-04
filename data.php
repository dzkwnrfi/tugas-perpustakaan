<?php

session_start();
require_once "koneksi.php";
require_once "auth.php";
$hasil = mysqli_query($koneksi, "SELECT * FROM anggota");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>data mahasiswa</title>

    <style>
        body {
            font-family: arial;
        }

        table {
            border-collapse: collapse;

        }

        th {
            padding: 10px;
            background-color: blue;
            color: #cccccc;
        }

        td {
            padding: 5px;
        }
        
        
    </style>
</head>

<body>
    <h2>Selamat datang <?= $_SESSION['username']?></h2>
    <h1>Data Mahasiswa</h1>
    <a href="hapus_anggota.php">
        <button>Balik form</button>
    </a>
    
    <form action="logout.php" method="post" style="display: inline;"
        onsubmit="return confirm('Yakin anda inginlog out?');">
            <button type="submit">logout</button>
    </form>
    <br><br>
    <table border="1">
        <thead>
            <tr>
                <th>id</th>
                <th>no_angggota</th>
                <th>nama_lengkap</th>
                <th>email</th>
                <th>no_hp</th>
                <th>jenis_anggota</th>
                <th>alamat</th>
                <th>aksi</th>
                <th>edit</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            ?>
            <?php
            while ($row = mysqli_fetch_assoc($hasil)) {
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['no_anggota']); ?></td>
                    <td><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                    <td><?= htmlspecialchars($row['email']); ?></td>
                    <td><?= htmlspecialchars($row['no_hp']); ?></td>
                    <td><?= htmlspecialchars($row['jenis_anggota']); ?></td>
                    <td><?= htmlspecialchars($row['alamat']); ?></td>
                    <td>
                        <form action="hapus_anggota.php" method="POST" style="display-inline"
                            onsubmit="return confirm ('Yakin hapus data ini?');">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($row['id']); ?>">
                            <button type="submit">hapus</button>
                        </form>
                    </td>

                    <td>
                        <a href="edit_anggota.php?id=<?= $row['id']; ?>">Edit</a>
                    </td>
                </tr>
            <?php }
            ; ?>
        </tbody>
    </table>
</body>

</html>