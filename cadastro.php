<?php
session_start();
$erro = $_SESSION['erro'] ?? '';
$dados = $_SESSION['dados'] ?? [];
unset($_SESSION['erro'], $_SESSION['dados']);
function valor(string $campo, array $dados): string {
    return htmlspecialchars((string)($dados[$campo] ?? ''), ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro | Loja Masculina</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
<header class="topo topo-menor">
    <a class="voltar" href="index.php">← Início</a>
    <h1>Cadastro de produtos</h1>
    <p>Preencha os dados para adicionar um produto ao estoque.</p>
</header>

<main class="container formulario-container">
    <div class="cabecalho-secao">
        <span class="etiqueta">NOVO PRODUTO</span>
        <h2>Informações do produto</h2>
    </div>

    <?php if ($erro): ?>
        <div class="mensagem erro"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form action="salvar.php" method="POST" class="formulario">
        <div class="campo">
            <label for="nome">Nome do produto *</label>
            <input type="text" id="nome" name="nome" maxlength="120"
                value="<?= valor('nome', $dados) ?>" required>
        </div>

        <div class="campo">
            <label for="tipo">Tipo *</label>
            <select id="tipo" name="tipo" required>
                <option value="">Selecione o tipo</option>
                <option value="Camisa" <?= (($dados['tipo'] ?? '') === 'Camisa') ? 'selected' : '' ?>>Camisa</option>
                <option value="Bermuda" <?= (($dados['tipo'] ?? '') === 'Bermuda') ? 'selected' : '' ?>>Bermuda</option>
            </select>
        </div>

        <div class="campo">
            <label for="tamanho">Tamanho *</label>
            <select id="tamanho" name="tamanho" required>
                <option value="">Selecione o tamanho</option>
                <?php foreach (['PP', 'P', 'M', 'G', 'GG', 'XG'] as $tamanho): ?>
                    <option value="<?= $tamanho ?>" <?= (($dados['tamanho'] ?? '') === $tamanho) ? 'selected' : '' ?>>
                        <?= $tamanho ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="campo">
            <label for="cor">Cor *</label>
            <input type="text" id="cor" name="cor" maxlength="60"
                value="<?= valor('cor', $dados) ?>" required>
        </div>

        <div class="campo">
            <label for="preco">Preço (R$) *</label>
            <input type="number" id="preco" name="preco" min="0" step="0.01"
                value="<?= valor('preco', $dados) ?>" required>
        </div>

        <div class="campo">
            <label for="quantidade">Quantidade *</label>
            <input type="number" id="quantidade" name="quantidade" min="0" step="1"
                value="<?= valor('quantidade', $dados) ?>" required>
        </div>

        <p class="observacao">* Todos os campos são obrigatórios. Preço e quantidade não podem ser negativos.</p>

        <div class="botoes-form">
            <a class="botao botao-secundario" href="index.php">Cancelar</a>
            <button class="botao" type="submit">Salvar produto</button>
        </div>
    </form>
</main>

<footer class="rodape">Loja Masculina</footer>
</body>
</html>
