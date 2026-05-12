<?php
session_start();
include "db_conn.php";
if(isset($_SESSION['id']) && isset($_SESSION['username']) && isset($_SESSION['name']) && $_SESSION['typ']=='adm'){
?>

<!DOCTYPE html>
<html>
<head>
    <title>DODAWANIE UZYTKOWNIKA</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <form action="dodajUzytkownikaF.php" method="post">
        <h1>dodaj podopiecznego</h1>
        <?php if(isset($_GET['error'])) { ?>
            <p class="error"><?php echo $_GET['error']; ?> </p>
        <?php } ?> 
        <?php if(isset($_GET['message'])) { ?>
            <p class="message"><?php echo $_GET['message']; ?> </p>
        <?php } ?>
        <label>imie i nazwisko</label>
        <input type="text" name="imie" placeholder="imie i nazwisko">
        <br>
        <label>login</label>
        <input type="text" name="login" placeholder="login">
        <br>
        <label>haslo</label>
        <input type="text" name="haslo" placeholder="haslo">
        <br>
        <label>stopien</label>
        <select id="stopien" name="stopien">
            <option value="mlodzik">mlodzik</option>
            <option value="wywiadowca">wywiadowca</option>
            <option value="cwik">cwik</option>
            <option value="harcerz orli">HO</option>
            <option value="harcerz rzeczpospolitej">HR</option>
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