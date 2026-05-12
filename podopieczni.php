<?php
session_start();
include "db_conn.php";
if(isset($_SESSION['id']) && isset($_SESSION['username']) && isset($_SESSION['name']) && $_SESSION['typ']=='adm'){
?>

<!DOCTYPE html>
<html>
<head>
    <title>PODGLĄD PODOPIECZNYCH</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<h2>Lista twoich podopiecznych </h2>
<div class="tekstG">
    <?php
    $sqlZad = "SELECT * FROM adm INNER JOIN uzytkownik ON uzytkownik.id_admina = adm.id =uzytkownik.id_admina
    WHERE id_admina = '" . $_SESSION['id'] . "'";
    $result = mysqli_query($conn,$sqlZad);
    ?>
<?php if(mysqli_num_rows($result)>0){ 
    ?>
<table>
        <thead>
            <tr>
                <th>nr</th>
                <th>id uzytkownika</th>
                <th>imie i nazwisko</th>
                <th>zdobywany stopien</th>
                <th>edytuj</th>
            </tr>
        </thead>
        <tbody>
            <?php for($i=1;$i<=mysqli_num_rows($result);$i++){
                $row = mysqli_fetch_assoc($result); ?>
            <tr>
                <td><?php echo($i); ?> </td>
                <td><?php echo($row['id']); ?> </td>
                <td><?php echo($row['name']); ?> </td>
                <td><?php echo($row['stopien']); ?></td>
                <td><a href="edycjaStopnia.php?info=<?php echo $row['id'];?>">WYBIERZ</a></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
    <?php } ?>
</br>
</div>
<nav>
<a href="home.php">POWRÓT DO GŁÓWNEJ</a>
<a href="dodajUzytkownika.php">DODAJ PODOPIECZNEGO</a>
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