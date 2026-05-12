<?php
session_start();
include "db_conn.php";
if (isset($_POST['username']) && isset($_POST['password'])) {
    function validate($data){
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
    $login = validate($_POST['username']);
    $pass = validate($_POST['password']);
    if(empty($login)){
        header("Location: logowanie.php?error=brak nazwy uzytkownika");
        exit();
    }
    if(empty($pass)){
        header("Location: logowanie.php?error=brak hasla");
        exit();
    }
    $sql = "SELECT * FROM uzytkownik WHERE username='$login' AND password='$pass'";
    $result = mysqli_query($conn,$sql);

    if (mysqli_num_rows($result)===1){  ##uzytkownik 
        $row = mysqli_fetch_assoc($result);
        if ($row['username']===$login && $row['password']===$pass){
            $_SESSION['username'] = $row['username'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['id'] = $row['id'];
            $_SESSION['stopien'] = $row['stopien'];
            $_SESSION['id_admina'] = $row['id_admina'];
            $_SESSION['typ'] = 'user';
            header("Location: home.php");
            exit();
        }
    }
    else {

    $sql = "SELECT * FROM adm WHERE username='$login' AND password='$pass'";
    $result = mysqli_query($conn,$sql);

    if (mysqli_num_rows($result)===1){  ##admin
        $row = mysqli_fetch_assoc($result);
        if ($row['username']===$login && $row['password']===$pass){
            $_SESSION['username'] = $row['username'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['id'] = $row['id'];
            $_SESSION['typ'] = 'adm';
            header("Location: home.php");
            exit();
        }
    }

        header("Location: logowanie.php?error=zla nazwa lub haslo");
    exit();
    }
}
else {
    header("Location: logowanie.php");
    exit();
}