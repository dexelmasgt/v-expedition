<?php
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tour.php';

$pageTitle = 'Crear Tour';
$currentPage = 'tours-create';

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
        Tour::create($data);
        $success = 'Tour creado correctamente';
    }
}

require_once __DIR__ . '/../layout.php';
?>

<div class="page-header">
    <h2 class="page-title">Crear Tour</h2>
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
                    <input type="text" name="titulo" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Destino</label>
                    <input type="text" name="destino" class="form-control" placeholder="Tikal, Semuc Champey, etc.">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Descripción Corta</label>
                <textarea name="descripcion_corta" class="form-control" rows="2" placeholder="Breve descripción para cards y listados"></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Descripción Completa</label>
                <textarea name="descripcion_completa" class="form-control" rows="6" placeholder="Descripción detallada del tour"></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Precio (USD)</label>
                    <input type="number" name="precio" class="form-control" step="0.01" min="0" value="0">
                </div>
                <div class="form-group">
                    <label class="form-label">Moneda</label>
                    <select name="moneda" class="form-control">
                        <option value="USD">USD - Dólar</option>
                        <option value="GTQ">GTQ - Quetzal</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Duración</label>
                    <input type="text" name="duracion" class="form-control" placeholder="Día completo, 5 horas, etc.">
                </div>
                <div class="form-group">
                    <label class="form-label">Días</label>
                    <input type="number" name="dias" class="form-control" value="1" min="1">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Categoría</label>
                    <select name="categoria" class="form-control">
                        <option value="">Seleccionar</option>
                        <option value="arqueologico">Arqueológico</option>
                        <option value="naturaleza">Naturaleza</option>
                        <option value="aventura">Aventura</option>
                        <option value="cultura">Cultura</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Orden</label>
                    <input type="number" name="orden" class="form-control" value="0" min="0">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Incluye</label>
                <textarea name="incluye" class="form-control" rows="4" placeholder="• Transporte&#10;• Guía certificado&#10;• Almuerzo"></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">No Incluye</label>
                <textarea name="no_incluye" class="form-control" rows="3" placeholder="• Propinas&#10;• Gastos personales"></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Itinerario</label>
                <textarea name="itinerario" class="form-control" rows="5" placeholder="Día 1: ...&#10;Día 2: ..."></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                        <input type="checkbox" name="destacado" value="1"> Mostrar en homepage
                    </label>
                </div>
                <div class="form-group">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-control">
                        <option value="activo">Activo</option>
                        <option value="inactivo">Inactivo</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Guardar Tour
            </button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>