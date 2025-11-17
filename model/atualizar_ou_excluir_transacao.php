<?php
require_once "../config/conexao.php";

// Verifica se foi enviado corretamente
if (!isset($_POST['acao'], $_POST['id_transacao'])) {
    die("Requisição inválida.");
}

$acao = $_POST['acao'];
$id   = (int) $_POST['id_transacao']; 

try {
    $pdo = conectarBanco("dev1", "1234");

    // --- EXCLUIR ---
    if ($acao === "Excluir") {

        $sql = "DELETE FROM Transacao WHERE id_transacao = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            echo "<h2>Transação ID $id excluída com sucesso!</h2>";
            echo '<a href="../templates/menu.php">Voltar</a>';
        } else {
            echo "<h2>Erro ao excluir a transação.</h2>";
        }

        exit;
    }

    // --- ATUALIZAR ---
    if ($acao === "Atualizar") {
        header("Location: editar_transacao.php?id=" . $id);
        exit;
    }

} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage();
    exit;
}
?>
