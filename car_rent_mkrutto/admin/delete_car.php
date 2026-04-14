<?php
include("config.php");
include("auth.php");

// Muudetud: kontrollime 'delete_id', sest index.php saadab seda
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']); 
    
    $paring = "DELETE FROM cars WHERE id = $id";
    
    if (mysqli_query($yhendus, $paring)) {
        header("Location: index.php?kustutatud=jah");
        exit();
    } else {
        echo "Viga: " . mysqli_error($yhendus);
    }
} else {
    // Kui keegi satub siia ilma ID-ta, saada tagasi
    header("Location: index.php");
    exit();
}
?>