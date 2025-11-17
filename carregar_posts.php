<?php
// ==============================================================================
// 1. CONFIGURAÇÃO BÁSICA
// ==============================================================================

// Define o cabeçalho HTTP para que o JavaScript saiba que a resposta é um JSON
// (formato de dados que ele consegue entender facilmente).
header('Content-Type: application/json');

// Define o nome do arquivo de onde vamos ler os posts.
$data_file = 'posts.json';

// ==============================================================================
// 2. LEITURA DOS DADOS
// ==============================================================================

// Verifica se o arquivo 'posts.json' existe E se ele contém algum dado (não está vazio).
if (file_exists($data_file) && filesize($data_file) > 0) {
    
    // AQUI ESTÁ A CHAVE DA LEITURA:
    // A função 'file_get_contents' LÊ todo o conteúdo do arquivo
    // e armazena o texto JSON na variável $json_data.
    $json_data = file_get_contents($data_file);
    
    // Devolve o conteúdo lido (o JSON) diretamente como resposta.
    // O JavaScript no comunidade.html recebe este JSON e exibe os posts.
    echo $json_data;
} else {
    // Se o arquivo não existir ou estiver vazio,
    // retornamos um array JSON vazio para o JavaScript ([])
    // para que ele saiba que não há posts a serem exibidos.
    echo json_encode([]);
}
?>