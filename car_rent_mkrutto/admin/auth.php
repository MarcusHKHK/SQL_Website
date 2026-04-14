<?php
session_start();

if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] !== 'admin') {
    echo "Pääs puudub! See ala on ainult administraatoritele.";
    header("Location: http://localhost/car_rent_mkrutto/index.php");
    exit();
}
?>