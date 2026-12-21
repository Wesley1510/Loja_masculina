<?php
session_start();
$mensagem = $_SESSION['mensagem'] ?? '';
$tipoMensagem = $_SESSION['tipo_mensagem'] ?? 'sucesso';
unset($_SESSION['mensagem'], $_SESSION['tipo_mensagem']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loja Masculina | Início</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
<header class="topo">
    <div class="marca">LM</div>
    <h1>Loja Masculina</h1>
    <p>Camisas e bermudas para todos os estilos.</p>
</header>

<main class="container inicio">
    <?php if ($mensagem): ?>
        <div class="mensagem <?= htmlspecialchars($tipoMensagem) ?>">
            <?= htmlspecialchars($mensagem) ?>
        </div>
    <?php endif; ?>

    <span class="etiqueta">SISTEMA DE ESTOQUE</span>
    <h2>Bem-vindo à nossa loja</h2>
    <p class="introducao">Gerencie os produtos da loja de maneira simples e organizada.</p>

    <div class="acoes">
        <a class="cartao-acao" href="cadastro.php">
            <span class="icone">＋</span>
            <strong>Cadastro</strong>
            <span>Adicionar uma camisa ou bermuda</span>
        </a>
        <a class="cartao-acao destaque" href="listagem.php">
            <span class="icone">▤</span>
            <strong>Listagem</strong>
            <span>Visualizar todos os produtos cadastrados</span>
        </a>
    </div>
</main>

<footer class="rodape">Loja Masculina · Sistema de cadastro e listagem</footer>
</body>
</html>
