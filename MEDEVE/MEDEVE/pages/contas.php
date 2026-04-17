<?php
include '../config.php';
include '../includes/auth.php';
include '../includes/header.php';
include '../includes/menu.php';

$perfil = $_SESSION['perfil'];
$mensagem = '';
$act = $_GET['act'] ?? 'listar';

// CRUD Operations
if ($_POST) {
    $descricao = trim($_POST['descricao']);
    $valor = floatval($_POST['valor']);
    $tipo = $_POST['tipo'];
    
    if ($act == 'cadastrar' && ($perfil == 'empresa' || $perfil == 'proprietario')) {
        $nova_conta = ['id' => gerarId(), 'descricao' => $descricao, 'valor' => $valor, 'tipo' => $tipo];
        $GLOBALS['contas'][] = $nova_conta;
include '../save_data.php';



        $mensagem = '<div class="alert alert-success">Conta cadastrada! Veja nas Últimas Contas do Dashboard.</div>';
        $act = 'listar';
    } elseif ($act == 'editar' && isset($_GET['id']) && ($perfil == 'empresa' || $perfil == 'proprietario')) {
        $id = intval($_GET['id']);
        foreach ($GLOBALS['contas'] as &$conta) {
            if ($conta['id'] == $id) {
                $conta['descricao'] = $descricao;
                $conta['valor'] = $valor;
                $conta['tipo'] = $tipo;
                break;
            }
        }
        include '../save_data.php';

        $mensagem = '<div class="alert alert-success">Conta atualizada!</div>';
        $act = 'listar';
    } elseif ($act == 'excluir' && isset($_GET['id']) && ($perfil == 'empresa' || $perfil == 'proprietario')) {
        $id = intval($_GET['id']);
        $GLOBALS['contas'] = array_filter($GLOBALS['contas'], fn($c) => $c['id'] != $id);
        $GLOBALS['contas'] = array_values($GLOBALS['contas']);
        include '../save_data.php';

        $mensagem = '<div class="alert alert-success">Conta excluída!</div>';
        $act = 'listar';
    }
}


// Busca para editar
$conta_edit = null;
if ($act == 'editar' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $conta_edit = current(array_filter($GLOBALS['contas'], fn($c) => $c['id'] == $id)) ?: null;

    if (!$conta_edit) $act = 'listar';
}
?>

<?php if ($mensagem): echo $mensagem; endif; ?>

<?php if ($act == 'listar'): ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="bi bi-receipt text-primary"></i> Contas (<?php echo count($contas); ?> total)</h3>
    <?php if ($perfil == 'empresa' || $perfil == 'proprietario'): ?>
        <a href="?act=cadastrar" class="btn btn-success"><i class="bi bi-plus-lg"></i> Nova Conta</a>
    <?php endif; ?>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Descrição</th>
                <th>Valor</th>
                <th>Tipo</th>
                <?php if ($perfil == 'empresa' || $perfil == 'proprietario'): ?>
                    <th>Ações</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($contas as $conta): ?>
            <tr class="<?php echo $conta['tipo']=='Receber' ? 'table-success' : 'table-warning'; ?>">
                <td><?php echo $conta['id']; ?></td>
                <td><?php echo htmlspecialchars($conta['descricao']); ?></td>
                <td>R$ <?php echo number_format($conta['valor'], 2, ',', '.'); ?></td>
                <td><span class="badge bg-<?php echo $conta['tipo']=='Receber' ? 'success' : 'warning'; ?>">
                    <?php echo $conta['tipo']; ?></span></td>
                <?php if ($perfil == 'empresa' || $perfil == 'proprietario'): ?>
                <td>
                    <a href="?act=editar&id=<?php echo $conta['id']; ?>" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <a href="?act=excluir&id=<?php echo $conta['id']; ?>" class="btn btn-sm btn-outline-danger" 
                       onclick="return confirm('Confirmar exclusão?')">
                        <i class="bi bi-trash"></i>
                    </a>
                </td>
                <?php endif; ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php elseif ($act == 'cadastrar' || $act == 'editar'): ?>
<?php if ($perfil != 'cliente'): // Restrict ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <h3 class="mb-4">
            <i class="bi bi-<?php echo $act=='cadastrar' ? 'plus-circle' : 'pencil'; ?> text-<?php echo $act=='cadastrar' ? 'success' : 'primary'; ?>"></i> 
            <?php echo $act=='cadastrar' ? 'Cadastrar' : 'Editar'; ?> Conta
        </h3>
        <div class="card">
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="act" value="<?php echo $act; ?>">
                    <?php if ($act == 'editar'): ?>
                        <input type="hidden" name="id" value="<?php echo $conta_edit['id']; ?>">
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">Descrição</label>
                        <input type="text" class="form-control" name="descricao" required 
                               value="<?php echo $conta_edit['descricao'] ?? ''; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Valor (R$)</label>
                        <input type="number" step="0.01" class="form-control" name="valor" required 
                               value="<?php echo $conta_edit['valor'] ?? ''; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipo</label>
                        <select class="form-select" name="tipo" required>
                            <option value="Receber" <?php echo ($conta_edit['tipo'] ?? '') == 'Receber' ? 'selected' : ''; ?>>Receber</option>
                            <option value="Pagar" <?php echo ($conta_edit['tipo'] ?? '') == 'Pagar' ? 'selected' : ''; ?>>Pagar</option>
                        </select>
                    </div>
        <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-<?php echo $act=='cadastrar' ? 'success' : 'primary'; ?>">
                            <i class="bi bi-check-lg"></i> <?php echo $act=='cadastrar' ? 'Cadastrar' : 'Atualizar'; ?>
                        </button>
                        <a href="?act=listar" class="btn btn-secondary"><i class="bi bi-list-ul"></i> Listar Contas</a>
                    </div>


                </form>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
<div class="alert alert-warning">Acesso negado para seu perfil.</div>
<?php endif; ?>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>

