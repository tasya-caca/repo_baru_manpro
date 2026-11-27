<?php
$mahasiswa = [
    ['nim' => '2024001', 'nama' => 'Tasya', 'prodi' => 'Teknik Informatika'],
    ['nim' => '2024002', 'nama' => 'Caca', 'prodi' => 'Sistem Informasi'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - Latihan ManPro</title>
</head>
<body>
    <h1>Data Mahasiswa</h1>
    <p><a href="index.php">&larr; Kembali ke Beranda</a></p>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Program Studi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($mahasiswa as $i => $mhs): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($mhs['nim']) ?></td>
                    <td><?= htmlspecialchars($mhs['nama']) ?></td>
                    <td><?= htmlspecialchars($mhs['prodi']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
