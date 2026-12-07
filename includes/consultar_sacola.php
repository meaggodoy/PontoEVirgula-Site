<?php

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