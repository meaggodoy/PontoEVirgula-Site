<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);

    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Método não permitido.'
    ]);

    exit;
}

$chave = $_POST['chave'] ?? '';

$quantidade = filter_input(
    INPUT_POST, 'quantidade', FILTER_VALIDATE_INT
);

if (!is_string($chave) || $chave === '' ||
    !$quantidade || $quantidade < 1) {

    http_response_code(400);

    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Dados inválidos.'
    ]);

    exit;
}

if (!isset($_SESSION['sacola'][$chave])) {

    http_response_code(404);

    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Produto não encontrado na sacola.'
    ]);

    exit;
}

$_SESSION['sacola'][$chave]['quantidade'] = $quantidade;

echo json_encode([
    'sucesso' => true,
    'mensagem' => 'Quantidade atualizada.'
]);
?>