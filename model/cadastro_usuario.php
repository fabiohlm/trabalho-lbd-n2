<?php
require_once "../config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'] ?? '';
    $sobrenome = $_POST['sobrenome'] ?? '';
    $cpf = $_POST['cpf'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';
    $meta = $_POST['meta'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $acesso = $_POST['acesso'] ?? '';

    try {
        $pdo = conectarBanco("dev1", "1234");

        $stmt = $pdo->prepare("INSERT INTO usuarios (nome, sobrenome, cpf, email, senha, meta_financeira, telefone) 
                               VALUES (:nome, :sobrenome, :cpf, :email, :senha, :meta, :telefone)");
        $stmt->execute([
            ':nome' => $nome,
            ':sobrenome' => $sobrenome,
            ':cpf' => $cpf,
            ':email' => $email,
            ':senha' => $senha,
            ':meta' => $meta,
            ':telefone' => $telefone
        ]);

        $idUsuario = $pdo->lastInsertId();

        $stmtGrupo = $pdo->prepare("INSERT INTO grupos_usuarios (id_usuario, grupo_usuario) 
                                    VALUES (:id_usuario, :acesso)");
        $stmtGrupo->execute([
            ':id_usuario' => $idUsuario,
            ':acesso' => $acesso
        ]);

        echo "Usuário e grupos criados com sucesso!";
        header("Location: ../templates/menu.php");
        exit;
    } catch (PDOException $e) {
        echo "Erro: " . $e->getMessage();
    }
}
?>