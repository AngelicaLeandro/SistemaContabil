<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
$pageTitle = 'Tela Inicial';
$recent = $pdo->query('SELECT * FROM empresas WHERE ativa = 1 ORDER BY COALESCE(ultimo_acesso, criada_em) DESC, id DESC LIMIT 2')->fetchAll();
require 'includes/header.php';
?>
<section class="panel home-panel">
    <h1>Sistema de Análise Fiscal e Apuração de DAE</h1>
    <p class="subtitle">Apuração automatizada de DAE 058-2 conforme a Apostila de Trabalho Revisada da SERCON.</p>
    <div class="home-actions">
        <a class="button button-primary" href="empresas.php">Selecionar Empresa</a>
        <a class="button button-outline" href="cadastro.php">Cadastrar Nova Empresa</a>
        <a class="button button-muted" href="empresas.php">Consultar Empresas</a>
    </div>
</section>
<section class="recent">
    <div class="section-heading"><h2>Acessadas Recentemente</h2><a class="text-link" href="empresas.php">Ver mais</a></div>
    <?php if ($recent): foreach ($recent as $empresa): ?>
        <div class="company-row">
            <div class="company-info"><strong><?= e($empresa['razao_social']) ?></strong><small><?= e($empresa['cnpj']) ?> · <?= e($empresa['uf']) ?> · <span class="status">Ativa</span></small></div>
            <a class="button button-outline button-small" href="selecionar.php?id=<?= (int)$empresa['id'] ?>">Abrir</a>
        </div>
    <?php endforeach; else: ?><div class="empty-state">Nenhuma empresa cadastrada ainda.</div><?php endif; ?>
</section>
<?php require 'includes/footer.php'; ?>
