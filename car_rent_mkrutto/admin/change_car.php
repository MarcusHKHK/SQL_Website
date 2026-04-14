<?php include("config.php");?>
<?php include("auth.php"); ?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Autorent</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
      <style>
      .hero {
        height: 300px;

      }
    </style>
  </head>
  <body>
    <!-- menüü -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary  border-bottom">
      <div class="container">
        <a class="navbar-brand fw-bold" href="http://localhost/car_rent_mkrutto/admin/index.php">Autorent Admin</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          </ul>
          <form class="d-flex" role="search">
            <button class="btn btn-outline-secondary" type="submit">Logout</button>
          </form>
        </div>
      </div>
    </nav>
<!-- /menüü -->

    <?php
    // 1. ANDMETE LEIDMINE (Selleks, et täita vormi olemasolevate andmetega)
    if (isset($_GET["car_id"])) {
        $carid = mysqli_real_escape_string($yhendus, $_GET["car_id"]);
        $paring = "SELECT * FROM cars WHERE id='$carid'";
        $valjund = mysqli_query($yhendus, $paring);
        $rida = mysqli_fetch_assoc($valjund); // Kasutame nimesid, mitte numbreid (näit: $rida['mark'])
    }
    
    // 2. ANDMETE UUENDAMINE (Käivitub, kui vajutad "Salvesta")
    if (isset($_GET['salvesta_nupp'])) {
        $mark = $_GET['mark'];
        $model = $_GET['model'];
        $engine = $_GET['engine'];
        $fuel = $_GET['fuel'];
        $price = $_GET['price'];
        $year = $_GET['year'];
        $transmission = $_GET['transmission'];
        $description = $_GET['description'];
        $status = $_GET['status'];
        $carid = $_GET["car_id"];
    
        $uuendus = "UPDATE cars SET 
                    mark = '$mark', 
                    model = '$model', 
                    engine = '$engine', 
                    fuel = '$fuel', 
                    price = '$price', 
                    year = '$year', 
                    transmission = '$transmission', 
                    description = '$description', 
                    status = '$status' 
                    WHERE id = '$carid'";
    
        if (mysqli_query($yhendus, $uuendus)) {
            echo '<div class="alert alert-success">Muudatused on edukalt salvestatud!</div>';
            // Värskendame andmed lehel
            header("Refresh:2"); 
        } else {
            echo '<div class="alert alert-danger">Error: ' . mysqli_error($yhendus) . '</div>';
        }
    }
    ?>
    <div class="container">
        <div class="row align-items-end">
            <div class="d-flex justify-content-between mb-3">
                <a href="http://localhost/car_rent_mkrutto/admin/" class="btn btn-outline-secondary btn-sm">Tagasi</a>
            </div>
        </div>
    </div>
    <div class="container mt-4">
        <form action="" method="get">
            <input type="hidden" name="car_id" value="<?php echo $rida['id']; ?>">

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label text-muted small">Mark</label>
                    <input type="text" class="form-control" name="mark" value="<?php echo $rida['mark']; ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted small">Mudel</label>
                    <input type="text" class="form-control" name="model" value="<?php echo $rida['model']; ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted small">Mootor</label>
                    <input type="text" class="form-control" name="engine" value="<?php echo $rida['engine']; ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted small">Kütus</label>
                    <input type="text" class="form-control" name="fuel" value="<?php echo $rida['fuel']; ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted small">Hind (€ / päev)</label>
                    <input type="number" class="form-control" name="price" value="<?php echo $rida['price']; ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted small">Aasta</label>
                    <input type="number" class="form-control" name="year" value="<?php echo $rida['year']; ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted small">Käigukast</label>
                    <input type="text" class="form-control" name="transmission" value="<?php echo $rida['transmission']; ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted small">Kirjeldus</label>
                    <input type="text" class="form-control" name="description" value="<?php echo $rida['description']; ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted small">Status</label>
                    <select class="form-select" name="status">
                        <option value="vaba" <?php echo ($rida['status'] == 'vaba') ? 'selected' : ''; ?>>Vaba</option>
                        <option value="rendidud" <?php echo ($rida['status'] == 'rendidud') ? 'selected' : ''; ?>>Rendidud</option> 
                        <option value="hoolduses" <?php echo ($rida['status'] == 'hoolduses') ? 'selected' : ''; ?>>Hoolduses</option> 
                    </select>
                </div>
            </div>

            <hr class="my-4">
            <div class="d-flex gap-2">
                <button type="submit" name="salvesta_nupp" class="btn btn-dark px-4">Salvesta</button>
                <a href="index.php" class="btn btn-outline-secondary px-4">Tühista</a>
            </div>
        </form>
    </div>
            <?php
            // $mark = $_GET['mark'] ?? '';
            // $model = $_GET['model'] ?? '';
            // $engine = $_GET['engine'] ?? '';
            // $fuel = $_GET['fuel'] ?? '';
            // $price = $_GET['price'] ?? '';
            // $year = $_GET['year'] ?? '';
            // $transmission = $_GET['transmission'] ?? '';
            // $description = $_GET['description'] ?? '';
            // $status = $_GET['status'] ?? '';
            // $carid = $_GET["car_id"] ?? '';
            
            // // sisestus
            // $uuendus = "UPDATE cars SET mark ='$mark', model='$model',engine='$engine',fuel='$fuel',price='$price',year='$year',transmission='$transmission',description='$description',status='$status' WHERE id='$carid'";
            
            ?>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>