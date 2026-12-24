<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare('SELECT id FROM empresas WHERE id = ? AND ativa = 1'); $stmt->execute([$id]);
if (!$stmt->fetch()) { flash('error', 'Não foi possível selecionar esta empresa.'); redirect('empresas.php'); }
$update = $pdo->prepare('UPDATE empresas SET ultimo_acesso = CURRENT_TIMESTAMP WHERE id = ?'); $update->execute([$id]);
$_SESSION['empresa_selecionada'] = $id;
flash('success', 'Empresa selecionada. A etapa de apuração fiscal será desenvolvida nos próximos incrementos.');
redirect('index.php');
