<?php
session_start();

$_SESSION['sacola'] = [
    'livro_1' => [
        'tipo' => 'livro',
        'id' => 1,
        'quantidade' => 2
    ]
];

echo "Produto adicionado à sessão.";
?>

<a href="teste_sacola.php">
    Visualizar sacola
</a>