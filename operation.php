<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operation</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet" href="style.css">
</head>
<body class='operationBody'>
    <header class='header'>
        <p>&#128125</p>
        <a href="alien.php">Aliens</a>
        <a href="observation.php">Observation</a>
        <a href="operation.php">Operation</a>
        <a href="success.php">Success</a>
        <p>&#128125</p>
    </header>
    <div class='centerContainer'>
      <h2 class='majorMono'>Lägg till en ny operation</h2>
      <form action="operation.php" method="post" class='textForm operationForm'>
        <div>
          <label for="kodnamntyp">
            Kodnamntyp: <input type="text" name="kodnamntyp" required>
          </label>
        </div>
        <div>
          <label for="startdatum">
            Startdatum: <input type="text" name="startdatum" required>
          </label>
        </div>
        <div>
          <label for="slutdatum">
              Preliminärt slutdatum: <input type="text" name="slutdatum">
          </label>
        </div>
        <div>
          <label for="incNamn">
              Incidentnamn: <input type="text" name="incNamn" required>
          </label>
        </div>
        <div>
          <label for="incNummer">
              Incidentnummer:  <input type="text" name="incNummer" required>
          </label>
        </div>
        <div>
          <label for="obsId">
            Observations ID (Anledning till operation):  <input type="text" name="obsId" required>
          </label>
        </div>
        <input type="hidden" name="sr" value=0>
        <input type="submit">
      </form>
      <?php
          $pdo = new PDO('mysql:dbname=a22moamy;host=localhost', 'a22moamyGruppledare', 'sigmaLeader');
          $pdo->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );
        
        if(isset($_POST["kodnamntyp"])){
          $querystring='INSERT INTO operation (kodnamntyp, startdatum, slutdatum, incNamn, incNummer, obsId, sr) VALUES (:kodnamntyp, :startdatum, :slutdatum, :incNamn, :incNummer, :obsId, :sr);';
          $stmt = $pdo->prepare($querystring);
          $stmt->bindParam(':kodnamntyp', $_POST['kodnamntyp']);
          $stmt->bindParam(':startdatum', $_POST['startdatum']);
          $stmt->bindParam(':slutdatum', $_POST['slutdatum']);
          $stmt->bindParam(':incNamn', $_POST['incNamn']);
          $stmt->bindParam(':incNummer', $_POST['incNummer']);
          $stmt->bindParam(':obsId', $_POST['obsId']);
          # "sr" är av datatypen bit och måste specificeras som bit med PDO::PARAM_BOOL
          $stmt->bindParam(':sr', $_POST['sr'], PDO::PARAM_BOOL);
          $stmt->execute();
          echo "<p class='chivoMono rem12' style='color: #2BA84A'><span class='material-symbols-outlined'>done</span> Operationen har lagts till</p>";
        }

        echo "<h2 class='majorMono'>Befintliga resultatlösa operationer...</h2>";
        echo "<table border=1 style='margin: 1cm 0 0 0;'>";
        echo "<thead>";
        echo "<tr>";
        echo "<th>Kodnamntyp</th>";
        echo "<th>Startdatum</th>";
        echo "<th>Slutdatum</th>";
        echo "<th>IncNamn</th>";
        echo "<th>IncNummer</th>";
        echo "<th>ObsId</th>";
        echo "</tr>";
        echo "</thead>";
        echo "<tbody>";
        foreach($pdo->query( 'select * from operation;' ) as $row){
          echo "<tr>";
          echo "<td>".$row['kodnamntyp']."</td>";
          echo "<td>".$row['startdatum']."</td>";
          echo "<td>".$row['slutdatum']."</td>";
          echo "<td>".$row['incNamn']."</td>";
          echo "<td>".$row['incNummer']."</td>";
          echo "<td>".$row['obsId']."</td>";
          echo "</tr>";
        }
        echo "</tbody>";
        echo "</table>";
      ?>

    <a href="success.php" class='chivoMono successHref'>Report success >>></a>
  </div>
</body>
</html>