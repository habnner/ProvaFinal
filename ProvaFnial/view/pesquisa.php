<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesquisar Usuários - Rede Social</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .profile-pic { width: 40px; height: 40px; object-fit: cover; }
    </style>
</head>
<body class="bg-light">

<?php include '../view/utils/nav_bar.php'; ?>

<div class="container mt-4" style="max-width: 800px;">
    <h3 class="mb-4">Pesquisar Usuários</h3>
    
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="pesquisa_controller.php" class="d-flex">
                <input type="text" name="termo" class="form-control me-2" placeholder="Digite nome ou @username" value="<?= htmlspecialchars($termo_pesquisa) ?>" required>
                <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Pesquisar</button>
            </form>
        </div>
    </div>

    <?php if ($resultados !== false): ?>
        <?php if (mysqli_num_rows($resultados) == 0): ?>
            <div class="alert alert-warning text-center">Nenhum usuário encontrado para "<?= htmlspecialchars($termo_pesquisa) ?>".</div>
        <?php else: ?>
            <ul class="list-group shadow-sm">
                <?php while ($usuario_encontrado = mysqli_fetch_assoc($resultados)): 
                    $ja_segue = verificarSeguir($_SESSION['usuario_id'], $usuario_encontrado['id']);
                ?>
                    <li class="list-group-item d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <img src="../view/utils/auth.php?id=<?= $usuario_encontrado['id'] ?>" 
                                 alt="Foto" 
                                 class="rounded-circle profile-pic me-3">
                            <div>
                                <h6 class="mb-0"><?= htmlspecialchars($usuario_encontrado['nome']) ?></h6>
                                <small class="text-muted">@<?= htmlspecialchars($usuario_encontrado['username']) ?></small>
                            </div>
                        </div>
                        
                        <?php if ($ja_segue): ?>
                            <a href="pesquisa_controller.php?acao=deixar_de_seguir&id=<?= $usuario_encontrado['id'] ?>&termo=<?= urlencode($termo_pesquisa) ?>" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-person-dash"></i> Deixar de Seguir
                            </a>
                        <?php else: ?>
                            <a href="pesquisa_controller.php?acao=seguir&id=<?= $usuario_encontrado['id'] ?>&termo=<?= urlencode($termo_pesquisa) ?>" class="btn btn-sm btn-primary">
                                <i class="bi bi-person-plus"></i> Seguir
                            </a>
                        <?php endif; ?>
                    </li>
                <?php endwhile; ?>
            </ul>
        <?php endif; ?>
    <?php endif; ?>
</div>

</body>
</html>