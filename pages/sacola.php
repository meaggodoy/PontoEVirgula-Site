<?php
session_start();

require_once __DIR__ . '/../includes/conexao.php';

$sacola = $_SESSION['sacola'] ?? [];

$itensSacola = [];

$totalLivros = 0;
$totalCafe = 0;
$totalGeral = 0;

$sqlLivros = "SELECT titulo AS nome,
                     autor AS detalhe,
                     preco AS preco_unitario,
                     capa AS imagem
              FROM livros
              WHERE id_livro = :id
              AND ativo = 1";

$sqlCafe = "SELECT c.nome,
                   c.imagem,
                   CONCAT(v.tamanho, ' - ',
                          v.quantidade, ' ',
                          v.unidade_medida) AS detalhe,
                   (c.preco + v.ajuste_preco) AS preco_unitario
            FROM variacao_cafe v
            INNER JOIN cafe c ON v.id_cafe = c.id_cafe
            WHERE v.id_variacao = :id
            AND v.ativo = 1
            AND c.ativo = 1";

$stmtLivros = $pdo->prepare($sqlLivros);
$stmtCafe = $pdo->prepare($sqlCafe);

foreach ($sacola as $chave => $item) {

    if ($item['tipo'] === 'livro') {
        $stmt = $stmtLivros;

    } elseif ($item['tipo'] === 'cafe') {
        $stmt = $stmtCafe;

    } else {
        continue;
    }

    $stmt->bindValue(':id', $item['id'], PDO::PARAM_INT);
    $stmt->execute();

    $produto = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$produto) {
        continue;
    }

    $quantidade = $item['quantidade'];
    $subtotal = $produto['preco_unitario'] * $quantidade;

    $itensSacola[] = [
        'chave' => $chave,
        'tipo' => $item['tipo'],
        'id' => $item['id'],
        'nome' => $produto['nome'],
        'detalhe' => $produto['detalhe'],
        'imagem' => $produto['imagem'],
        'preco_unitario' => $produto['preco_unitario'],
        'quantidade' => $quantidade,
        'subtotal' => $subtotal
    ];

    if ($item['tipo'] === 'livro') {
        $totalLivros += $subtotal;
    } else {
        $totalCafe += $subtotal;
    }
}

$totalGeral = $totalLivros + $totalCafe;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sacola | Ponto;Vírgula</title>

    <link rel="stylesheet" href="/PontoEVirgula-Site/assets/css/style.css">
</head>
<body>
    <?php require_once __DIR__ . '/../includes/header.php'; ?>

    <main>
        <section class="section_titulo sacola">
            <h1 class="fonte_titulo hero">Sua sacola</h1>
            <p>Seus produtos.</p>
        </section>
        <?php if (empty($itensSacola)): ?>
            <section class="sacola_vazia">
                <h2 class="fonte_titulo">
                    Sua sacola está vazia
                </h2>
                <p>Que tal encontrar sua próxima leitura?</p>
                <a class="button quaternary" href="catalogo.php">
                    Explorar livros
                </a>
                <a class="link tertiary" href="cafeteria.php">
                    Conhecer o cardápio →
                </a>
            </section>
        <?php else: ?>
            <section class="section_sacola">
                <article class="sacola_produtos">
                    <div class="sacola_titulo_produtos">
                        <h2 class="fonte_titulo">Seus produtos</h2>
                        <p>
                            <?= array_sum(array_column($itensSacola, 'quantidade')) ?> unidade(s)
                        </p>
                    </div>
                    <?php foreach ($itensSacola as $item): ?>
                        <div class="sacola_item"
                             data-chave="<?= htmlspecialchars($item['chave']) ?>">
                            <div class="sacola_item_imagem">
                                <img
                                    src="<?= htmlspecialchars($item['imagem']) ?>"
                                    alt="<?= htmlspecialchars($item['nome']) ?>">
                            </div>
                            <div class="sacola_item_info">
                                <p class="sacola_item_tipo">
                                    <?= $item['tipo'] === 'livro'
                                        ? 'Livraria' : 'Cafeteria' ?>
                                </p>
                                <h3 class="fonte_titulo">
                                    <?= htmlspecialchars($item['nome']) ?>
                                </h3>
                                <p class="sacola_item_detalhe">
                                    <?= htmlspecialchars($item['detalhe']) ?>
                                </p>
                                <p class="sacola_item_preco">
                                    R$ <?= number_format($item['preco_unitario'], 2, ',', '.') ?>
                                </p>
                                <div class="sacola_item_acoes">
                                    <div class="sacola_controle_quantidade">
                                        <button type="button"
                                                class="sacola_diminuir">
                                            −
                                        </button>
                                        <input type="number"
                                               class="sacola_quantidade"
                                               value="<?= $item['quantidade'] ?>"
                                               min="1"
                                               readonly>
                                        <button type="button" class="sacola_aumentar">
                                            +
                                        </button>
                                    </div>
                                    <button type="button" class="sacola_remover">
                                        Remover
                                    </button>
                                </div>
                            </div>
                            <div class="sacola_item_subtotal">
                                <p>Subtotal</p>
                                <h3>
                                    R$ <?= number_format($item['subtotal'], 2, ',', '.') ?>
                                </h3>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <div class="section_article_buttons">
                        <a class="link tertiary" href="catalogo.php">
                            Continuar vendo livros
                        </a>
                        <a class="link tertiary" href="cafeteria.php">
                            Continuar na cafeteria
                        </a>
                    </div>
                </article>
                <aside class="sacola_resumo">
                    <h2 class="fonte_titulo">Resumo do pedido</h2>
                    <div class="sacola_resumo_valores">
                        <div>
                            <p>Livraria</p>
                            <p>R$ <?= number_format($totalLivros, 2, ',', '.') ?></p>
                        </div>
                        <div>
                            <p>Cafeteria</p>
                            <p>R$ <?= number_format($totalCafe, 2, ',', '.') ?></p>
                        </div>
                    </div>
                    <div class="sacola_total">
                        <p>Total do pedido</p>
                        <h2 class="fonte_titulo">
                            R$ <?= number_format($totalGeral, 2, ',', '.') ?>
                        </h2>
                    </div>
                    <button type="button"
                            class="button sacola_finalizar">
                        Finalizar pedido
                    </button>
                </aside>
            </section>
        <?php endif; ?>
    </main>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>

    <script src="../assets/js/script.js"></script>
</body>
</html>