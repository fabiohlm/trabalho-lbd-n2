<?php
require_once "../config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = $_POST["usuario"] ?? '';
    $senha = $_POST["senha"] ?? '';

    $pdo = conectarBanco("root", "1234");

    $stmt = $pdo->prepare("SELECT email, senha, id FROM usuarios WHERE email = :email");
    $stmt->execute([':email' => $usuario]);

    if ($stmt->rowCount() === 1) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user['senha'] == $senha) {
            session_start();
            $_SESSION['usuario'] = $user['email'];
            $_SESSION['senha'] = $user['senha'];
            $_SESSION['id'] = $user['id'];

            // Buscar nível de acesso
            $stmtAcesso = $pdo->prepare("SELECT grupo_usuario FROM grupos_usuarios WHERE id_usuario = :id");
            $stmtAcesso->execute([':id' => $user['id']]);

            if ($stmtAcesso->rowCount() === 1) {
                $acesso = $stmtAcesso->fetchColumn();
                $_SESSION['acesso'] = $acesso;
            } else {
                $_SESSION['acesso'] = 1; 
            }

            header("Location: ../templates/menu.php");
            exit;
        } else {
            echo "Senha incorreta.";
        }
    } else {
        echo "Usuário não encontrado.";
    }
}
?>