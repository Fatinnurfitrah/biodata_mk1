<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Paparan Biodata Pelajar</title>
</head>
<body>
    <h2>Maklumat Biodata Pelajar</h2>

    <?php if (isset($_SESSION['nama'])): ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>Nama Penuh</th>
                <td><?php echo htmlspecialchars($_SESSION['Nama']); ?></td>
            </tr>
            <tr>
                <th>No. Matrik</th>
                <td><?php echo htmlspecialchars($_SESSION['Nombor_Matrik']); ?></td>
            </tr>
            <tr>
                <th>Program / Kelas</th>
                <td><?php echo htmlspecialchars($_SESSION['Kelas']); ?></td>
            </tr>
            <tr>
                <th>Jantina</th>
                <td><?php echo htmlspecialchars($_SESSION['Jantina']); ?></td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td><?php echo nl2br(htmlspecialchars($_SESSION['Alamat'])); ?></td>
            </tr>
        </table>
    <?php else: ?>
        <p>Tiada rekod biodata dijumpai.</p>
    <?php endif; ?>

    <br>
    <a href="index.php">Kembali ke Borang</a>
</body>
</html>