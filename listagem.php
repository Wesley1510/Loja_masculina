<?php
require_once 'conexao.php';

$sql = "SELECT id, nome, tipo, tamanho, cor, preco, quantidade FROM produtos ORDER BY id DESC";
$resultado = $conn->query($sql);

if (!$resultado) {
    http_response_code(500);
    die('Erro ao consultar os produtos.');
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listagem | Loja Masculina</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
<header class="topo topo-menor">
    <a class="voltar" href="index.php">← Início</a>
    <h1>Produtos cadastrados</h1>
    <p>Todos os produtos registrados no estoque.</p>
</header>

<main class="container">
    <div class="titulo-linha">
        <div>
            <span class="etiqueta">ESTOQUE</span>
            <h2>Lista de produtos</h2>
            <p class="texto-suave">Total de produtos: <?= (int)$resultado->num_rows ?></p>
        </div>
        <a class="botao" href="cadastro.php">＋ Novo produto</a>
    </div>

    <?php if ($resultado->num_rows > 0): ?>
        <div class="tabela-responsiva">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Tipo</th>
                        <th>Tamanho</th>
                        <th>Cor</th>
                        <th>Preço</th>
                        <th>Quantidade</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($produto = $resultado->fetch_assoc()): ?>
                    <tr>
                        <td><?= (int)$produto['id'] ?></td>
                        <td><?= htmlspecialchars($produto['nome'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><span class="tipo-produto"><?= htmlspecialchars($produto['tipo'], ENT_QUOTES, 'UTF-8') ?></span></td>
                        <td><?= htmlspecialchars($produto['tamanho'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($produto['cor'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>R$ <?= number_format((float)$produto['preco'], 2, ',', '.') ?></td>
                        <td><?= (int)$produto['quantidade'] ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="vazio">
            <div class="vazio-icone">▤</div>
            <h3>Nenhum produto cadastrado</h3>
            <p>Cadastre a primeira camisa ou bermuda para visualizar aqui.</p>
            <a class="botao" href="cadastro.php">Cadastrar produto</a>
        </div>
    <?php endif; ?>
</main>

<footer class="rodape">Loja Masculina</footer>
</body>
</html>
<?php
$resultado->free();
$conn->close();
?>
