<?php
include("config.php");
include("auth.php");
if (isset($_SESSION['user_id']) && isset($_GET['car_id']) && isset($_GET['rtime']) && isset($_GET["etime"]) && isset($_GET["hind"])){
    
    $kokku_paring = "SELECT COUNT(*) FROM reservations";
    $kokku_tulemus = mysqli_query($yhendus, $kokku_paring);
    $ridu_kokku = mysqli_fetch_array($kokku_tulemus)[0];
    $rows = $ridu_kokku+1;

    $resid = $rows;
    $userid = $_SESSION['user_id'];
    $carid = $_GET["car_id"];
    $hind = $_GET["hind"];
    $start_date = $_GET["rtime"];
    $end_date = $_GET["etime"];
    
    $check_sql = "SELECT * FROM reservations 
                  WHERE car_id = '$carid' 
                  AND '$start_date' <= end_date 
                  AND '$end_date' >= start_date";
    
    $check_result = mysqli_query($yhendus, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        die("Viga: See auto on valitud kuupäevadel juba broneeritud! Palun vali teised kuupäevad.");
    }

    $status = "ootel";
    $created_at = date('Y-m-d H:i:s');

    $sql = "INSERT INTO reservations (id, user_id, car_id, start_date, end_date, total_price, status, created_at) 
            VALUES ('$rows', '$userid', '$carid', '$start_date', '$end_date', '$hind', '$status', '$created_at')";
    
    if(mysqli_query($yhendus, $sql)) {
        header("Location: index.php?success=1");
        exit();
    } else {
        echo "Andmebaasi viga: " . mysqli_error($yhendus);
    }
} else {
    echo "Andmed on puudu!";
}
?>
