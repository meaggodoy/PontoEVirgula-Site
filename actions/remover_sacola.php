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

if (!is_string($chave) || $chave === '' ||
    !isset($_SESSION['sacola'][$chave])) {

    http_response_code(404);

    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Produto não encontrado.'
    ]);

    exit;
}

unset($_SESSION['sacola'][$chave]);

echo json_encode([
    'sucesso' => true,
    'mensagem' => 'Produto removido da sacola.'
]);
?>