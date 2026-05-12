<?php
session_start();
include "db_conn.php";
if(isset($_SESSION['id']) && isset($_SESSION['username']) && isset($_SESSION['name'])){
?>

<!DOCTYPE html>
<html>
<head>
    <title>GLOWNA</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<h2>karta z zadaniami na stopień <?php echo $_SESSION['stopien'];  ?> </h2>
<div class="tekstG">
    <?php
    $sqlZad = "SELECT * FROM zadania INNER JOIN osoba_zadania ON zadania.id_zad = osoba_zadania.id_zad 
    WHERE id_os = '" . $_SESSION['id'] . "'";
    $result = mysqli_query($conn,$sqlZad);
    ?>
<?php if(mysqli_num_rows($result)>0){ 
    ?>
<table>
        <thead>
            <tr>
                <th>nr</th>
                <th>kategoria</th>
                <th>zadanie</th>
                <th>stan</th>
            </tr>
        </thead>
        <tbody>
            <?php for($i=1;$i<=mysqli_num_rows($result);$i++){
                $row = mysqli_fetch_assoc($result); ?>
            <tr>
            <td><?php echo($i); ?> </td>
                <td><?php echo($row['kategoria']); ?> </td>
                <td><?php echo($row['opis']); ?></td>
                <td><?php if($row['stan']==1){
                    echo('ZALICZONE');
                }
                else{
                    echo('TRWA');
                } 
                ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
    <?php } ?>
</div>
<nav>
<a href="home.php">powrót do głównej</a>
<a href="logout.php">WYLOGUJ</a>
</nav>
</body>
</html>

<?php 
}
else{
    header("Location: logowanie.php");
    exit();
}
?>