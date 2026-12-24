<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare('SELECT * FROM empresas WHERE id = ? AND ativa = 1'); $stmt->execute([$id]); $empresa = $stmt->fetch();
if (!$empresa) { flash('error', 'Empresa não encontrada ou já excluída.'); redirect('empresas.php'); }
$pageTitle = 'Editar Empresa'; $erros = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $cnpj = format_cnpj(trim($_POST['cnpj'] ?? ''));
    $razao = trim($_POST['razao_social'] ?? ''); $ie = trim($_POST['inscricao_estadual'] ?? ''); $uf = strtoupper(trim($_POST['uf'] ?? ''));
    if (!is_valid_cnpj($cnpj)) $erros[] = 'CNPJ inválido. Confira os 14 números e os dígitos verificadores.';
    if ($razao === '') $erros[] = 'Informe a razão social.';
    if (!preg_match('/^[A-Z]{2}$/', $uf)) $erros[] = 'Selecione uma UF válida.';
    if (!$erros) {
        try {
            $update = $pdo->prepare('UPDATE empresas SET cnpj=?, razao_social=?, inscricao_estadual=?, uf=? WHERE id=?');
            $update->execute([$cnpj,$razao,$ie,$uf,$id]); flash('success','Dados da empresa atualizados com sucesso.'); redirect('empresas.php');
        } catch (PDOException $ex) { $erros[] = 'Este CNPJ já pertence a outra empresa.'; }
    }
    $empresa = array_merge($empresa, ['cnpj'=>$cnpj,'razao_social'=>$razao,'inscricao_estadual'=>$ie,'uf'=>$uf]);
}
require 'includes/header.php';
?>
<section class="panel form-panel">
    <h1>Editar Empresa</h1>
    <?php foreach ($erros as $erro): ?><div class="alert alert-error" style="width:100%;margin:0 0 14px;"> <?= e($erro) ?> </div><?php endforeach; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$id ?>">
        <div class="form-group"><label for="cnpj">CNPJ</label><input class="form-control" id="cnpj" name="cnpj" required maxlength="18" inputmode="numeric" autocomplete="off" data-cnpj value="<?= e($empresa['cnpj']) ?>"></div>
        <div class="form-group"><label for="razao_social">Razão social</label><input class="form-control" id="razao_social" name="razao_social" required value="<?= e($empresa['razao_social']) ?>"></div>
        <div class="form-group"><label for="inscricao_estadual">Inscrição estadual (opcional)</label><input class="form-control" id="inscricao_estadual" name="inscricao_estadual" value="<?= e($empresa['inscricao_estadual']) ?>"></div>
        <div class="form-group"><label for="uf">UF</label><select class="form-control" id="uf" name="uf" required><option value="">Selecione</option><?php foreach (['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'] as $uf): ?><option value="<?= $uf ?>" <?= $empresa['uf']===$uf?'selected':'' ?>><?= $uf ?></option><?php endforeach; ?></select></div>
        <div class="form-actions"><button class="button button-primary" type="submit">Salvar</button><a class="button button-outline" href="empresas.php">Cancelar</a></div>
    </form>
</section>
<?php require 'includes/footer.php'; ?>
