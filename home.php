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
<div class="tekstG">
    <h1>Witamy w KAPITULARZU</h1>
</div>
<?php if($_SESSION['typ']=='adm'){ #tryb admina?>
    <h2>jestes w trybie wielkiego admina</h2>
    <nav>
    <a href="logout.php">WYLOGUJ</a>
    <a href="podopieczni.php">TWOI PODOPIECZNI</a>
    <a href="noweZadanie.php">DODAJ ZADANIE DO BAZY</a>
    </nav>
<?php }
if($_SESSION['typ']=='user'){ #tryb usera?>
<h2>TWOJE DANE
    </br>
    imię i nazwisko: <?php echo($_SESSION['name'])?>
    </br>
    zdobywany stopień: <?php echo($_SESSION['stopien'])?>   
    </br>
    opiekun: <?php
    $sql = "SELECT * FROM adm WHERE id=' ". $_SESSION['id_admina'] ."'";
    $result = mysqli_query($conn,$sql);
    $row = mysqli_fetch_assoc($result);
    echo($row['name']);
    ?>
</h2>
    <nav>
    <a href="zadania.php">TWOJA KARTA ZADAŃ</a>
    <a href="logout.php">WYLOGUJ</a>
    </nav>
<?php } ?>
</body>
</html>

<?php 
}
else{
    header("Location: logowanie.php");
    exit();
}
?>