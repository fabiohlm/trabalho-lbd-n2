<?php
require_once "../config/conexao.php";

if (!isset($_POST['id'])) {
    die("Requisição inválida.");
}

$id = (int) $_POST['id'];
$nome = $_POST['nome'];
$sobrenome = $_POST['sobrenome'];
$cpf = $_POST['cpf'];
$email = $_POST['email'];
$meta = $_POST['meta_financeira'];
$telefone = $_POST['telefone'];

try {
    $pdo = conectarBanco("dev1", "1234");

    $sql = "UPDATE usuarios
            SET nome = :nome,
                sobrenome = :sobrenome,
                cpf = :cpf,
                email = :email,
                meta_financeira = :meta,
                telefone = :telefone
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->bindValue(":id", $id, PDO::PARAM_INT);
    $stmt->bindValue(":nome", $nome);
    $stmt->bindValue(":sobrenome", $sobrenome);
    $stmt->bindValue(":cpf", $cpf);
    $stmt->bindValue(":email", $email);
    $stmt->bindValue(":meta", $meta);
    $stmt->bindValue(":telefone", $telefone);

    if ($stmt->execute()) {
        echo "<h2>Dados atualizados com sucesso!</h2>";
        echo '<a href="../templates/menu.php">Voltar</a>';
    } else {
        echo "<h2>Erro ao atualizar.</h2>";
    }

} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage();
}
?>
