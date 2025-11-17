<?php
require_once "../config/conexao.php";

// Verifica se o ID foi passado
if (!isset($_GET['id'])) {
    die("ID da transação não informado.");
}

$id = (int) $_GET['id'];

try {
    $pdo = conectarBanco("dev1", "1234");

    // Busca os dados da transação
    $sql = "SELECT * FROM Transacao WHERE id_transacao = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(":id", $id, PDO::PARAM_INT);
    $stmt->execute();

    $transacao = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$transacao) {
        die("Transação não encontrada.");
    }

} catch (PDOException $e) {
    die("Erro ao buscar transação: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Transação</title>
</head>
<body>

    <h1>Editar Transação ID <?= htmlspecialchars($transacao['id_transacao']) ?></h1>

    <form action="salvar_edicao_transacao.php" method="POST">
        <input type="hidden" name="id_transacao" value="<?= htmlspecialchars($transacao['id_transacao']) ?>">

        <div>
            <label for="nome">Nome da Transação:</label>
            <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($transacao['nome']) ?>" required>
        </div>

        <div>
            <label for="valor">Valor (R$):</label>
            <input type="number" id="valor" name="valor" step="0.01" value="<?= htmlspecialchars($transacao['valor']) ?>" required>
        </div>
        <div>
            <label for="tipo">Tipo:</label>
            <select id="tipo" name="tipo" required>
                <option value="1" <?= $transacao['tipo'] == 1 ? "selected" : "" ?>>Entrada</option>
                <option value="2" <?= $transacao['tipo'] == 2 ? "selected" : "" ?>>Saída</option>
            </select>
        </div>
        
        <div>
             <label for="data">Data:</label>
             <input type="date" id="data" name="data" value="<?= htmlspecialchars($transacao['data']) ?>" required>
        </div>
       
        <div>
            <button type="submit">Salvar Alterações</button>
        </div>
        
    </form>

    <br>
    <a href="listar_transacoes.php">Voltar</a>

</body>
</html>
