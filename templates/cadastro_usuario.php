<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuários</title>
</head>
<body>
    <h1>Cadastro de Usuários</h1>
    <form action="../model/cadastro_usuario.php" method="POST">    
        <div>
            <label for="cpf">CPF</label>
            <input type="text" name="cpf" id="cpf">
        </div>
        <div>
            <label for="email">Email</label>
            <input type="text" name="email" id="email">
        </div>
        <div>
            <label for="senha">Senha</label>
            <input type="password" name="senha" id="senha">
        </div>
        <div>
            <label for="telefone">Telefone</label>
            <input type="text" name="telefone" id="telefone">
        </div>
        <div>
            <label for="nome">Nome</label>
            <input type="text" name="nome" id="nome">
        </div>
        <div>
            <label for="sobrenome">Sobrenome</label>
            <input type="text" name="sobrenome" id="sobrenome">
        </div>
        
        <div>
            <label for="meta">Meta financeira</label>
            <input type="number" name="meta" id="meta">
        </div>
        <div>
            <label for="acesso">Escolha uma nível de acesso:</label>
            <select id="acesso" name="acesso">
            <option value="1">Usuário</option>
            <option value="2">Gerente</option>
            </select>
        </div>
        <div>
            <input type="reset" value="Limpar">
            <input type="submit" value="Entrar">
        </div>
    </form>
</body>
</html>