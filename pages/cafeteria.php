<?php
require_once __DIR__ . '/../includes/conexao.php';

$busca = trim($_GET['busca_cafe'] ?? '');

$where = "WHERE ativo = 1";

if ($busca !== '') {
    $where .= " AND (
        nome LIKE :nome
        OR categoria LIKE :categoria
        OR descricao LIKE :descricao
    )";
}

$sql = "SELECT id_cafe, nome, descricao, categoria, preco, imagem
        FROM cafe
        $where
        ORDER BY nome ASC";

$stmt = $pdo->prepare($sql);

if ($busca !== '') {
    $stmt->bindValue(':nome', "%$busca%");
    $stmt->bindValue(':categoria', "%$busca%");
    $stmt->bindValue(':descricao', "%$busca%");
}

$stmt->execute();

$cafes = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalCafe = count($cafes);

$categorias = array_unique(array_column($cafes, 'categoria'));

$sqlVariacao = "SELECT id_variacao, id_cafe, quantidade,
                       unidade_medida, ajuste_preco
                FROM variacao_cafe
                WHERE ativo = 1
                ORDER BY quantidade ASC";

$stmtVariacao = $pdo->query($sqlVariacao);
$variacoes = $stmtVariacao->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafeteria | Ponto;Vírgula</title>

    <link rel="stylesheet" href="/PontoEVirgula-Site/assets/css/style.css">
</head>
<body>
    <?php require_once __DIR__ . '/../includes/header.php'; ?>

    <main>
        <section class="section_titulo catalogo">
            <h1 class="fonte_titulo hero">Nossos cafés</h1>
            <p>Pausas que combinam com boas histórias.</p>

            <article class="article_form catalogo">
                <form action="" method="GET" class="section_form catalogo">
                    <input class="input_form" type="text" id="busca_cafe" name="busca_cafe" placeholder="Buscar por produto ou categoria.." value="<?= htmlspecialchars($busca) ?>">
                    <button class="button quaternary">Buscar</button>
                </form>
            </article>
        </section>

        <section class="section_cafe catalogo">
            <?php if ($busca !== ''): ?>
                <div class="resultado_busca">
                    <p>
                        <?= $totalCafe ?> produto(s) encontrado(s)
                        para "<?= htmlspecialchars($busca) ?>".
                    </p>
                    <a class="link tertiary" href="?">
                        Limpar busca
                    </a>
                </div>
            <?php endif; ?>
            <?php if (empty($cafes)): ?>
                <div class="busca_vazia">
                    <h2 class="fonte_titulo">
                        Nenhum produto encontrado
                    </h2>
                    <p>Experimente pesquisar por outro termo.</p>
                </div>
            <?php endif; ?>
            <?php foreach ($categorias as $categoria): ?>
                <h2 class="fonte_titulo">
                    <?= htmlspecialchars($categoria) ?>
                </h2>
                <article class="section_article_cafe">
                    <?php foreach ($cafes as $cafe): ?>
                        <?php if ($cafe['categoria'] ==  $categoria): ?>
                            <div class="card_cafe">
                                <?php if (!empty($cafe['imagem'])): ?>
                                    <img class="card_capa_cafe" 
                                        src="<?= htmlspecialchars($cafe['imagem']) ?>" 
                                        alt="Capa de <?= htmlspecialchars($cafe['nome']) ?>"
                                    >
                                <?php endif; ?>
                                <div class="card_info_cafe">
                                    <div class="card_variacoes_cafe">
                                        <?php foreach ($variacoes as $variacao): ?>
                                            <?php if ($variacao['id_cafe'] == $cafe['id_cafe']): ?>
                                                <p class="tag_variacao_cafe">
                                                    <?= htmlspecialchars($variacao['quantidade']) ?>
                                                    <?= htmlspecialchars($variacao['unidade_medida']) ?>
                                                </p>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </div>
                                    <h4 class="fonte_titulo cafe">
                                        <?= htmlspecialchars($cafe['nome']) ?>
                                    </h4>
                                    <p class="card_descricao_cafe">
                                        <?= htmlspecialchars($cafe['descricao']) ?>
                                    </p>
                                    <div class="card_preco_cafe">
                                        <p>R$ <?= number_format($cafe['preco'], 2, ',', '.') ?></p>
                                        <a class="link tertiary abrir_modal_cafe"
                                            href="produto_cafeteria.php?id=<?= $cafe['id_cafe'] ?>">
                                            <p>Ver produto</p>
                                            <span>→</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </article>
            <?php endforeach; ?>
        </section>

        <dialog id="modal_cafe" aria-labelledby="confirmacao_titulo" aria-describedby="confirmacao_mensagem" class="modal_cafe">
            <div id="conteudo_modal_cafe"></div>
        </dialog>
    </main>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>

    <script src="/PontoEVirgula-Site/assets/js/script.js"></script>
</body>
</html>