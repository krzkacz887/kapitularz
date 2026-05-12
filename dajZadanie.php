<?php
session_start();
include "db_conn.php";
if(isset($_SESSION['id']) && isset($_SESSION['username']) && isset($_SESSION['name']) && $_SESSION['typ']=='adm'){
?>

<!DOCTYPE html>
<html>
<head>
    <title>dodawanie zadania</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<h2>WYBIERZ ZADANIE Z BAZY</h2>
<div class="tekstG">
    <?php
    $sqlZad = "SELECT * FROM zadania";
    $result = mysqli_query($conn,$sqlZad);
    ?>
<?php if(mysqli_num_rows($result)>0){ 
    ?>
<table>
        <thead>
            <tr>
                <th>nr</th>
                <th>kategoria</th>
                <th>opis</th>
                <th>stopien</th>
                <th>dodaj</th>
            </tr>
        </thead>
        <tbody>
            <?php for($i=1;$i<=mysqli_num_rows($result);$i++){
                $row = mysqli_fetch_assoc($result); ?>
            <tr>
                <td><?php echo($row['id_zad']); ?> </td>
                <td><?php echo($row['kategoria']); ?> </td>
                <td><?php echo($row['opis']); ?></td>
                <td><?php echo($row['jaki_stopien']); ?></td>
                <td><a href="dajZadanieF.php?info=<?php echo $row['id_zad'];?>">WYBIERZ</a></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
    <?php } ?>
</br>
</div>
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