<?php
require_once __DIR__ . '/../includes/conexao.php';

$livrosPorPagina = 12;

$busca = trim($_GET['busca_livro'] ?? '');

$where = "WHERE ativo = 1";

if ($busca !== '') {
    $where .= " AND (
        titulo LIKE :titulo
        OR autor LIKE :autor
        OR categoria LIKE :categoria
    )";
}

$sqlTotal = "SELECT COUNT(*) FROM livros $where";
$stmtTotal = $pdo->prepare($sqlTotal);

if ($busca !== '') {
    $stmtTotal->bindValue(':titulo', "%$busca%");
    $stmtTotal->bindValue(':autor', "%$busca%");
    $stmtTotal->bindValue(':categoria', "%$busca%");
}

$stmtTotal->execute();

$totalLivros = $stmtTotal->fetchColumn();

$totalPaginas = max(1, ceil($totalLivros / $livrosPorPagina));

$paginaAtual = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;

$paginaAtual = max(1, min($paginaAtual, $totalPaginas));

$offset = ($paginaAtual - 1) * $livrosPorPagina;

$sql = "SELECT id_livro, titulo, autor, preco, capa
        FROM livros
        $where
        ORDER BY destaque DESC, titulo ASC, id_livro ASC
        LIMIT :limite OFFSET :offset";

$stmt = $pdo->prepare($sql);

if ($busca !== '') {
    $stmt->bindValue(':titulo', "%$busca%");
    $stmt->bindValue(':autor', "%$busca%");
    $stmt->bindValue(':categoria', "%$busca%");
}

$stmt->bindValue(':limite', $livrosPorPagina, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$livros = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Livros | Ponto;Vírgula</title>

    <link rel="stylesheet" href="/PontoEVirgula-Site/assets/css/style.css">
</head>
<body>
    <?php require_once __DIR__ . '/../includes/header.php'; ?>

    <main>
        <section class="section_titulo catalogo">
            <h1 class="fonte_titulo hero">Nosso acervo</h1>
            <p>Uma boa história pode começar aqui.</p>

            <article class="article_form catalogo">
                <form action="" method="GET" class="section_form catalogo">
                    <input class="input_form" type="text" id="busca_livro" name="busca_livro" placeholder="Buscar por título, autor ou palavra-chave.." value="<?= htmlspecialchars($busca) ?>">
                    <button class="button quaternary" type="submit">Buscar</button>
                </form>
            </article>
        </section>

        <section class="section_livro catalogo">
            <?php if ($busca !== ''): ?>
                <div class="resultado_busca">
                    <p>
                        <?= $totalLivros ?> livro(s) encontrado(s)
                        para "<?= htmlspecialchars($busca) ?>".
                    </p>
                    <a class="link tertiary" href="?">
                        Limpar busca
                    </a>
                </div>
            <?php endif; ?>
            <?php if (empty($livros)): ?>
                <div class="busca_vazia">
                    <h2 class="fonte_titulo">
                        Nenhum livro encontrado
                    </h2>
                    <p>Experimente pesquisar por outro termo.</p>
                </div>
            <?php endif; ?>
            <article class="section_article_livros">
                <?php foreach ($livros as $livro): ?>
                    <div class="card_livro">
                        <?php if (!empty($livro['capa'])): ?>
                            <img class="card_capa_livro"
                                src="<?= htmlspecialchars($livro['capa']) ?>"
                                alt="Capa de <?= htmlspecialchars($livro['titulo']) ?>"
                            >
                        <?php endif; ?>
                        <h4 class="fonte_titulo livro">
                            <?= htmlspecialchars($livro['titulo']) ?>
                        </h4>
                        <p><?= htmlspecialchars($livro['autor']) ?></p>
                        <div>
                            <p>
                                R$ <?= number_format($livro['preco'], 2, ',', '.') ?>
                            </p>
                            <a class="link tertiary abrir_modal_livro" href="livro.php?id=<?= $livro['id_livro'] ?>">
                                <p>Ver livro</p>
                                <span>→</span>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </article>
            <?php if ($totalLivros > 0): ?>
                <nav class="paginacao" aria-label="Paginação do catálogo">
                    <span>
                        Página <?= $paginaAtual ?> de <?= $totalPaginas ?>
                    </span>
                    <div class="paginacao_numeros">
                        <?php if ($paginaAtual > 1): ?>
                            <a href="?pagina=<?= $paginaAtual - 1 ?>&amp;busca_livro=<?= urlencode($busca) ?>"
                            aria-label="Página anterior">
                                ←
                            </a>
                        <?php endif; ?>
                        <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                            <a
                                href="?pagina=<?= $i ?>&amp;busca_livro=<?= urlencode($busca) ?>"
                                class="<?= $i == $paginaAtual ? 'pagina_ativa' : '' ?>"
                                <?= $i == $paginaAtual ? 'aria-current="page"' : '' ?>
                            >
                                <?= $i ?>
                            </a>
                        <?php endfor; ?>
                        <?php if ($paginaAtual < $totalPaginas): ?>
                            <a href="?pagina=<?= $paginaAtual + 1 ?>&amp;busca_livro=<?= urlencode($busca) ?>"
                            aria-label="Próxima página">
                                →
                            </a>
                        <?php endif; ?>
                    </div>
                </nav>
            <?php endif; ?>
        </section>
    </main>

    <dialog id="modal_confirmacao" aria-labelledby="confirmacao_titulo" aria-describedby="confirmacao_mensagem">
        <button type="button" id="fechar_modal">
            &times;
        </button>
        <div id="conteudo_livro">
            <p>Carregando informações do livro...</p>
        </div>
    </dialog>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>

    <script src="../assets/js/script.js"></script>
</body>
</html>