<?php
require_once __DIR__ . '/../includes/conexao.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('Livro inválido.');
}

$sql = "SELECT * FROM livros WHERE id_livro = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();

$livro = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$livro) {
    http_response_code(404);
    exit('Livro não encontrado.');
}
?>

<div class="modal_livro_conteudo">
    <section class="modal_livro_topo">
        <div class="modal_livro_capa_wrap">
            <img class="modal_livro_capa"
                src="<?= htmlspecialchars($livro['capa']) ?>"
                alt="Capa de <?= htmlspecialchars($livro['titulo']) ?>">
        </div>
        <article class="modal_livro_info">
            <p class="modal_livro_categoria">
                <?= htmlspecialchars($livro['categoria']) ?>
            </p>
            <h2 class="modal_livro_titulo">
                <?= htmlspecialchars($livro['titulo']) ?>
            </h2>
            <p class="modal_livro_autor">
                <?= htmlspecialchars($livro['autor']) ?>
            </p>
            <p class="modal_livro_preco">
                R$ <?= number_format($livro['preco'], 2, ',', '.') ?>
            </p>
            <?php if ($livro['ativo'] == 1): ?>
                <p class="modal_livro_status disponivel">Disponível em estoque</p>
                <div class="modal_livro_acoes">
                    <div class="modal_livro_quantidade">
                        <p>Quantidade</p>
                        <input type="number"
                            name="quantidade"
                            min="1"
                            value="1"
                            class="modal_livro_qtd">
                    </div>
                    <p class="mensagem_erro" role="alert" hidden></p>
                    <button type="button"
                            class="button modal_livro_btn"
                            data-id="<?= $livro['id_livro'] ?>"
                            data-tipo="livro">
                        <img src="/PontoEVirgula-Site/assets/img/shopping.png" alt="">
                        <span>Adicionar à sacola</span>
                    </button>
                </div>
            <?php else: ?>
                <p class="modal_livro_status indisponivel">Indisponível em estoque</p>
            <?php endif; ?>
        </article>
    </section>

    <section class="modal_livro_detalhes">
        <article class="modal_livro_bloco">
            <h3 class="modal_livro_subtitulo">Descrição</h3>
            <p class="modal_livro_texto">
                <?= htmlspecialchars($livro['descricao']) ?>
            </p>
        </article>
        <article class="modal_livro_bloco">
            <h3 class="modal_livro_subtitulo">Informações</h3>
            <div class="modal_livro_meta">
                <span class="modal_livro_meta_label">Editora</span>
                <p><?= htmlspecialchars($livro['editora'] ?? 'Não informada') ?></p>
            </div>
            <div class="modal_livro_meta">
                <span class="modal_livro_meta_label">Número de páginas</span>
                <p><?= $livro['numero_paginas'] ?? 'Não informado' ?></p>
            </div>
            <div class="modal_livro_meta">
                <span class="modal_livro_meta_label">Idioma</span>
                <p><?= htmlspecialchars($livro['idioma'] ?? 'Não informado') ?></p>
            </div>
        </article>
    </section>
</div>