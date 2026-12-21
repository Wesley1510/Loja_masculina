<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cadastro.php');
    exit;
}

$nome = trim($_POST['nome'] ?? '');
$tipo = trim($_POST['tipo'] ?? '');
$tamanho = trim($_POST['tamanho'] ?? '');
$cor = trim($_POST['cor'] ?? '');
$precoTexto = trim($_POST['preco'] ?? '');
$quantidadeTexto = trim($_POST['quantidade'] ?? '');

$_SESSION['dados'] = [
    'nome' => $nome,
    'tipo' => $tipo,
    'tamanho' => $tamanho,
    'cor' => $cor,
    'preco' => $precoTexto,
    'quantidade' => $quantidadeTexto
];

if ($nome === '' || $tipo === '' || $tamanho === '' || $cor === '' ||
    $precoTexto === '' || $quantidadeTexto === '') {
    $_SESSION['erro'] = 'Preencha todos os campos obrigatórios.';
    header('Location: cadastro.php');
    exit;
}

if (!in_array($tipo, ['Camisa', 'Bermuda'], true)) {
    $_SESSION['erro'] = 'Tipo inválido. Escolha Camisa ou Bermuda.';
    header('Location: cadastro.php');
    exit;
}

if (!is_numeric($precoTexto) || (float)$precoTexto < 0) {
    $_SESSION['erro'] = 'O preço deve ser um número igual ou maior que zero.';
    header('Location: cadastro.php');
    exit;
}

if (filter_var($quantidadeTexto, FILTER_VALIDATE_INT) === false || (int)$quantidadeTexto < 0) {
    $_SESSION['erro'] = 'A quantidade deve ser um número inteiro igual ou maior que zero.';
    header('Location: cadastro.php');
    exit;
}

require_once 'conexao.php';

$sql = "INSERT INTO produtos (nome, tipo, tamanho, cor, preco, quantidade)
        VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    $_SESSION['erro'] = 'Não foi possível preparar o cadastro.';
    unset($_SESSION['dados']);
    header('Location: cadastro.php');
    exit;
}

$preco = (float)$precoTexto;
$quantidade = (int)$quantidadeTexto;
$stmt->bind_param('ssssdi', $nome, $tipo, $tamanho, $cor, $preco, $quantidade);

if ($stmt->execute()) {
    $_SESSION['mensagem'] = 'Produto cadastrado com sucesso!';
    $_SESSION['tipo_mensagem'] = 'sucesso';
    unset($_SESSION['dados']);
    $stmt->close();
    $conn->close();
    header('Location: index.php');
    exit;
}

$_SESSION['erro'] = 'Erro ao cadastrar o produto. Verifique a conexão com o banco de dados.';
$stmt->close();
$conn->close();
header('Location: cadastro.php');
exit;
