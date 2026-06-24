<?php
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Reserva.php';

$pageTitle = 'Detalle de Reserva';
$currentPage = 'reservas-view';

$id = intval($_GET['id'] ?? 0);
$reserva = Reserva::getById($id);

if (!$reserva) {
    echo "Reserva no encontrada";
    exit;
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nombre_cliente' => $_POST['nombre_cliente'] ?? '',
        'email_cliente' => $_POST['email_cliente'] ?? '',
        'telefono_cliente' => $_POST['telefono_cliente'] ?? '',
        'num_personas' => intval($_POST['num_personas'] ?? 1),
        'fecha_tour' => $_POST['fecha_tour'] ?? null,
        'estado' => $_POST['estado'] ?? 'pendiente',
        'notas' => $_POST['notas'] ?? ''
    ];

    Reserva::update($id, $data);
    $reserva = Reserva::getById($id);
    $success = 'Reserva actualizada correctamente';
}

require_once __DIR__ . '/../layout.php';
?>

<div class="page-header">
    <h2 class="page-title">Detalle de Reserva #<?= $id ?></h2>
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

<div class="form-row">
    <div class="card" style="flex: 2;">
        <div class="card-header">
            <h3 class="card-title">Información de la Reserva</h3>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Nombre del Cliente</label>
                        <input type="text" name="nombre_cliente" class="form-control" value="<?= htmlspecialchars($reserva['nombre_cliente']) ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-control">
                            <option value="pendiente" <?= $reserva['estado'] === 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                            <option value="confirmada" <?= $reserva['estado'] === 'confirmada' ? 'selected' : '' ?>>Confirmada</option>
                            <option value="cancelada" <?= $reserva['estado'] === 'cancelada' ? 'selected' : '' ?>>Cancelada</option>
                            <option value="completada" <?= $reserva['estado'] === 'completada' ? 'selected' : '' ?>>Completada</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email_cliente" class="form-control" value="<?= htmlspecialchars($reserva['email_cliente'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Teléfono</label>
                        <input type="text" name="telefono_cliente" class="form-control" value="<?= htmlspecialchars($reserva['telefono_cliente'] ?? '') ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Número de Personas</label>
                        <input type="number" name="num_personas" class="form-control" value="<?= $reserva['num_personas'] ?>" min="1">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Fecha del Tour</label>
                        <input type="date" name="fecha_tour" class="form-control" value="<?= $reserva['fecha_tour'] ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Notas</label>
                    <textarea name="notas" class="form-control" rows="4"><?= htmlspecialchars($reserva['notas'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Guardar Cambios
                </button>
            </form>
        </div>
    </div>

    <div class="card" style="flex: 1;">
        <div class="card-header">
            <h3 class="card-title">Resumen</h3>
        </div>
        <div class="card-body">
            <p><strong>Tour:</strong><br><?= htmlspecialchars($reserva['tour_nombre'] ?? 'Tour #' . $reserva['tour_id']) ?></p>
            <p style="margin-top: 15px;"><strong>Precio Unitario:</strong><br>$<?= number_format($reserva['precio_unitario'], 2) ?></p>
            <p style="margin-top: 15px;"><strong>Total:</strong><br><strong>$<?= number_format($reserva['precio_total'], 2) ?></strong></p>
            <p style="margin-top: 15px;"><strong>Fecha de creación:</strong><br><?= date('d/m/Y H:i', strtotime($reserva['created_at'])) ?></p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>