<?php
// Arquivo: processar.php
// Processamento do formulário de cadastro de usuário

// Configurações de segurança
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Verificar se a requisição é POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Método não permitido. Use POST.'
    ]);
    exit;
}

// Função para sanitizar dados
function sanitizar($dado) {
    return htmlspecialchars(strip_tags(trim($dado)), ENT_QUOTES, 'UTF-8');
}

// Função para validar email
function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Capturar dados do formulário
$nome = isset($_POST['nome']) ? sanitizar($_POST['nome']) : '';
$email = isset($_POST['email']) ? sanitizar($_POST['email']) : '';
$senha = isset($_POST['senha']) ? $_POST['senha'] : '';

// Array para armazenar erros
$erros = [];

// Validações
if (empty($nome)) {
    $erros[] = 'Nome é obrigatório';
} elseif (strlen($nome) < 2) {
    $erros[] = 'Nome deve ter pelo menos 2 caracteres';
}

if (empty($email)) {
    $erros[] = 'E-mail é obrigatório';
} elseif (!validarEmail($email)) {
    $erros[] = 'E-mail inválido';
}

if (empty($senha)) {
    $erros[] = 'Senha é obrigatória';
} elseif (strlen($senha) < 6) {
    $erros[] = 'Senha deve ter pelo menos 6 caracteres';
}

// Se houver erros, retornar erro
if (!empty($erros)) {
    http_response_code(400);
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Dados inválidos',
        'erros' => $erros
    ]);
    exit;
}

// Processar dados (aqui você pode salvar no banco de dados)
try {
    // Hash da senha para segurança
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
    
    // Dados do usuário processados
    $usuario = [
        'nome' => $nome,
        'email' => $email,
        'senha_hash' => $senhaHash,
        'data_cadastro' => date('Y-m-d H:i:s'),
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'Desconhecido'
    ];
    
    // Aqui você salvaria no banco de dados
    // Exemplo: salvarUsuarioNoBanco($usuario);
    
    // Log do cadastro (opcional)
    $logEntry = date('Y-m-d H:i:s') . " - Novo usuário cadastrado: {$nome} ({$email})\n";
    file_put_contents('cadastros.log', $logEntry, FILE_APPEND | LOCK_EX);
    
    // Resposta de sucesso
    echo json_encode([
        'sucesso' => true,
        'mensagem' => 'Usuário cadastrado com sucesso!',
        'dados' => [
            'nome' => $nome,
            'email' => $email,
            'data_cadastro' => $usuario['data_cadastro']
        ]
    ]);
    
} catch (Exception $e) {
    // Log do erro
    error_log("Erro no cadastro: " . $e->getMessage());
    
    http_response_code(500);
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Erro interno do servidor. Tente novamente.'
    ]);
}

// Função exemplo para salvar no banco (não implementada)
function salvarUsuarioNoBanco($usuario) {
    /*
    // Exemplo de conexão com MySQL
    $pdo = new PDO('mysql:host=localhost;dbname=seu_banco', $username, $password);
    
    $sql = "INSERT INTO usuarios (nome, email, senha_hash, data_cadastro) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    return $stmt->execute([
        $usuario['nome'],
        $usuario['email'],
        $usuario['senha_hash'],
        $usuario['data_cadastro']
    ]);
    */
    
    // Por enquanto, apenas simula o salvamento
    return true;
}

?>

<!-- 
Para usar este arquivo PHP:

1. Instale um servidor local como XAMPP, WAMP ou MAMP
2. Coloque este arquivo na pasta do servidor (htdocs no XAMPP)
3. Modifique o formulário HTML para enviar dados via AJAX para este arquivo
4. Configure um banco de dados se necessário

Exemplo de uso com JavaScript (AJAX):

fetch('processar.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
    },
    body: new URLSearchParams({
        nome: nome,
        email: email,
        senha: senha
    })
})
.then(response => response.json())
.then(data => {
    if (data.sucesso) {
        alert('Cadastro realizado com sucesso!');
    } else {
        alert('Erro: ' + data.mensagem);
    }
})
.catch(error => {
    console.error('Erro:', error);
    alert('Erro de conexão');
});
-->