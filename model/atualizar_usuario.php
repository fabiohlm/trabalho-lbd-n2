<?php
require_once "../config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST['id'] ?? '';
    $nome = $_POST['nome'] ?? '';
    $sobrenome = $_POST['sobrenome'] ?? '';
    $cpf = $_POST['cpf'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';
    $meta = $_POST['meta'] ?? '';
    $telefone = $_POST['telefone'] ?? '';

    if (empty($id)) {
        echo "ID do usuário não informado.";
        exit;
    }

    try {
        $pdo = conectarBanco("dev1", "1234");

        $stmt = $pdo->prepare("UPDATE usuarios 
                               SET nome = :nome,
                                   sobrenome = :sobrenome,
                                   cpf = :cpf,
                                   email = :email,
                                   senha = :senha,
                                   meta_financeira = :meta,
                                   telefone = :telefone
                               WHERE id = :id");

        $stmt->execute([
            ':id' => $id,
            ':nome' => $nome,
            ':sobrenome' => $sobrenome,
            ':cpf' => $cpf,
            ':email' => $email,
            ':senha' => $senha,
            ':meta' => $meta,
            ':telefone' => $telefone
        ]);

        echo "Informações do usuário atualizadas com sucesso!";
    } catch (PDOException $e) {
        echo "Erro ao atualizar: " . $e->getMessage();
    }
}
?>