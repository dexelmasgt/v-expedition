<?php
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Post.php';
require_once __DIR__ . '/../../models/Categoria.php';

$pageTitle = 'Nuevo Post';
$currentPage = 'posts-create';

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
        $postId = Post::create($data);
        if (!empty($_POST['tags'])) {
            Post::setTags($postId, $_POST['tags']);
        }
        redirect(ADMIN_URL . '/posts/index.php');
    }
}

$categorias = Categoria::getAll();

require_once __DIR__ . '/../layout.php';
?>

<div class="page-header">
    <h2 class="page-title">Nuevo Post</h2>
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
                    <input type="text" name="titulo" class="form-control" id="titulo" required value="<?= htmlspecialchars($_POST['titulo'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control" id="slug" value="<?= htmlspecialchars($_POST['slug'] ?? '') ?>">
                    <small style="color:var(--gray);">Se genera automáticamente si se deja vacío</small>
                </div>
                <div class="form-group">
                    <label class="form-label">Resumen</label>
                    <textarea name="resumen" class="form-control" rows="3"><?= htmlspecialchars($_POST['resumen'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Contenido</label>
                    <textarea name="contenido" class="form-control" rows="15" style="font-family:monospace;"><?= htmlspecialchars($_POST['contenido'] ?? '') ?></textarea>
                    <small style="color:var(--gray);">Usa HTML para dar formato (p, h2, ul, li, etc.)</small>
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
                            <option value="borrador">Borrador</option>
                            <option value="publicado">Publicar</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Fecha de publicación</label>
                        <input type="datetime-local" name="fecha_publicacion" class="form-control" value="<?= date('Y-m-d\TH:i') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label" style="display:flex;align-items:center;gap:10px;cursor:pointer;">
                            <input type="checkbox" name="destacado" value="1"> Destacar este post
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
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="card">
                <div class="card-header"><h3 class="card-title">Imagen Destacada</h3></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">URL de la imagen</label>
                        <input type="text" name="imagen_destacada" class="form-control" placeholder="https://..." value="<?= htmlspecialchars($_POST['imagen_destacada'] ?? '') ?>">
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header"><h3 class="card-title">Meta Tags (SEO)</h3></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Meta Título</label>
                        <input type="text" name="meta_titulo" class="form-control" value="<?= htmlspecialchars($_POST['meta_titulo'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Meta Descripción</label>
                        <textarea name="meta_descripcion" class="form-control" rows="3"><?= htmlspecialchars($_POST['meta_descripcion'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar Post</button>
</form>

<script>
document.getElementById('titulo')?.addEventListener('input', function() {
    const slug = document.getElementById('slug');
    if (!slug.value) {
        slug.value = this.value
            .toLowerCase()
            .replace(/[^\w\s-]/g, '')
            .replace(/[\s_]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }
});
</script>

<?php require_once __DIR__ . '/../footer.php'; ?>
