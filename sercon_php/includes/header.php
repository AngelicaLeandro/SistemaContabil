<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'Sistema de Análise Fiscal';
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | SERCON</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php" aria-label="Página inicial SERCON">
        <img src="assets/logo-sercon.png" alt="Logo SERCON">
        <span class="brand-divider"></span>
        <span class="brand-title">Sistema de Análise Fiscal</span>
    </a>
    <nav class="topnav">
        <a href="empresas.php">Central de Empresas</a>
        <a class="button button-gold" href="empresas.php">Selecionar Empresas</a>
    </nav>
</header>
<main class="page-shell">
<?php if ($notice = get_flash()): ?>
    <div class="alert alert-<?= e($notice['type']) ?>"><?= e($notice['message']) ?></div>
<?php endif; ?>
