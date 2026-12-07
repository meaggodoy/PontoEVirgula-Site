<?php
session_start();

require_once __DIR__ . '/../includes/conexao.php';

$idPedido = $_SESSION['ultimo_pedido'] ?? null;

if (!$idPedido) {
    header('Location: ../index.php');
    exit;
}

$sql = "SELECT id_pedido, data_pedido, valor_total
        FROM pedidos
        WHERE id_pedido = :id";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $idPedido, PDO::PARAM_INT);
$stmt->execute();

$pedido = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pedido) {
    header('Location: ../index.php');
    exit;
}

$numeroPedido = str_pad(
    $pedido['id_pedido'], 6, '0', STR_PAD_LEFT
);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido confirmado | Ponto;Vírgula</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php require_once __DIR__ . '/../includes/header.php'; ?>

    <main class="section_pedido_confirmado">
        <div class="pedido_icone">
            &#10003;
        </div>
        <h1 class="fonte_titulo">Seu pedido foi confirmado!</h1>
        <p class="pedido_mensagem">Sua próxima história acompanha uma boa pausa.</p>
        <div class="pedido_comprovante">
            <p class="pedido_label">Número do pedido</p>
            <h2 class="fonte_titulo pedido_numero">
                #<?= htmlspecialchars($numeroPedido) ?>
            </h2>
            <div class="pedido_divisor"></div>
            <p>Valor total</p>
            <h3 class="fonte_titulo pedido_valor">
                R$ <?= number_format($pedido['valor_total'], 2, ',', '.') ?>
            </h3>
            <p class="pedido_pagamento">Pagamento no estabelecimento</p>
        </div>
        <p class="pedido_orientacao">Apresente o número do seu pedido no balcão da Ponto;Vírgula.</p>
        <a href="../index.php" class="button pedido_voltar">
            Voltar à página inicial
        </a>
    </main>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>

    <script src="../assets/js/script.js"></script>

</body>
</html>