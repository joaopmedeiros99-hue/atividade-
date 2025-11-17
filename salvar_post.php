<?php
// ==============================================================================
// 1. CONFIGURAÇÃO BÁSICA E VARIÁVEIS
// ==============================================================================

// Define o cabeçalho HTTP para que o navegador saiba que a resposta é JSON.
header('Content-Type: application/json');

// Define o nome do "banco de dados" que é o nosso arquivo JSON.
// Este é o arquivo que o PHP vai ler e escrever.
$data_file = 'posts.json';

// ==============================================================================
// 2. FUNÇÃO DE AUXILIAR (LEITURA)
// ==============================================================================

// Esta função é responsável por carregar o conteúdo atual do arquivo JSON.
function load_posts($file) {
    // Verifica se o arquivo existe E se ele não está vazio.
    if (file_exists($file) && filesize($file) > 0) {
        // LÊ o conteúdo bruto (o texto JSON) do arquivo.
        $json_data = file_get_contents($file);
        
        // Converte a string JSON lida em um array associativo do PHP (o "true").
        // O "?: []" garante que, se a decodificação falhar, ele retorna um array vazio.
        return json_decode($json_data, true) ?: [];
    }
    // Retorna um array vazio se o arquivo não existir ou estiver vazio.
    return [];
}

// ==============================================================================
// 3. PROCESSAMENTO DA REQUISIÇÃO (SALVAMENTO)
// ==============================================================================

// Verifica se o método de requisição usado pelo JavaScript foi o POST (envio de dados).
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Pega o conteúdo do post enviado pelo formulário (via variável $_POST).
    $conteudo = trim($_POST['conteudo'] ?? '');
    
    // Simula a obtenção do ID e nome do usuário.
    // Em um sistema real, isso viria da sessão de login.
    $user_id = (int)($_POST['user_id'] ?? 0); 
    $nome_usuario = 'JOAO PEDRO ' . rand(100, 999); // Nome aleatório para simulação

    // Validação: Se o campo de conteúdo estiver vazio, retorna um erro.
    if (empty($conteudo)) {
        echo json_encode(['success' => false, 'message' => 'O conteúdo do post não pode estar vazio.']);
        exit();
    }

    // AQUI ESTÁ A PRIMEIRA PARTE DA "CONEXÃO" (LEITURA):
    // 1. Carrega os posts existentes usando a função que criamos acima.
    $posts = load_posts($data_file);

    // 2. Cria a estrutura de dados (array) para o novo post.
    $novo_post = [
        'user_id' => $user_id,
        'nome_usuario' => $nome_usuario,
        // Limpa o conteúdo (sanitização) para evitar problemas de segurança (XSS).
        'conteudo' => htmlspecialchars($conteudo, ENT_QUOTES, 'UTF-8'), 
        'data_criacao' => date('c') // Adiciona a data/hora atual no formato padrão ISO.
    ];

    // 3. Adiciona o novo post ao *início* do array de posts (unshift).
    // Isso garante que os posts mais novos apareçam primeiro no feed.
    array_unshift($posts, $novo_post);

    // AQUI ESTÁ A SEGUNDA PARTE DA "CONEXÃO" (ESCRITA):
    // 4. Converte todo o array de posts de volta para uma string JSON.
    // O JSON_PRETTY_PRINT apenas formata o arquivo para que você possa ler facilmente.
    $json_to_save = json_encode($posts, JSON_PRETTY_PRINT);
    
    // 5. ESCREVE a string JSON no arquivo 'posts.json'.
    // Esta é a operação crítica de salvamento.
    $result = file_put_contents($data_file, $json_to_save);

    // 6. Verifica se a escrita foi bem-sucedida e retorna o resultado para o JavaScript.
    if ($result !== false) {
        echo json_encode(['success' => true, 'message' => 'Postagem salva com sucesso.']);
    } else {
        // Mensagem de erro se a escrita falhar (geralmente problema de permissão).
        echo json_encode(['success' => false, 'message' => 'Erro ao salvar o arquivo de dados. Verifique as permissões de escrita do posts.json.']);
    }

} else {
    // Se a requisição não for POST, informa que o método é inválido.
    echo json_encode(['success' => false, 'message' => 'Método de requisição inválido.']);
}
?>