<?php
session_start();
include "db_conn.php";
if(isset($_SESSION['id']) && isset($_SESSION['username']) && isset($_SESSION['name']) && $_SESSION['typ']=='adm'){
    if(isset($_GET['info'])){
        if($_GET['info']!='inne'){
        $usId = $_GET['info'];
        $usId = (int)$usId;
        $sql = "SELECT * FROM uzytkownik WHERE id='$usId'";
        $result = mysqli_query($conn,$sql);
        $row = mysqli_fetch_assoc($result);
        $_SESSION['username1'] = $row['username'];
        $_SESSION['name1'] = $row['name'];
        $_SESSION['id1'] = $row['id'];
        $_SESSION['stopien1'] = $row['stopien'];
        }
    
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>PODGLĄD PODOPIECZNYCH</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<h2>karta z zadaniami na stopień <?php echo $_SESSION['stopien1'];  ?> <?php echo $_SESSION['name1'];  ?></h2>
<div class="tekstG">
    <?php
    $sqlZad = "SELECT * FROM zadania INNER JOIN osoba_zadania ON zadania.id_zad = osoba_zadania.id_zad 
    WHERE id_os = '" . $_SESSION['id1'] . "'";
    $result = mysqli_query($conn,$sqlZad);
    ?>
<?php 
$ile_zalicznonych=0;
if(mysqli_num_rows($result)>0){ 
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
            <?php 
            
            if(mysqli_num_rows($result)>0){
            for($i=1;$i<=mysqli_num_rows($result);$i++){
                $row = mysqli_fetch_assoc($result); ?>
            <tr>
            <td><?php echo($i); ?> </td>
                <td><?php echo($row['kategoria']); ?> </td>
                <td><?php echo($row['opis']); ?></td>
                <td><?php if($row['stan']==1){
                    $ile_zalicznonych+=1;
                    echo('ZALICZONE');
                }
                else{ ?>
                    <a href="zaliczZad.php?info=<?php echo $row['id_rel'];?>">ZALICZ</a>
                <?php
                } 
                ?></td>
            </tr>
            <?php }}
            ?>
        </tbody>
    </table>
    <?php } ?>
</br>
<a href="dajNoweZadanie.php">DODAJ NOWE ZADANIE</a>
<a href="dajZadanie.php">DODAJ ZADANIE Z BAZY</a>
<?php if($ile_zalicznonych==mysqli_num_rows($result) && $ile_zalicznonych>0){ ?>
<a href="zamkniecieStopnia.php">ZAMKNIJ STOPIEŃ</a>
<?php } ?>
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