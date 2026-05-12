<?php
session_start();
include "db_conn.php";
if(isset($_SESSION['id']) && isset($_SESSION['username']) && isset($_SESSION['name']) && $_SESSION['typ']=='adm'){
?>

<!DOCTYPE html>
<html>
<head>
    <title>DODAJ NOWE ZADANIE</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <form action="dajNoweZadF.php" method="post">
        <h1>dodaj zadanie do bazy i podopiecznego</h1>
        <?php if(isset($_GET['error'])) { ?>
            <p class="error"><?php echo $_GET['error']; ?> </p>
        <?php } ?> 
        <?php if(isset($_GET['message'])) { ?>
            <p class="message"><?php echo $_GET['message']; ?> </p>
        <?php } ?>  
        <label>kategoria</label>
        <select id="kategoria" name="kategoria">
            <option value="techniki">techniki</option>
            <option value="zaradnosc">zaradnosc</option>
            <option value="kontakt">kontakt</option>
            <option value="inne">inne</option>
        </select>
        <br>
        <label>opis</label>
        <input type="text" name="opis" placeholder="tresc zadania">
        <br>
        <label>stopien</label>
        <select id="stopien" name="stopien">
            <option value="mlodzik">mlodzik</option>
            <option value="wywiadowca">wywiadowca</option>
            <option value="cwik">cwik</option>
            <option value="HO">HO</option>
            <option value="HR">HR</option>
        </select>
        <br>
        <button type="submit">DODAJ</button>
    </form>
<nav>
<a href="home.php">POWRÓT DO GŁÓWNEJ</a>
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