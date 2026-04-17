<?php
include 'config.php';
$erro = '';

if ($_POST) {
    foreach ($usuarios as $user) {
        if ($_POST['usuario'] == $user['usuario'] && $_POST['senha'] == $user['senha']) {
            $_SESSION['usuario'] = $user['usuario'];
            $_SESSION['perfil'] = $user['perfil'];
            header('Location: pages/dashboard.php');
            exit;
        }
    }
    $erro = '<div class="alert alert-danger">Usuário ou senha inválidos!</div>';
}
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/menu.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header text-center">
                <h3><i class="bi bi-shield-lock"></i> Login - MEDEVE</h3>
            </div>
            <div class="card-body">
                <?php echo $erro; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Usuário</label>
                        <input type="text" class="form-control" name="usuario" required 
                               placeholder="Ex: cliente, empresa, admin">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Senha</label>
                        <input type="password" class="form-control" name="senha" required placeholder="123">
                    </div>
                    <div class="d-grid">
                        <button class="btn btn-primary" type="submit"><i class="bi bi-box-arrow-in-right"></i> Entrar</button>
                    </div>
                </form>
                <hr>
                <small class="text-muted">
                    Teste com:<br>
                    cliente / 123 (Cliente)<br>
                    empresa / 123 (Empresa)<br>
                    admin / 123 (Proprietário)
                </small>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

