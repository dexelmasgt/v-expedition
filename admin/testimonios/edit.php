<?php
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Testimonio.php';
require_once __DIR__ . '/../../models/Tour.php';

$id = $_GET['id'] ?? 0;
$testimonio = Testimonio::getById($id);

if (!$testimonio) {
    redirect(ADMIN_URL . '/testimonios/index.php');
}

$pageTitle = 'Editar Testimonio';
$currentPage = 'testimonios-edit';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nombre' => $_POST['nombre'] ?? '',
        'pais' => $_POST['pais'] ?? '',
        'tour_realizado' => $_POST['tour_realizado'] ?? '',
        'foto' => $_POST['foto'] ?? '',
        'testimonio' => $_POST['testimonio'] ?? '',
        'calificacion' => $_POST['calificacion'] ?? 5,
        'destacado' => isset($_POST['destacado']) ? 1 : 0,
        'estado' => $_POST['estado'] ?? 'pendiente',
    ];

    if (empty($data['nombre']) || empty($data['testimonio'])) {
        $error = 'Nombre y testimonio son obligatorios';
    } else {
        Testimonio::update($id, $data);
        redirect(ADMIN_URL . '/testimonios/index.php');
    }
}

$tours = Tour::getAll(['estado' => 'activo']);

require_once __DIR__ . '/../layout.php';
?>

<div class="page-header">
    <h2 class="page-title">Editar Testimonio</h2>
    <a href="index.php" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Volver</a>
</div>

<?php if ($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">
    <div class="form-row" style="margin-bottom:30px;">
        <div class="card" style="flex:1;">
            <div class="card-header"><h3 class="card-title">Datos del Cliente</h3></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Nombre *</label>
                    <input type="text" name="nombre" class="form-control" required value="<?= htmlspecialchars($testimonio['nombre']) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">País</label>
                    <input type="text" name="pais" class="form-control" value="<?= htmlspecialchars($testimonio['pais'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Tour Realizado</label>
                    <select name="tour_realizado" class="form-control">
                        <option value="">Seleccionar...</option>
                        <?php foreach ($tours as $tour): ?>
                        <option value="<?= htmlspecialchars($tour['titulo']) ?>" <?= $testimonio['tour_realizado'] === $tour['titulo'] ? 'selected' : '' ?>><?= htmlspecialchars($tour['titulo']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Foto URL</label>
                    <input type="text" name="foto" class="form-control" value="<?= htmlspecialchars($testimonio['foto'] ?? '') ?>">
                </div>
            </div>
        </div>
        <div class="card" style="flex:1;">
            <div class="card-header"><h3 class="card-title">Testimonio</h3></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Testimonio *</label>
                    <textarea name="testimonio" class="form-control" rows="5" required><?= htmlspecialchars($testimonio['testimonio']) ?></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Calificación</label>
                    <select name="calificacion" class="form-control">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                        <option value="<?= $i ?>" <?= $testimonio['calificacion'] == $i ? 'selected' : '' ?>><?= str_repeat('⭐', $i) ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-control">
                        <option value="pendiente" <?= $testimonio['estado'] === 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                        <option value="aprobado" <?= $testimonio['estado'] === 'aprobado' ? 'selected' : '' ?>>Aprobado</option>
                        <option value="rechazado" <?= $testimonio['estado'] === 'rechazado' ? 'selected' : '' ?>>Rechazado</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" style="display:flex;align-items:center;gap:10px;cursor:pointer;">
                        <input type="checkbox" name="destacado" value="1" <?= $testimonio['destacado'] ? 'checked' : '' ?>> Destacar testimonio
                    </label>
                </div>
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar Cambios</button>
</form>

<?php require_once __DIR__ . '/../footer.php'; ?>
