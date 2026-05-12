<?php
session_start();
include "db_conn.php";
if(isset($_SESSION['id']) && isset($_SESSION['username']) && isset($_SESSION['name']) && $_SESSION['typ']=='adm'){
    if(isset($_GET)){
        $sql1 = "SELECT MAX(id_rel) as max_id FROM osoba_zadania;";
        $res = mysqli_query($conn,$sql1);
        $tab = mysqli_fetch_assoc($res);
        $maksId = $tab['max_id']+1;
        $ZadId = $_GET['info'];
        $ZadId = (int)$ZadId;
        $sql = "INSERT INTO osoba_zadania(id_rel,id_os,id_zad,stan) 
                VALUES('$maksId','" . $_SESSION['id1'] . "','$ZadId',0)";
        $result = mysqli_query($conn,$sql);
    }
    header("Location: edycjaStopnia.php");
}
else{
    header("Location: logowanie.php");
    exit();
}
?>