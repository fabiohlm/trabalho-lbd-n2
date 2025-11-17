<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Transação</title>
</head>
<body>

    <h1>Cadastrar Transação</h1>

    <form action="../model/cadastro_transacoes.php" method="POST">
        <div>
            <label for="nome">Nome da Transação:</label>
        <input type="text" id="nome" name="nome" required>
        </div>

        <div>
            <label for="valor">Valor (R$):</label>
        <input type="number" id="valor" name="valor" step="0.01" required>
        </div>

        <div>
            <label for="tipo">Tipo:</label>
        <select id="tipo" name="tipo" required>
            <option value="">Selecione...</option>
            <option value="1">Entrada</option>
            <option value="2">Saída</option>
        </select>
        </div>
        
        <div>
            <label for="data">Data:</label>
            <input type="date" id="data" name="data" required>
        </div>
        <div>
            <button type="submit">Salvar Transação</button>
        </div>
        
    </form>

    <br>
    <a href="menu.php">Voltar</a>

</body>
</html>
