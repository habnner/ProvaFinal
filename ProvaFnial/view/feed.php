<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feed - Rede Social</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .profile-pic { width: 50px; height: 50px; object-fit: cover; }
    </style>
</head>
<body class="bg-light">

<?php include '../view/utils/nav_bar.php'; ?>

<div class="container mt-4" style="max-width: 800px;">
    
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title">Qual a boa de Hoje?</h5>
            <form method="POST" action="feed_controller.php">
                <textarea name="conteudo" class="form-control mb-2" rows="3" placeholder="Compartilhe seu pensamento..." required></textarea>
                <?php if ($erro_post): ?>
                    <div class="alert alert-danger py-2"><?= $erro_post ?></div>
                <?php endif; ?>
                <button type="submit" class="btn btn-primary w-100">Postar</button>
            </form>
        </div>
    </div>
    
    <?php if (mysqli_num_rows($posts_resultado) == 0): ?>
        <p class="text-center text-muted mt-5">Nenhum post no seu feed. Siga mais pessoas!</p>
    <?php else: ?>
        <?php while ($post = mysqli_fetch_assoc($posts_resultado)): ?>
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <img src="../view/utils/auth.php?id=<?= $post['usuario_id'] ?>" 
                             alt="Foto" 
                             class="rounded-circle profile-pic me-3">
                        <div>
                            <h6 class="mb-0"><?= htmlspecialchars($post['nome']) ?></h6>
                            <small class="text-muted">@<?= htmlspecialchars($post['username']) ?></small>
                        </div>
                        <small class="text-muted ms-auto"><?= htmlspecialchars($post['data_formatada']) ?></small>
                    </div>

                    <p class="card-text"><?= nl2br(htmlspecialchars($post['conteudo'])) ?></p>

                    <hr class="my-2">
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small"><?= $post['curtidas'] ?> Curtidas</span>
                        </div>
                        <a href="feed_controller.php?acao=curtir&post_id=<?= $post['post_id'] ?>" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-heart-fill"></i> Curtir
                        </a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php endif; ?>

</div>

</body>
</html>