<?php
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tour.php';

$pageTitle = 'Editar Tour';
$currentPage = 'tours-edit';

$id = intval($_GET['id'] ?? 0);
$tour = Tour::getById($id);

if (!$tour) {
    echo "Tour no encontrado";
    exit;
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'titulo' => $_POST['titulo'] ?? '',
        'descripcion_corta' => $_POST['descripcion_corta'] ?? '',
        'descripcion_completa' => $_POST['descripcion_completa'] ?? '',
        'precio' => floatval($_POST['precio'] ?? 0),
        'moneda' => $_POST['moneda'] ?? 'USD',
        'duracion' => $_POST['duracion'] ?? '',
        'dias' => intval($_POST['dias'] ?? 1),
        'incluye' => $_POST['incluye'] ?? '',
        'no_incluye' => $_POST['no_incluye'] ?? '',
        'itinerario' => $_POST['itinerario'] ?? '',
        'destino' => $_POST['destino'] ?? '',
        'categoria' => $_POST['categoria'] ?? '',
        'destacado' => isset($_POST['destacado']) ? 1 : 0,
        'estado' => $_POST['estado'] ?? 'activo',
        'orden' => intval($_POST['orden'] ?? 0)
    ];

    if (empty($data['titulo'])) {
        $error = 'El título es requerido';
    } else {
        Tour::update($id, $data);
        $tour = Tour::getById($id);
        $success = 'Tour actualizado correctamente';
    }
}

require_once __DIR__ . '/../layout.php';
?>

<div class="page-header">
    <h2 class="page-title">Editar Tour</h2>
    <a href="index.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Volver
    </a>
</div>

<?php if ($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<?php if ($success): ?>
<div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Título *</label>
                    <input type="text" name="titulo" class="form-control" value="<?= htmlspecialchars($tour['titulo']) ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Destino</label>
                    <input type="text" name="destino" class="form-control" value="<?= htmlspecialchars($tour['destino'] ?? '') ?>">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Descripción Corta</label>
                <textarea name="descripcion_corta" class="form-control" rows="2"><?= htmlspecialchars($tour['descripcion_corta'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Descripción Completa</label>
                <textarea name="descripcion_completa" class="form-control" rows="6"><?= htmlspecialchars($tour['descripcion_completa'] ?? '') ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Precio (USD)</label>
                    <input type="number" name="precio" class="form-control" step="0.01" min="0" value="<?= $tour['precio'] ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Moneda</label>
                    <select name="moneda" class="form-control">
                        <option value="USD" <?= ($tour['moneda'] ?? 'USD') === 'USD' ? 'selected' : '' ?>>USD - Dólar</option>
                        <option value="GTQ" <?= ($tour['moneda'] ?? 'USD') === 'GTQ' ? 'selected' : '' ?>>GTQ - Quetzal</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Duración</label>
                    <input type="text" name="duracion" class="form-control" value="<?= htmlspecialchars($tour['duracion'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Días</label>
                    <input type="number" name="dias" class="form-control" value="<?= $tour['dias'] ?? 1 ?>" min="1">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Categoría</label>
                    <select name="categoria" class="form-control">
                        <option value="">Seleccionar</option>
                        <option value="arqueologico" <?= ($tour['categoria'] ?? '') === 'arqueologico' ? 'selected' : '' ?>>Arqueológico</option>
                        <option value="naturaleza" <?= ($tour['categoria'] ?? '') === 'naturaleza' ? 'selected' : '' ?>>Naturaleza</option>
                        <option value="aventura" <?= ($tour['categoria'] ?? '') === 'aventura' ? 'selected' : '' ?>>Aventura</option>
                        <option value="cultura" <?= ($tour['categoria'] ?? '') === 'cultura' ? 'selected' : '' ?>>Cultura</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Orden</label>
                    <input type="number" name="orden" class="form-control" value="<?= $tour['orden'] ?? 0 ?>" min="0">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Incluye</label>
                <textarea name="incluye" class="form-control" rows="4"><?= htmlspecialchars($tour['incluye'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">No Incluye</label>
                <textarea name="no_incluye" class="form-control" rows="3"><?= htmlspecialchars($tour['no_incluye'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Itinerario</label>
                <textarea name="itinerario" class="form-control" rows="5"><?= htmlspecialchars($tour['itinerario'] ?? '') ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                        <input type="checkbox" name="destacado" value="1" <?= ($tour['destacado'] ?? 0) ? 'checked' : '' ?>> Mostrar en homepage
                    </label>
                </div>
                <div class="form-group">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-control">
                        <option value="activo" <?= ($tour['estado'] ?? 'activo') === 'activo' ? 'selected' : '' ?>>Activo</option>
                        <option value="inactivo" <?= ($tour['estado'] ?? 'activo') === 'inactivo' ? 'selected' : '' ?>>Inactivo</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Actualizar Tour
            </button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>