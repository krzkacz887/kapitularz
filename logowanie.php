<!DOCTYPE html>
<html>
<head>
    <title>LOGOWANIE</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<header>
  <h1 class="typewriter">Kapitularz</h1>
</header>

<br>
    <form action="login.php" method="post">
        <h1>logowanie</h1>
        <?php if(isset($_GET['error'])) { ?>
            <p class="error"><?php echo $_GET['error']; ?> </p>
        <?php } ?>  
        <label>nazwa</label>
        <input type="text" name="username" placeholder="nazwa uzytkownika">
        <br>
        <label>haslo</label>
        <input type="password" name="password" placeholder="haslo">
        <br>
        <button type="submit">ZALOGUJ</button>
    </form>
</body>
</html>