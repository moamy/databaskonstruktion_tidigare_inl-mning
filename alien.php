<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alien</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="operationBody">
    <header class='header'>
        <p>&#128125</p>
        <a href="alien.php">Aliens</a>
        <a href="observation.php">Observation</a>
        <a href="operation.php">Operation</a>
        <a href="success.php">Success</a>
        <p>&#128125</p>
    </header>
    <div class='centerContainer'>
      <h2 class='majorMono'>Läs information om olika aliens...</h2>

      <form action="alien.php" method="post" class='alienForm'>
        <select size='1' name='typ'>
          <?php
            $pdo = new PDO('mysql:dbname=a22moamy;host=localhost', 'a22moamyGruppledare', 'sigmaLeader');
            $pdo->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );
              foreach($pdo->query( 'SELECT * FROM alienTyp;' ) as $row){
                if(isset($_POST["typ"]) && $_POST["typ"] == $row['alienCode']){
                  echo '<option value="'.$row['alienCode'].'" selected>';
                  echo $row['typ'];      
                  echo '</option>';
                }else{
                  echo '<option value="'.$row['alienCode'].'">';
                  echo $row['typ'];      
                  echo '</option>';
                }
              }    
          ?>
        </select>
        <input type="submit" value="Send">
      </form>


      <?php
        if(isset($_POST["typ"])){
          echo "<table class='alienTable'>";
          echo "<thead>";
          echo "<tr>";
          echo "<th>ObsId</th>";
          echo "<th>Kläder</th>";
          echo "<th>Hudfärg</th>";
          echo "<th>Storlek (meter)</th>";
          echo "</tr>";
          echo "</thead>";
          echo "<tbody>";
          foreach($pdo->query('select * from alien where typ = ' . $_POST["typ"] . ';') as $row){
            echo "<tr>";
            echo "<td>".$row['obsId']."</td>";
            echo "<td>".$row['klader']."</td>";
            echo "<td>".$row['hudfarg']."</td>";
            echo "<td>".$row['storlek']."</td>";
            echo "</tr>";
          } 
        }
          echo "</tbody>";
          echo "</table>";
      ?> 
    </div>
</body>
</html>