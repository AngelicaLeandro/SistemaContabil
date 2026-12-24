<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
$pageTitle = 'Central de Empresas';
$busca = trim($_GET['q'] ?? '');
$sql = 'SELECT * FROM empresas WHERE ativa = 1';
$params = [];
if ($busca !== '') {
    $sql .= ' AND (razao_social LIKE :q OR cnpj LIKE :q OR uf LIKE :q)';
    $params[':q'] = '%' . $busca . '%';
}
$sql .= ' ORDER BY razao_social';
$stmt = $pdo->prepare($sql); $stmt->execute($params); $empresas = $stmt->fetchAll();
require 'includes/header.php';
?>
<section class="panel list-panel">
    <div class="list-toolbar"><h1>Empresas</h1><a class="button button-primary" href="cadastro.php">Cadastrar Nova Empresa</a></div>
    <form method="get" class="search-form" style="margin-bottom:20px;">
        <input class="form-control" type="search" name="q" value="<?= e($busca) ?>" placeholder="Pesquisar por nome, CNPJ ou UF">
    </form>
    <?php if ($empresas): foreach ($empresas as $empresa): ?>
        <div class="company-list-row">
            <div class="company-info"><strong><?= e($empresa['razao_social']) ?></strong><small><?= e($empresa['cnpj']) ?> · <?= e($empresa['uf']) ?> · <span class="status">Ativa</span></small></div>
            <div class="company-actions">
                <a class="button button-outline button-small" href="editar.php?id=<?= (int)$empresa['id'] ?>">Editar</a>
                <a class="button button-muted button-small" href="excluir.php?id=<?= (int)$empresa['id'] ?>">Excluir</a>
            </div>
        </div>
    <?php endforeach; else: ?><div class="empty-state">Nenhuma empresa encontrada.</div><?php endif; ?>
</section>
<?php require 'includes/footer.php'; ?>
