<?php
require_once "../config/conexao.php";

if (!isset($_POST['nome'], $_POST['valor'], $_POST['tipo'], $_POST['data'])) {
    die("Dados incompletos.");
}

$nome  = $_POST['nome'];
$valor = $_POST['valor'];
$tipo  = $_POST['tipo'];
$data  = $_POST['data'];

try {
    $pdo = conectarBanco("dev1", "1234");

    $sql = "INSERT INTO Transacao (nome, valor, tipo, data)
            VALUES (:nome, :valor, :tipo, :data)";

    $stmt = $pdo->prepare($sql);

    $stmt->bindValue(":nome", $nome);
    $stmt->bindValue(":valor", $valor);
    $stmt->bindValue(":tipo", $tipo, PDO::PARAM_INT);
    $stmt->bindValue(":data", $data);

    if ($stmt->execute()) {
        echo "<h2>Transação salva com sucesso!</h2>";
    } else {
        echo "<h2>Erro ao salvar a transação.</h2>";
    }

    echo '<br><a href="../templates/menu.php">Voltar</a>';

} catch (PDOException $e) {
    die("Erro: " . $e->getMessage());
}
?>
