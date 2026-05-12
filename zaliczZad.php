<?php
session_start();
include "db_conn.php";
if(isset($_SESSION['id']) && isset($_SESSION['username']) && isset($_SESSION['name']) && $_SESSION['typ']=='adm'){
    if(isset($_GET)){
        $ZadId = $_GET['info'];
        $ZadId = (int)$ZadId;
        $sql = "UPDATE osoba_zadania
                SET stan = 1
                WHERE id_rel = '$ZadId';";
        $result = mysqli_query($conn,$sql);
        //echo "dziala";
    }
    header("Location: edycjaStopnia.php?info=inne");
}
else{
    header("Location: logowanie.php");
    exit();
}
?>