<?php
include("config.php");
include("auth.php");

if (isset($_GET['res_id'])){
    $rowid = $_GET['res_id'];
    $sql = "DELETE FROM reservations WHERE id='$rowid'";

    if(mysqli_query($yhendus, $sql)) {
        header("Location: http://localhost/car_rent_mkrutto/broneering.php?success=1");
        exit();
    } else {
        echo "Andmebaasi viga: " . mysqli_error($yhendus);
    }
}

?>