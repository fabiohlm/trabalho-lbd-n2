<?php
require_once "../config/conexao.php";

// Verifica se todos os dados foram enviados
if (!isset($_POST['id_transacao'], $_POST['nome'], $_POST['valor'], $_POST['tipo'], $_POST['data'])) {
    die("Dados incompletos.");
}

$id     = (int) $_POST['id_transacao'];
$nome   = trim($_POST['nome']);
$valor  = $_POST['valor'];
$tipo   = (int) $_POST['tipo'];
$data   = $_POST['data'];

try {
    $pdo = conectarBanco("dev1", "1234");

    // Atualiza a transação
    $sql = "UPDATE Transacao 
            SET nome = :nome, valor = :valor, tipo = :tipo, data = :data
            WHERE id_transacao = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(":nome", $nome);
    $stmt->bindValue(":valor", $valor);
    $stmt->bindValue(":tipo", $tipo, PDO::PARAM_INT);
    $stmt->bindValue(":data", $data);
    $stmt->bindValue(":id", $id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        echo "<h2>Transação ID $id atualizada com sucesso!</h2>";
        echo '<a href="../templates/lista_transacoes.php">Voltar para lista</a>';
    } else {
        echo "<h2>Erro ao atualizar a transação.</h2>";
        echo '<a href="editar_transacao.php?id=' . $id . '">Voltar para edição</a>';
    }

} catch (PDOException $e) {
    die("Erro ao atualizar transação: " . $e->getMessage());
}
?>
