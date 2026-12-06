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

$tipo = $_POST['tipo'] ?? '';
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$quantidade = filter_input(
    INPUT_POST, 'quantidade', FILTER_VALIDATE_INT
);

if (!in_array($tipo, ['livro', 'cafe'], true) ||
    !$id || $id < 1 || !$quantidade || $quantidade < 1) {

    http_response_code(400);

    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Dados inválidos.'
    ]);

    exit;
}

if ($tipo === 'livro') {

    $sql = "SELECT id_livro
            FROM livros
            WHERE id_livro = :id AND ativo = 1";

} else {

    $sql = "SELECT v.id_variacao
            FROM variacao_cafe v
            INNER JOIN cafe c ON v.id_cafe = c.id_cafe
            WHERE v.id_variacao = :id
            AND v.ativo = 1
            AND c.ativo = 1";

}

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();

$produto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produto) {

    http_response_code(404);

    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Produto indisponível.'
    ]);

    exit;
}

if (!isset($_SESSION['sacola'])) {
    $_SESSION['sacola'] = [];
}

$chave = $tipo . '_' . $id;

if (isset($_SESSION['sacola'][$chave])) {

    $_SESSION['sacola'][$chave]['quantidade'] += $quantidade;

} else {

    $_SESSION['sacola'][$chave] = [
        'tipo' => $tipo,
        'id' => $id,
        'quantidade' => $quantidade
    ];

}

echo json_encode([
    'sucesso' => true,
    'mensagem' => 'Produto adicionado à sacola.'
]);