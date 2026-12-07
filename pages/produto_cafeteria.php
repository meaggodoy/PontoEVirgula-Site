<?php
require_once __DIR__ . '/../includes/conexao.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('Produto inválido.');
}

$sql = "SELECT * FROM cafe
        WHERE id_cafe = :id AND ativo = 1";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();

$cafe = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cafe) {
    http_response_code(404);
    exit('Produto não encontrado.');
}

$sqlVariacoes = "SELECT * FROM variacao_cafe
                 WHERE id_cafe = :id AND ativo = 1
                 ORDER BY quantidade ASC";

$stmtVariacoes = $pdo->prepare($sqlVariacoes);
$stmtVariacoes->bindValue(':id', $id, PDO::PARAM_INT);
$stmtVariacoes->execute();

$variacoes = $stmtVariacoes->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="modal_conteudo_cafe">
    <button type="button"
            class="modal_fechar_cafe"
            aria-label="Fechar">
        &times;
    </button>
    <div class="modal_imagem_cafe">
        <img src="<?= htmlspecialchars($cafe['imagem']) ?>"
            alt="Capa de <?= htmlspecialchars($cafe['nome']) ?>">
    </div>
    <div class="modal_info_cafe">
        <p class="modal_categoria_cafe"><?= htmlspecialchars($cafe['categoria']) ?></p>
        <h2 class="fonte_titulo"><?= htmlspecialchars($cafe['nome']) ?></h2>
        <p class="modal_descricao_cafe"><?= htmlspecialchars($cafe['descricao']) ?></p>
        <p class="modal_preco_cafe"
            id="preco_cafe"
            data-preco="<?= htmlspecialchars($cafe['preco']) ?>">
                R$ <?= number_format($cafe['preco'], 2, ',', '.') ?>
        </p>
        <div class="modal_variacoes_cafe">
            <h4>Escolha uma opção</h4>
            <?php foreach ($variacoes as $indice => $variacao): ?>
                <label class="modal_tag_variacao">
                    <input type="radio"
                        name="variacao"
                        value="<?= $variacao['id_variacao'] ?>"
                        data-ajuste="<?= htmlspecialchars($variacao['ajuste_preco']) ?>"
                        <?= $indice === 0 ? 'checked' : '' ?>>
                    <span> <?= htmlspecialchars($variacao['tamanho']) ?> 
                        — 
                        <?= htmlspecialchars($variacao['quantidade']) ?> 
                        <?= htmlspecialchars($variacao['unidade_medida']) ?> 
                    </span>
                    <span>
                        R$ <?= number_format($cafe['preco'] + $variacao['ajuste_preco'], 2, ',', '.') ?>
                    </span>
                </label>
            <?php endforeach; ?>
            <?php if (empty($variacoes)): ?>
                <p>Nenhuma opção disponível.</p>
            <?php endif; ?>
        </div>
        <div class="modal_quantidade_cafe">
            <p>Quantidade</p>
            <div class="controle_quantidade_cafe">
                <button type="button" id="btn_diminuir">−</button>
                <input type="number"
                       id="quantidade_cafe"
                       name="quantidade"
                       value="1"
                       min="1"
                       readonly>
                <button type="button" id="btn_aumentar">+</button>
            </div>
        </div>
        <div class="modal_subtotal_cafe">
            <p>Subtotal</p>
            <h3 id="subtotal_cafe">R$ <?= number_format($cafe['preco'], 2, ',', '.') ?></h3>
        </div>
        <p class="mensagem_erro" role="alert" hidden></p>
        <button type="button"
                class="button modal_adicionar_cafe"
                id="confirmar_cafe"
                <?= empty($variacoes) ? 'disabled' : '' ?>>
            Adicionar à sacola
        </button>
    </div>
</div>