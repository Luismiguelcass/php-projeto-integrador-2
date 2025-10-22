<?php include('includes/header.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login - UnifioVendas</title>
    <link rel="stylesheet" href="css/default.css">
</head>
<body>
    <h1>Login</h1>
    <form method="post" action="">
        <label>Email:</label><br>
        <input type="text" name="email"><br><br>

        <label>Senha:</label><br>
        <input type="password" name="senha"><br><br>

        <input type="submit" value="Entrar">
    </form>

    <?php
        if($_POST){
            echo "<p style='color:green;'>Login realizado com sucesso! Boas compras!</p>";
        }
    ?>
</body>

<footer>
    <?php include('includes/footer.php') ?>
</footer>
</html>