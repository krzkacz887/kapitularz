<?php
session_start();
include "db_conn.php";
if (isset($_POST['imie']) && isset($_POST['login']) && isset($_POST['haslo'])) {
    function validate($data){
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
    $imie = validate($_POST['imie']);
    $login = validate($_POST['login']);
    $stopien = validate($_POST['stopien']);
    $haslo = validate($_POST['haslo']);
    $sql = "SELECT * FROM uzytkownik WHERE username='$login'";
    $result = mysqli_query($conn,$sql);
    if(mysqli_num_rows($result)>0){
        header("Location: dodajUzytkownika.php?error=login już zajęty");
        exit();
    }
    $sql2 = " SELECT COUNT(*) AS zlicz FROM uzytkownik";
    $result2 = mysqli_query($conn,$sql2);
    $row = mysqli_fetch_assoc($result2);
    $suma = $row['zlicz']+1;
    $sql = "INSERT INTO uzytkownik(id,username,password,name,stopien,id_admina) 
    VALUES('$suma','$login','$haslo','$imie','$stopien','" . $_SESSION['id'] . "')";

    mysqli_query($conn,$sql);
    mysqli_close($conn);
    header("Location: dodajUzytkownika.php?message=dodano uzytkownika");
    exit();
}
else {
    header("Location: logowanie.php?message=wywala");
    exit();
}