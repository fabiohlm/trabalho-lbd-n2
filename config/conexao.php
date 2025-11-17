<?php
function conectarBanco($usuario,$senha) {
    $host= "localhost"; 
    $port= "3306"; 
    $dbname="db_trabalho_lbd"; 

    try {
        $conn = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $usuario, $senha);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    } catch (PDOException $e) {
        echo "Erro na conexão: " . $e->getMessage();
        return null;
    }
}
?>