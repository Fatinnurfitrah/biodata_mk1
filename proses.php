<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Membaca data daripada borang dan menyimpan ke dalam SESSION
    $_SESSION['Nama']      = $_POST['Nama'];
    $_SESSION['Nombor_Matrik'] = $_POST['Nombor_Matrik'];
    $_SESSION['Kelas']     = $_POST['Kelas'];
    $_SESSION['Jantina']   = $_POST['Jantina'];
    $_SESSION['Alamat']    = $_POST['Alamat'];

    // Terus ke halaman paparan
    header("Location: papar.php");
    exit();
} else {
    // Jika diakses terus tanpa mengisi borang, patah balik ke index.php
    header("Location: index.php");
    exit();
}
?>