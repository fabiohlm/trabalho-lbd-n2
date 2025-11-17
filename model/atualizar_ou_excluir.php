<?php
require_once "../config/conexao.php";

if (!isset($_POST['acao'], $_POST['id'])) {
    die("Requisição inválida.");
}

$acao = $_POST['acao'];
$id   = (int) $_POST['id']; 

try {
    $pdo = conectarBanco("dev1", "1234");

    if ($acao === "Excluir") {
        $sql = "DELETE FROM usuarios WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            echo "<h2>Usuário ID $id excluído com sucesso!</h2>";
            echo '<a href="../templates/menu.php">Voltar</a>';
        } else {
            echo "<h2>Erro ao excluir o usuário.</h2>";
        }

        exit;
    }

    if ($acao === "Atualizar") {
        header("Location: ../templates/editar_usuario.php?id=" . $id);
        exit;
    }

} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage();
    exit;
}
?>