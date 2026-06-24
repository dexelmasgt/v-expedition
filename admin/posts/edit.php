<?php
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Post.php';
require_once __DIR__ . '/../../models/Categoria.php';

$id = $_GET['id'] ?? 0;
$post = Post::getById($id);

if (!$post) {
    redirect(ADMIN_URL . '/posts/index.php');
}

$pageTitle = 'Editar Post: ' . $post['titulo'];
$currentPage = 'posts-edit';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'titulo' => $_POST['titulo'] ?? '',
        'slug' => $_POST['slug'] ?? '',
        'resumen' => $_POST['resumen'] ?? '',
        'contenido' => $_POST['contenido'] ?? '',
        'imagen_destacada' => $_POST['imagen_destacada'] ?? '',
        'categoria_id' => $_POST['categoria_id'] ?: null,
        'autor' => $_POST['autor'] ?? 'V-Expedition',
        'destacado' => isset($_POST['destacado']) ? 1 : 0,
        'estado' => $_POST['estado'] ?? 'borrador',
        'meta_titulo' => $_POST['meta_titulo'] ?? '',
        'meta_descripcion' => $_POST['meta_descripcion'] ?? '',
        'fecha_publicacion' => $_POST['fecha_publicacion'] ?: null,
    ];

    if (empty($data['titulo'])) {
        $error = 'El título es obligatorio';
    } else {
        Post::update($id, $data);
        if (!empty($_POST['tags'])) {
            Post::setTags($id, $_POST['tags']);
        }
        redirect(ADMIN_URL . '/posts/index.php');
    }
}

$categorias = Categoria::getAll();

require_once __DIR__ . '/../layout.php';
?>

<div class="page-header">
    <h2 class="page-title">Editar Post</h2>
    <a href="index.php" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Volver</a>
</div>

<?php if ($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">
    <div class="form-row" style="margin-bottom:30px;">
        <div class="card" style="flex:2;">
            <div class="card-header"><h3 class="card-title">Contenido</h3></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Título *</label>
                    <input type="text" name="titulo" class="form-control" id="titulo" required value="<?= htmlspecialchars($post['titulo']) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control" id="slug" value="<?= htmlspecialchars($post['slug']) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Resumen</label>
                    <textarea name="resumen" class="form-control" rows="3"><?= htmlspecialchars($post['resumen'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Contenido</label>
                    <textarea name="contenido" class="form-control" rows="15" style="font-family:monospace;"><?= htmlspecialchars($post['contenido'] ?? '') ?></textarea>
                </div>
            </div>
        </div>
        <div style="flex:1;display:flex;flex-direction:column;gap:20px;">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Publicación</h3></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-control">
                            <option value="borrador" <?= $post['estado'] === 'borrador' ? 'selected' : '' ?>>Borrador</option>
                            <option value="publicado" <?= $post['estado'] === 'publicado' ? 'selected' : '' ?>>Publicado</option>
                            <option value="archivado" <?= $post['estado'] === 'archivado' ? 'selected' : '' ?>>Archivado</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Fecha de publicación</label>
                        <input type="datetime-local" name="fecha_publicacion" class="form-control" value="<?= $post['fecha_publicacion'] ? date('Y-m-d\TH:i', strtotime($post['fecha_publicacion'])) : '' ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label" style="display:flex;align-items:center;gap:10px;cursor:pointer;">
                            <input type="checkbox" name="destacado" value="1" <?= $post['destacado'] ? 'checked' : '' ?>> Destacar este post
                        </label>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header"><h3 class="card-title">Categoría</h3></div>
                <div class="card-body">
                    <select name="categoria_id" class="form-control">
                        <option value="">Sin categoría</option>
                        <?php foreach ($categorias as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $post['categoria_id'] == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="card">
                <div class="card-header"><h3 class="card-title">Imagen Destacada</h3></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">URL de la imagen</label>
                        <input type="text" name="imagen_destacada" class="form-control" value="<?= htmlspecialchars($post['imagen_destacada'] ?? '') ?>">
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header"><h3 class="card-title">Meta Tags (SEO)</h3></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Meta Título</label>
                        <input type="text" name="meta_titulo" class="form-control" value="<?= htmlspecialchars($post['meta_titulo'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Meta Descripción</label>
                        <textarea name="meta_descripcion" class="form-control" rows="3"><?= htmlspecialchars($post['meta_descripcion'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar Cambios</button>
</form>

<?php require_once __DIR__ . '/../footer.php'; ?>
