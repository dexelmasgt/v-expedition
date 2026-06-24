<?php
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Galeria.php';
require_once __DIR__ . '/../../models/Tour.php';

$pageTitle = 'Galería de Imágenes';
$currentPage = 'galeria-index';

$success = '';
$error = '';

$tours = Tour::getAll(['estado' => 'activo']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'upload' && !empty($_FILES['imagen']['name'])) {
        $uploadsDir = __DIR__ . '/../../uploads/gallery/';
        if (!is_dir($uploadsDir)) {
            mkdir($uploadsDir, 0755, true);
        }

        $ext = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];

        if (!in_array($ext, $allowed)) {
            $error = 'Formato no permitido. Usa: ' . implode(', ', $allowed);
        } else {
            $filename = uniqid('gal_') . '.' . $ext;
            $destPath = $uploadsDir . $filename;

            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $destPath)) {
                Galeria::create([
                    'titulo' => $_POST['titulo'] ?? '',
                    'descripcion' => $_POST['descripcion'] ?? '',
                    'imagen' => $filename,
                    'categoria' => $_POST['categoria'] ?? '',
                    'tour_id' => $_POST['tour_id'] ?: null,
                    'destacado' => isset($_POST['destacado']) ? 1 : 0,
                    'orden' => $_POST['orden'] ?? 0,
                ]);
                $success = 'Imagen subida correctamente';
            } else {
                $error = 'Error al subir la imagen';
            }
        }
    }
}

$imagenes = Galeria::getAll();

require_once __DIR__ . '/../layout.php';
?>

<div class="page-header">
    <h2 class="page-title">Galería de Imágenes</h2>
</div>

<?php if ($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>
<?php if ($success): ?>
<div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<div class="card" style="margin-bottom:30px;">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-upload"></i> Subir Imagen</h3></div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="upload">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Imagen *</label>
                    <input type="file" name="imagen" class="form-control" accept="image/*" required style="padding:8px;">
                </div>
                <div class="form-group">
                    <label class="form-label">Título</label>
                    <input type="text" name="titulo" class="form-control" placeholder="Título descriptivo">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Categoría</label>
                    <select name="categoria" class="form-control">
                        <option value="">General</option>
                        <option value="tours">Tours</option>
                        <option value="arqueologia">Arqueología</option>
                        <option value="naturaleza">Naturaleza</option>
                        <option value="cultura">Cultura</option>
                        <option value="gastronomia">Gastronomía</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Tour asociado</label>
                    <select name="tour_id" class="form-control">
                        <option value="">Ninguno</option>
                        <?php foreach ($tours as $tour): ?>
                        <option value="<?= $tour['id'] ?>"><?= htmlspecialchars($tour['titulo']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="2"></textarea>
                </div>
                <div style="display:flex;flex-direction:column;gap:10px;justify-content:flex-end;padding-bottom:20px;">
                    <label style="display:flex;align-items:center;gap:10px;cursor:pointer;">
                        <input type="checkbox" name="destacado" value="1"> Destacar
                    </label>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-cloud-upload-alt"></i> Subir</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Todas las Imágenes (<?= count($imagenes) ?>)</h3>
    </div>
    <div class="card-body">
        <?php if (empty($imagenes)): ?>
        <div class="empty-state">
            <i class="fas fa-images"></i>
            <p>No hay imágenes en la galería</p>
        </div>
        <?php else: ?>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:15px;">
            <?php foreach ($imagenes as $img): ?>
            <div style="border:1px solid var(--border);border-radius:8px;overflow:hidden;background:var(--white);position:relative;">
                <div style="height:160px;overflow:hidden;background:var(--light);display:flex;align-items:center;justify-content:center;">
                    <?php if ($img['imagen'] && file_exists(__DIR__ . '/../../uploads/gallery/' . $img['imagen'])): ?>
                    <img src="../../uploads/gallery/<?= $img['imagen'] ?>" alt="<?= htmlspecialchars($img['titulo'] ?? '') ?>" style="width:100%;height:100%;object-fit:cover;">
                    <?php else: ?>
                    <i class="fas fa-image" style="font-size:2rem;color:var(--gray);opacity:0.5;"></i>
                    <?php endif; ?>
                </div>
                <div style="padding:10px;">
                    <div style="font-weight:500;font-size:0.85rem;margin-bottom:4px;"><?= htmlspecialchars($img['titulo'] ?? 'Sin título') ?></div>
                    <div style="font-size:0.75rem;color:var(--gray);margin-bottom:8px;">
                        <?= $img['categoria'] ?? 'General' ?>
                        <?= $img['destacado'] ? '· ⭐ Destacada' : '' ?>
                    </div>
                    <div style="display:flex;gap:5px;">
                        <a href="delete.php?id=<?= $img['id'] ?>" class="btn btn-danger btn-sm" style="width:100%;justify-content:center;" onclick="return confirm('¿Eliminar esta imagen?')"><i class="fas fa-trash"></i> Eliminar</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>
