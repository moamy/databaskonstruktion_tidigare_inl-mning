<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Observation</title>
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
        <h2 class='majorMono'>Mörkläggning av observationer</h2>
        <p class='chivoMono rem12 obsP'>I situationer där absolut mörkläggning krävs kan observationer raderas via ID. OBS, all data relaterad till observationen kommer följaktligen raderas. Används försiktigt.</p>
        <form action="observation.php" method="post" class='textForm'>
            <div>
                <label for="obsId">
                Observations ID:  <input type="text" name="obsId" required>
                </label>
            </div>
            <div>
                <label for="consent">
                <span class="material-symbols-outlined">warning</span> Jag är medveten om att jag är kunglig (och att en stor mängd data kommer raderas genom denna procedur):  <input type="checkbox" name="consent" required>
                </label>
            </div>
            <input type="submit">
        </form>
        <?php
            $pdo = new PDO('mysql:dbname=a22moamy;host=localhost', 'a22moamyGruppledare', 'sigmaLeader');
            $pdo->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );
            if(isset($_POST["obsId"])){
                $querystring="call deleteObservation(:obsId);";
                $stmt = $pdo->prepare($querystring);
                $stmt->bindParam(':obsId', $_POST['obsId']);
                $stmt->execute();
                $pdo = null;
            }
        ?> 

        <?php 
            $pdo = new PDO('mysql:dbname=a22moamy;host=localhost', 'a22moamyGruppledare', 'sigmaLeader');
            $pdo->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );
            if(isset($_POST["obsId"])){
                echo "<p class='chivoMono rem12' style='color: #2BA84A'><span class='material-symbols-outlined'>done</span> Observationen har raderats!</p>";
            }
            echo "<h2 class='majorMono'>Befintliga observationer</h2>";
            echo "<table border=1 style='margin: 1cm 0 0 0;'>";
            echo "<thead>";
            echo "<tr>";
            echo "<th>ObsId</th>";
            echo "<th>incNamn</th>";
            echo "<th>incNummer</th>";
            echo "<th>kontaktGrad</th>";
            echo "<th>plats</th>";
            echo "<th>sakerhet</th>";
            echo "</tr>";
            echo "</thead>";
            echo "<tbody>";
            foreach($pdo->query('select * from observationIncident;') as $row){
                echo "<tr>";
                echo "<td>".$row['obsId']."</td>";
                echo "<td>".$row['incNamn']."</td>";
                echo "<td>".$row['incNummer']."</td>";
                echo "<td>".$row['kontaktGrad']."</td>";
                echo "<td>".$row['plats']."</td>";
                echo "<td>".$row['sakerhet']."</td>";
                echo "</tr>";
            }
            echo "</tbody>"; 
            echo "</table>";
        ?>
    </div>
</body>
</html>