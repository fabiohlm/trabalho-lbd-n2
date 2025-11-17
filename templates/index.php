<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>
    <form action="../model/auth.php" method="post">
    <div>
        <label for="usuario">Usuario:</label>
        <input type="text" name="usuario" id="usuario">
    </div>
    <div>
        <label for="senha">Senha:</label>
        <input type="password" name="senha" id="senha">
    </div>
    <div>
        <input type="submit" value="Entrar">
        <input type="reset" value="Limpar">
    </div>
    </form>
</body>
</html>