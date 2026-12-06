<?php
session_start();

echo '<pre>';
print_r($_SESSION['sacola'] ?? []);
echo '</pre>';
?>