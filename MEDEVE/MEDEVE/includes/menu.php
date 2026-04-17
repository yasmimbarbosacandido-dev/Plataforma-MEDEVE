<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="pages/dashboard.php">
            <i class="bi bi-currency-dollar me-2"></i>MEDEVE
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="pages/dashboard.php"><i class="bi bi-house-door"></i> Dashboard</a>
                </li>
                <?php if (isset($_SESSION['perfil'])) { 
                    $perfil = $_SESSION['perfil'];
                    $usuario = $_SESSION['usuario'];
                ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <?php echo ucfirst($perfil); ?> (<?php echo $usuario; ?>)
                    </a>
                    <ul class="dropdown-menu">
                        <?php if ($perfil == 'cliente') { ?>
                            <li><a class="dropdown-item" href="pages/contas.php?act=listar"><i class="bi bi-eye"></i> Minhas Contas</a></li>
                        <?php } ?>
                        <?php if ($perfil == 'empresa' || $perfil == 'proprietario') { ?>
                            <li><a class="dropdown-item" href="pages/contas.php?act=listar"><i class="bi bi-list-ul"></i> Todas Contas</a></li>
                            <li><a class="dropdown-item" href="pages/contas.php?act=cadastrar"><i class="bi bi-plus-circle"></i> Cadastrar Conta</a></li>
                            <?php if ($perfil == 'proprietario') { ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="#"><i class="bi bi-people"></i> Usuários</a></li>
                            <?php } ?>
                        <?php } ?>
                    </ul>
                </li>
                <?php } ?>
                <li class="nav-item">
<a class="nav-link" href="../logout.php"><i class="bi bi-box-arrow-right"></i> Sair</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Fix path for dashboard button in pages context -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dashboardLinks = document.querySelectorAll('a[href="pages/dashboard.php"]');
    dashboardLinks.forEach(link => {
        if (window.location.pathname.includes('pages')) {
            link.href = 'dashboard.php';
        }
    });
});
</script>


