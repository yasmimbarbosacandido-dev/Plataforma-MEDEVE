<?php
include '../config.php';



include '../includes/auth.php';
include '../includes/header.php';
include '../includes/menu.php';
?>

<div class="row">
    <div class="col-md-12">
        <h2 class="mb-4"><i class="bi bi-speedometer2 text-primary"></i> Dashboard - Bem-vindo, <?php echo ucfirst($_SESSION['usuario']); ?> (<?php echo ucfirst($_SESSION['perfil']); ?>)</h2>
        <?php if ($_SESSION['perfil'] == 'empresa' || $_SESSION['perfil'] == 'proprietario'): ?>
        <div class="d-flex gap-2 mb-4">
            <a href="contas.php?act=listar" class="btn btn-outline-primary">
                <i class="bi bi-list-ul"></i> Gerenciar Contas
            </a>
            <a href="contas.php?act=cadastrar" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Nova Conta (Mensalidade etc.)
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>


<!-- Cards Resumo (Aula 6) -->
<div class="row mb-5">
    <?php 
    $total_receber = 0;
    $total_pagar = 0;
foreach ($GLOBALS['contas'] as $conta) {
        if ($conta['tipo'] == 'Receber') $total_receber += $conta['valor'];
        else $total_pagar += $conta['valor'];
    }

    $saldo = $total_receber - $total_pagar;
    ?>
    <div class="col-md-4">
        <div class="card text-bg-success">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-arrow-up-circle"></i> A Receber</h5>
                <h3>R$ <?php echo number_format($total_receber, 2, ',', '.'); ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-bg-warning">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-arrow-down-circle"></i> A Pagar</h5>
                <h3>R$ <?php echo number_format($total_pagar, 2, ',', '.'); ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-bg-info <?php echo $saldo >= 0 ? 'text-bg-success' : 'text-bg-danger'; ?>">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-cash-stack"></i> Saldo</h5>
                <h3>R$ <?php echo number_format($saldo, 2, ',', '.'); ?></h3>
            </div>
        </div>
    </div>
</div>

<!-- Preview Contas (Aula 2 foreach) -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-list-ul"></i> Últimas Contas</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Descrição</th>
                                <th>Valor</th>
                                <th>Tipo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($GLOBALS['contas'], -5) as $conta): ?>

                            <tr class="<?php echo $conta['tipo']=='Receber' ? 'table-success' : 'table-warning'; ?>">
                                <td><?php echo $conta['id']; ?></td>
                                <td><?php echo $conta['descricao']; ?></td>
                                <td>R$ <?php echo number_format($conta['valor'], 2, ',', '.'); ?></td>
                                <td><span class="badge bg-<?php echo $conta['tipo']=='Receber' ? 'success' : 'warning'; ?>"><?php echo $conta['tipo']; ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>


