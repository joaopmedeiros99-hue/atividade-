<?php
// Configurações do seu banco de dados (geralmente padrão no XAMPP)
$servername = "localhost";
$username = "root";       // Usuário padrão do XAMPP
$password = "";           // Senha padrão do XAMPP
$dbname = "projeto_reputacao"; // Nome que você criou no Passo 2.2

// Cria a conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Checa a conexão
if ($conn->connect_error) {
    // Se a conexão falhar, interrompe o script e mostra o erro.
    die("Conexão falhou: " . $conn->connect_error);
}
?>