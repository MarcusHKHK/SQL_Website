<?php
include("config.php");
include("auth.php");
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Auto andmed</title>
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
      <a class="navbar-brand fw-bold" href="#">Autorent</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
                <a class="nav-link" href="http://localhost/car_rent_mkrutto/index.php">Koduleht</a>
            </li>
            <?php if (isset($_SESSION['username'])): ?>
                <li class="nav-item">
                    <a class="nav-link" href="http://localhost/car_rent_mkrutto/broneering.php">Minu broneeringud</a>
                </li>
                <li class="nav-item">
                    <a href="http://localhost/car_rent_mkrutto/admin/logout.php" class="btn btn-outline-secondary ms-lg-2">Logi välja (<?php echo $_SESSION['username']; ?>)</a>
                </li>
            <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link active" href="http://localhost/car_rent_mkrutto/admin/login.php">Logi sisse</a>
                </li>
            <?php endif; ?>
        </ul>
        <form class="d-flex" role="search">
          <input class="form-control me-2" type="search" placeholder="Otsi..." aria-label="Search" name="search"/>
          <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
        </form>
      </div>
    </div>
  </nav>
<!-- /menüü -->

<?php
$paring = 'SELECT * FROM cars WHERE id='.$_GET["car_id"].'';
$valjund = mysqli_query($yhendus, $paring);
$rida = mysqli_fetch_row($valjund);
?>

    <div class="container">
        <div class="row py-5">
            <div class="col-sm-6 bg-secondary rounded-start">
              <div class="container bg-dark rounded text-white my-3">
                <h1>Auto:</h1>
                <p>
                <?php echo $rida[1]." ".$rida[2] ?><br>
                </p>
                <p>
                Andmed:<br>
                Mootor: <?php echo $rida[3]; ?><br>
                Kütus: <?php echo $rida[4]; ?><br>
                Käigukast: <?php echo $rida[9] ?><br>
                Istekohad: <?php echo $rida[8] ?><br>
                Auto staatus: <?php echo $rida[11] ?><br>
                Auto kirjeldus: <?php echo $rida[10] ?><br>
                </p>
                <h2>Kalkulaator</h2>
                <form action="car.php" method="get">
                  <input type="hidden" name="car_id" value="<?php echo $_GET['car_id']; ?>">
                  Algus kuupäev: <input type="date" name="rtime" id="rtime" class="my-1" required> <br>
                  Lõpp kuupäev: <input type="date" name="etime" id="etime" class="my-1" required> <br>
                  
                  <?php
                    if (isset($_GET['rtime']) && isset($_GET["etime"])){
                      if ($_GET['rtime'] !="1" && $_GET["etime"] != "1" && !empty($_GET['rtime'].$_GET['etime'])) { 
                      $rtime = date_create($_GET["rtime"]);
                      $etime = date_create($_GET["etime"]);
                      $paev_obj = date_diff($rtime, $etime);
                      $paev = $paev_obj->days;
                      }
                    }
                  ?>
                  Päeva hind: <?php echo $rida[5]; ?>€/päev</p>
                  Rendi hind kokku: <?php $hind = !empty($paev) ? ($paev * $rida[5]) : ""; echo $hind."€"."<br>" ;?>
                  <input type="submit" class="btn btn-primary my-1" value="Submit">
                </form>
                <?php if (!empty($hind) && isset($_GET['rtime']) && isset($_GET['etime'])): ?>
                    <div class="mt-2">
                      <a href="bron.php?car_id=<?php echo $rida[0]; ?>&hind=<?php echo $hind; ?>&rtime=<?php echo $_GET['rtime']; ?>&etime=<?php echo $_GET['etime']; ?>" class="btn btn-primary">
                         Kinnita broneering (<?php echo $hind; ?>€)
                      </a>
                    </div>
                <?php else: ?>
                    <p class="text-warning">Arvutage hind enne broneerimist!</p>
                <?php endif; ?>
              </div>
            </div>
            <div class="col-sm-6 bg-secondary rounded-end centered">
              <div class="container my-3">
                <img class="rounded" src="https://loremflickr.com/575/420/<?php echo $rida[1]; ?>" alt="auto">
              </div>
            </div>
        </div>        
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>