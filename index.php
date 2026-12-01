<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Biodata Pelajar</title>
</head>
<body>
    <h1>Borang Biodata Pelajar</h1>
    <form action="proses.php" method="POST">
        <label>Nama Penuh:</label><br>
        <input type="text" name="Nama" required><br><br>

        <label>Nombor Matrik:</label><br>
        <input type="text" name="Nombor_Matrik" required><br><br>

        <label>Program / Kelas:</label><br>
        <input type="text" name="Kelas" required><br><br>

        <label>Jantina:</label><br>
        <input type="radio" name="Jantina" value="Lelaki" required> Lelaki
        <input type="radio" name="Jantina" value="Perempuan"> Perempuan<br><br>

        <label>Alamat:</label><br>
        <textarea name="Alamat" rows="3" cols="30" required></textarea><br><br>

        <button type="submit" name="hantar">Hantar</button>
        <button type="reset">Padam</button>
    </form>
</body>
</html>