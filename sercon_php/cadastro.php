<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
$pageTitle = 'Cadastrar Nova Empresa';
$erros = [];
$dados = ['cnpj'=>'','razao_social'=>'','inscricao_estadual'=>'','uf'=>''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    foreach ($dados as $campo => $_) $dados[$campo] = trim($_POST[$campo] ?? '');
    $dados['cnpj'] = format_cnpj($dados['cnpj']);
    if (!is_valid_cnpj($dados['cnpj'])) $erros[] = 'CNPJ inválido. Confira os 14 números e os dígitos verificadores.';
    if ($dados['razao_social'] === '') $erros[] = 'Informe a razão social.';
    if (!preg_match('/^[A-Z]{2}$/', strtoupper($dados['uf']))) $erros[] = 'Selecione uma UF válida.';
    if (!$erros) {
        try {
            $stmt = $pdo->prepare('INSERT INTO empresas (cnpj, razao_social, inscricao_estadual, uf) VALUES (:cnpj, :razao, :ie, :uf)');
            $stmt->execute([':cnpj'=>$dados['cnpj'], ':razao'=>$dados['razao_social'], ':ie'=>$dados['inscricao_estadual'], ':uf'=>strtoupper($dados['uf'])]);
            flash('success', 'Empresa cadastrada com sucesso.'); redirect('empresas.php');
        } catch (PDOException $ex) { $erros[] = 'Este CNPJ já está cadastrado.'; }
    }
}
require 'includes/header.php';
?>
<section class="panel form-panel">
    <h1>Cadastrar Nova Empresa</h1>
    <?php foreach ($erros as $erro): ?><div class="alert alert-error" style="width:100%;margin:0 0 14px;"> <?= e($erro) ?> </div><?php endforeach; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <div class="form-group"><label for="cnpj">CNPJ</label><input class="form-control" id="cnpj" name="cnpj" required maxlength="18" inputmode="numeric" autocomplete="off" placeholder="00.000.000/0000-00" data-cnpj value="<?= e($dados['cnpj']) ?>"></div>
        <div class="form-group"><label for="razao_social">Razão social</label><input class="form-control" id="razao_social" name="razao_social" required value="<?= e($dados['razao_social']) ?>"></div>
        <div class="form-group"><label for="inscricao_estadual">Inscrição estadual (opcional)</label><input class="form-control" id="inscricao_estadual" name="inscricao_estadual" value="<?= e($dados['inscricao_estadual']) ?>"></div>
        <div class="form-group"><label for="uf">UF</label><select class="form-control" id="uf" name="uf" required><option value="">Selecione</option><?php foreach (['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'] as $uf): ?><option value="<?= $uf ?>" <?= $dados['uf']===$uf?'selected':'' ?>><?= $uf ?></option><?php endforeach; ?></select></div>
        <div class="form-actions"><button class="button button-primary" type="submit">Salvar</button><a class="button button-outline" href="empresas.php">Cancelar</a></div>
    </form>
</section>
<?php require 'includes/footer.php'; ?>
