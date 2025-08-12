<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Success</title>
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
    <h2 class='majorMono alienH2'>Rapportera framgångsrik operation</h2>
        <p class='chivoMono rem12 obsP'>Här kan du rapportera operationer som framgångsrika. Sök efter en operation genom att ange dess startdatum och välj sedan operationen som ska uppdateras genom att trycka på "Report success".</p>
      <form action="success.php" method="post" class='textForm'>
          <div>
              <label for="startdatum">
              Operationens startdatum: <input type="date" name="startdatum" required>
              </label>
          </div>
          <input type="hidden" name="sr" value=0>
          <input type="submit">
      </form>

      <?php
        $pdo = new PDO('mysql:dbname=a22moamy;host=localhost', 'a22moamyGruppledare', 'sigmaLeader');
        $pdo->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );

        if(!isset($_GET["startdatum"])){
          echo "<table border=1 style='margin: 1cm 0 0 0;'>";
          echo "<thead>";
          echo "<tr>";
          echo "<th>Kodnamntyp</th>";
          echo "<th>Startdatum</th>";
          echo "<th>Slutdatum</th>";
          echo "<th>IncNamn</th>";
          echo "<th>IncNummer</th>";
          echo "<th>ObsId</th>";
          echo "<th></th>";
          echo "</tr>";
          echo "</thead>";
          echo "<tbody>";
          
          if(isset($_POST["startdatum"])){
            foreach($pdo->query( "select * from operation where startdatum = '".$_POST["startdatum"]."';" ) as $row){
              echo "<tr>";
              echo "<td>".$row['kodnamntyp']."</td>";
              echo "<td>".$row['startdatum']."</td>";
              echo "<td>".$row['slutdatum']."</td>";
              echo "<td>".$row['incNamn']."</td>";
              echo "<td>".$row['incNummer']."</td>";
              echo "<td>".$row['obsId']."</td>";
              echo "<td><a class='reportSuccess' href='success.php?startdatum=".$row['startdatum']."&kodnamntyp=".$row['kodnamntyp']."&incNamn=".$row['incNamn']."&incNummer=".$row['incNummer']."&obsId=".$row['obsId']."'>Report success</a></td>";
              echo "</tr>";
            }
          }
          echo "</tbody>";
          echo "</table>";
        }
      ?>

      <?php 
        if(isset($_GET["startdatum"])){
          /* Ska inserta en operation in i successfulOperation med samma värden*/
          $querystring="INSERT INTO successfulOperation SELECT * FROM operation WHERE kodnamntyp = :kodnamntyp and incNamn = :incNamn and incNummer = :incNummer and obsId = :obsId and startdatum = :startdatum;";
          $stmt = $pdo->prepare($querystring);
          $kodnamntypDecode = urldecode($_GET['kodnamntyp']);
          $stmt->bindParam(':kodnamntyp', $kodnamntypDecode);
          $stmt->bindParam(':startdatum', $_GET['startdatum']);
          $stmt->bindParam(':incNamn', $_GET['incNamn']);
          $stmt->bindParam(':incNummer', $_GET['incNummer']);
          $stmt->bindParam(':obsId', $_GET['obsId']);
          $stmt->execute();

          /* Ska radera en operation (då den redan ahr flyttats */
          $querystring="DELETE FROM operation WHERE kodnamntyp = :kodnamntyp and incNamn = :incNamn and incNummer = :incNummer and obsId = :obsId and startdatum = :startdatum;";
          $stmt = $pdo->prepare($querystring);
          $kodnamntypDecode = urldecode($_GET['kodnamntyp']);
          $stmt->bindParam(':kodnamntyp', $kodnamntypDecode);
          $stmt->bindParam(':startdatum', $_GET['startdatum']);
          $stmt->bindParam(':incNamn', $_GET['incNamn']);
          $stmt->bindParam(':incNummer', $_GET['incNummer']);
          $stmt->bindParam(':obsId', $_GET['obsId']);
          $stmt->execute();

          /* Ska uppdatera sr från 0 till 1 */
          $querystring="UPDATE successfulOperation SET sr = :sr WHERE kodnamntyp = :kodnamntyp and incNamn = :incNamn and incNummer = :incNummer and obsId = :obsId and startdatum = :startdatum;";
          $stmt = $pdo->prepare($querystring);
          $kodnamntypDecode = urldecode($_GET['kodnamntyp']);
          $stmt->bindParam(':kodnamntyp', $kodnamntypDecode);
          $stmt->bindParam(':startdatum', $_GET['startdatum']);
          $stmt->bindParam(':incNamn', $_GET['incNamn']);
          $stmt->bindParam(':incNummer', $_GET['incNummer']);
          $stmt->bindParam(':obsId', $_GET['obsId']);
          $srTrue = true;
          $stmt->bindParam(':sr', $srTrue, PDO::PARAM_BOOL);
          $stmt->execute();

          echo "<p class='chivoMono rem12' style='color: #2BA84A'><span class='material-symbols-outlined'>done</span> Operationen har markerats som framgångsrik!</p>";

          echo "<h3 class='majorMono' style='margin-top: 5rem;'>Alla resultatlösa operationer</h3>";
          echo "<table style='margin: 1cm 0 0 0;'>";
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

          echo "<h3 class='majorMono' style='margin-top: 5rem;'>Alla framgångsrika operationer</h3>";
          echo "<table style='margin-bottom: 2rem;'>";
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
          foreach($pdo->query( 'select * from successfulOperation;' ) as $row){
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
        }
      ?>
    </div>
</body>
</html>