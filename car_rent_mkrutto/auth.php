<?php
session_start();

if (!isset($_SESSION['role'])) {
    header("Location: admin/login.php");
    exit();
}


if ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'kasutaja') {
    echo "Pääs puudub! See ala on ainult administraatoritele.";
    header("Location: http://localhost/car_rent_mkrutto/index.php");
    exit();
}
?>