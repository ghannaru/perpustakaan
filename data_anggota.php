<?php
session_start();
require_once "koneksi.php";
require_once "auth.php";

$sql = "SELECT * FROM anggota";
$hasil = mysqli_query($koneksi, $sql);
$jumlah = mysqli_num_rows($hasil);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota Perpustakaan Kampus</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f5f7fa;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #1f3864;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f0f7f7;
        }

        a {
            color: #228fee;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        button {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 7px 12px;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #b02a37;
        }
    </style>
</head>
<body>
    <h1>Selamat Datang <?= $_SESSION['username'] ?></h1>
    <h1>Data Anggota Perpustakaan</h1>
    <a href="form_anggota.php">Tambah Anggota</a>

    <form action="logout.php" method="POST" style="display:inline;"
    onsubmit="return confirm('Yakin ingin logout?');">
        <button type="submit">Logout</button>
    </form>
    <table>
        <tr>
            <th>ID</th>
            <th>Nomor Anggota</th>
            <th>Nama Lengkap</th>
            <th>Email</th>
            <th>Nomor HP</th>
            <th>Jenis Anggota</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($baris["no_anggota"]); ?></td>
            <td><?php echo htmlspecialchars($baris["nama_lengkap"]); ?></td>
            <td><?php echo htmlspecialchars($baris["email"]); ?></td>
            <td><?php echo htmlspecialchars($baris["no_hp"]); ?></td>
            <td><?php echo htmlspecialchars($baris["jenis_anggota"]); ?></td>
            <td><?php echo htmlspecialchars($baris["alamat"]); ?></td>
            <td>
                <a href="edit_anggota.php?id=<?= $baris['id']; ?>">
                    Edit
                </a><br>
                <form action="hapus_anggota.php" method="post" style="display:inline;" 
                    onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                 <input type="hidden" name="id" value="<?= $baris["id"]; ?>">
                 <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
    <?php mysqli_free_result($hasil); ?>
    <br><button type="button" onclick="window.location.href='form_anggota.php'">Kembali</button>
</body>
</html>