<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare('SELECT * FROM empresas WHERE id = ? AND ativa = 1'); $stmt->execute([$id]); $empresa = $stmt->fetch();
if (!$empresa) { flash('error', 'Empresa não encontrada.'); redirect('empresas.php'); }
$pageTitle = 'Excluir Empresa';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $delete = $pdo->prepare('DELETE FROM empresas WHERE id = ?'); $delete->execute([$id]);
    flash('success', 'Empresa excluída com sucesso.'); redirect('empresas.php');
}
require 'includes/header.php';
?>
<section class="panel form-panel">
    <h1>Excluir Empresa</h1>
    <p class="confirm-message">Tem certeza de que deseja excluir <strong><?= e($empresa['razao_social']) ?></strong>?<br><small>Esta ação removerá o cadastro permanentemente e não poderá ser desfeita.</small></p>
    <form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$id ?>">
        <div class="form-actions" style="margin-top:0;"><button class="button button-danger" type="submit">Excluir empresa</button><a class="button button-outline" href="empresas.php">Cancelar</a></div>
    </form>
</section>
<?php require 'includes/footer.php'; ?>
