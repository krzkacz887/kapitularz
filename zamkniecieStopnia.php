<?php
session_start();
include "db_conn.php";
if(isset($_SESSION['id']) && isset($_SESSION['username']) && isset($_SESSION['name']) && $_SESSION['typ']=='adm'){

switch($_SESSION['stopien1']){
    case 'mlodzik':
        $nowySt = 'wywiadowca';
    break;
    case 'wywiadowca':
        $nowySt = 'cwik';
    break;
    case 'cwik':
        $nowySt = 'harcerz orli';
    break;
    case 'harcerz orli':
        $nowySt = 'harcerz rzeczpospolitej';
    break;
}
$sql = "UPDATE uzytkownik
                SET stopien = '$nowySt'
                WHERE id = '" . $_SESSION['id1'] . "';";
    $result = mysqli_query($conn,$sql);
$sql2 = "DELETE from  osoba_zadania
    WHERE id_os = '" . $_SESSION['id1'] . "'   ;";
$result2 = mysqli_query($conn,$sql2);

?>
<!DOCTYPE html>
<html>
<head>
    <title>ZAMKNIĘCIE STOPNIA</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<h2>Zamknięto stopień <?php echo $_SESSION['stopien1'];  ?> <?php echo $_SESSION['name1'];  if($_SESSION['stopien1']!='harcerz rzeczpospolitej'){?>, otworzono stopien <?php echo $nowySt; } ?></h2>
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