<?php include('includes/header.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cadastro - UnifioVendas</title>
    <link rel="stylesheet" href="css/default.css">
</head>
<body>
    <h1>Cadastro</h1>
    <form method="post" action="">
        <label>Nome:</label><br>
        <input type="text" name="nome"><br><br>

        <label>Email:</label><br>
        <input type="text" name="email"><br><br>

        <label>Senha:</label><br>
        <input type="password" name="senha"><br><br>

        <input type="submit" value="Cadastrar Vendedor">
        <input type="submit" value="Cadastrar Comprador">
    </form>

    <?php
        if($_POST){
            echo "<p style='color:blue;'>Cadastro realizado com sucesso!</p>";
        }
    ?>
</body>

<footer>
    <?php include('includes/footer.php') ?>
</footer>
</html>