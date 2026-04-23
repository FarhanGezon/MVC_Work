<!DOCTYPE html>
<html>
    <head>
        <tittle>Data Mahasiswa</tittle>
    </head>
</html>
<body>

<h2>Daftar Mahasiswa</h2>

<ul>
    <?php foreach($data as $mhs): ?>
        <li><?= $mhs; ?></li>
<?php endforeach; ?>
</ul>
</body>