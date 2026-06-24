<?php
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Post.php';
require_once __DIR__ . '/../../models/Categoria.php';

$pageTitle = 'Posts del Blog';
$currentPage = 'posts-index';

$search = $_GET['search'] ?? '';
$filters = [];
if ($search) $filters['search'] = $search;

$posts = Post::getAll($filters);

require_once __DIR__ . '/../layout.php';
?>

<div class="page-header">
    <h2 class="page-title">Posts del Blog</h2>
    <a href="create.php" class="btn btn-primary"><i class="fas fa-plus"></i> Nuevo Post</a>
</div>

<div class="card">
    <div class="card-header">
        <form method="GET" style="display:flex;gap:10px;flex:1;max-width:400px;">
            <input type="text" name="search" class="form-control" placeholder="Buscar posts..." value="<?= htmlspecialchars($search) ?>" style="margin:0;">
            <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-search"></i></button>
        </form>
        <div>
            <a href="?estado=publicado" class="btn btn-secondary btn-sm">Publicados</a>
            <a href="?estado=borrador" class="btn btn-secondary btn-sm">Borradores</a>
            <a href="index.php" class="btn btn-secondary btn-sm">Todos</a>
        </div>
    </div>
    <div class="card-body" style="padding:0;">
        <?php if (empty($posts)): ?>
        <div class="empty-state">
            <i class="fas fa-newspaper"></i>
            <p>No hay posts aún</p>
            <a href="create.php" class="btn btn-primary" style="margin-top:15px;display:inline-flex;">Crear primer post</a>
        </div>
        <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Categoría</th>
                    <th>Estado</th>
                    <th>Destacado</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($posts as $post): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($post['titulo']) ?></strong></td>
                    <td><?= htmlspecialchars($post['categoria_nombre'] ?? '-') ?></td>
                    <td>
                        <span class="badge badge-<?= $post['estado'] === 'publicado' ? 'success' : ($post['estado'] === 'borrador' ? 'warning' : 'secondary') ?>">
                            <?= ucfirst($post['estado']) ?>
                        </span>
                    </td>
                    <td><?= $post['destacado'] ? '<i class="fas fa-star" style="color:var(--warning)"></i>' : '-' ?></td>
                    <td><?= $post['fecha_publicacion'] ? date('d/m/Y', strtotime($post['fecha_publicacion'])) : date('d/m/Y', strtotime($post['created_at'])) ?></td>
                    <td>
                        <div class="actions-cell">
                            <a href="edit.php?id=<?= $post['id'] ?>" class="btn-icon btn-icon-primary" title="Editar"><i class="fas fa-edit"></i></a>
                            <a href="delete.php?id=<?= $post['id'] ?>" class="btn-icon btn-icon-danger" title="Eliminar" onclick="return confirm('¿Eliminar este post?')"><i class="fas fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>
