<?php
session_start();

require_once __DIR__ . '/../includes/conexao.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);

    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Método não permitido.'
    ]);

    exit;
}

try {

    $pdo->beginTransaction();

    require_once __DIR__ . '/../includes/consultar_sacola.php';

    // VALIDAR SACOLA

    if (empty($itensSacola)) {
        throw new Exception('Sua sacola está vazia.');
    }

    if (count($itensSacola) !== count($sacola)) {
        throw new Exception('Existem produtos indisponíveis na sacola.');
    }

    // REGISTRAR PEDIDO

    $sqlPedido = "INSERT INTO pedidos (valor_total)
                  VALUES (:valor_total)";

    $stmtPedido = $pdo->prepare($sqlPedido);

    $stmtPedido->execute([
        ':valor_total' => $totalGeral
    ]);

    $idPedido = $pdo->lastInsertId();

    // REGISTRAR ITENS DO PEDIDO

    $sqlItem = "INSERT INTO itens_pedido (
                    id_pedido,
                    id_livro,
                    id_variacao,
                    quantidade,
                    preco_unitario
                ) VALUES (
                    :id_pedido,
                    :id_livro,
                    :id_variacao,
                    :quantidade,
                    :preco_unitario
                )";

    $stmtItem = $pdo->prepare($sqlItem);

    foreach ($itensSacola as $item) {
        $stmtItem->execute([
            ':id_pedido' => $idPedido,

            ':id_livro' => $item['tipo'] === 'livro'
                ? $item['id'] : null,

            ':id_variacao' => $item['tipo'] === 'cafe'
                ? $item['id'] : null,

            ':quantidade' => $item['quantidade'],

            ':preco_unitario' => $item['preco_unitario']
        ]);
    }

    // CONFIRMAR TRANSAÇÃO

    $pdo->commit();

    // LIMPAR SACOLA

    unset($_SESSION['sacola']);

    $_SESSION['ultimo_pedido'] = $idPedido;

    echo json_encode([
        'sucesso' => true,
        'mensagem' => 'Pedido registrado com sucesso.',
        'id_pedido' => $idPedido
    ]);

} catch (Throwable $erro) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($erro->getMessage());

    http_response_code(400);

    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Não foi possível finalizar o pedido.'
    ]);
}