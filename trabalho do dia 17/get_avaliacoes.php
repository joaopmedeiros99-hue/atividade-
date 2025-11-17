<?php
// Define que a resposta será em formato JSON
header('Content-Type: application/json');

// Permite acesso de qualquer origem (necessário para testes locais com JS)
header('Access-Control-Allow-Origin: *');

// Inclui o arquivo de conexão
include 'db_connection.php'; 

// Query SQL para buscar as avaliações mais recentes
$sql = "SELECT nota, comentario, avaliador_nome, data_avaliacao FROM avaliacoes ORDER BY data_avaliacao DESC LIMIT 10";

$result = $conn->query($sql);

$avaliacoes = [];
if ($result && $result->num_rows > 0) {
    // Itera sobre os resultados e adiciona ao array
    while($row = $result->fetch_assoc()) {
        $avaliacoes[] = $row;
    }
}

// Retorna o array codificado em JSON
echo json_encode($avaliacoes);

$conn->close();
?>