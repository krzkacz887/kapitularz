<?php
session_start();
include "db_conn.php";
if (isset($_POST['opis'])) {
    function validate($data){
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
    $kategoria = validate($_POST['kategoria']);
    $opis = validate($_POST['opis']);
    $stopien = validate($_POST['stopien']);
    $sql = "SELECT * FROM zadania WHERE opis='$opis'";
    $result = mysqli_query($conn,$sql);
    if(mysqli_num_rows($result)>0){
        header("Location: noweZadanie.php?error=zadanie już istnieje");
        exit();
    }
    $sql2 = " SELECT COUNT(*) AS zlicz FROM zadania";
    $result2 = mysqli_query($conn,$sql2);
    $row = mysqli_fetch_assoc($result2);
    $suma = $row['zlicz']+1;
    $sql = "INSERT INTO zadania(id_zad,kategoria,opis,jaki_stopien) 
    VALUES('$suma','$kategoria','$opis','$stopien')";
    $result = mysqli_query($conn,$sql);

    mysqli_query($conn,$sql);
    mysqli_close($conn);
    header("Location: dajZadanieF.php?info=$suma");
    exit();
}
else {
    header("Location: logowanie.php");
    exit();
}