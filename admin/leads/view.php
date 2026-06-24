<?php
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Lead.php';
require_once __DIR__ . '/../../models/Reserva.php';

$pageTitle = 'Detalle del Lead';
$currentPage = 'leads-view';

$id = intval($_GET['id'] ?? 0);
$lead = Lead::getById($id);

if (!$lead) {
    echo "Lead no encontrado";
    exit;
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nombre' => $_POST['nombre'] ?? '',
        'email' => $_POST['email'] ?? '',
        'telefono' => $_POST['telefono'] ?? '',
        'pais' => $_POST['pais'] ?? '',
        'tour_interes' => $_POST['tour_interes'] ?? '',
        'mensaje' => $_POST['mensaje'] ?? '',
        'fuente' => $_POST['fuente'] ?? 'web',
        'estado' => $_POST['estado'] ?? 'nuevo',
        'notas' => $_POST['notas'] ?? ''
    ];

    Lead::update($id, $data);
    $lead = Lead::getById($id);
    $success = 'Lead actualizado correctamente';
}

$reservas = Reserva::getByLeadId($id);

require_once __DIR__ . '/../layout.php';
?>

<div class="page-header">
    <h2 class="page-title">Detalle del Lead</h2>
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

<div class="form-row" style="margin-bottom: 30px;">
    <div class="card" style="flex: 2;">
        <div class="card-header">
            <h3 class="card-title">Información del Contacto</h3>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($lead['nombre']) ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-control">
                            <option value="nuevo" <?= $lead['estado'] === 'nuevo' ? 'selected' : '' ?>>Nuevo</option>
                            <option value="contactado" <?= $lead['estado'] === 'contactado' ? 'selected' : '' ?>>Contactado</option>
                            <option value="procesando" <?= $lead['estado'] === 'procesando' ? 'selected' : '' ?>>Procesando</option>
                            <option value="convertido" <?= $lead['estado'] === 'convertido' ? 'selected' : '' ?>>Convertido</option>
                            <option value="perdido" <?= $lead['estado'] === 'perdido' ? 'selected' : '' ?>>Perdido</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($lead['email'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Teléfono</label>
                        <input type="text" name="telefono" class="form-control" value="<?= htmlspecialchars($lead['telefono'] ?? '') ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">País</label>
                        <input type="text" name="pais" class="form-control" value="<?= htmlspecialchars($lead['pais'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Fuente</label>
                        <select name="fuente" class="form-control">
                            <option value="web" <?= $lead['fuente'] === 'web' ? 'selected' : '' ?>>Web</option>
                            <option value="whatsapp" <?= $lead['fuente'] === 'whatsapp' ? 'selected' : '' ?>>WhatsApp</option>
                            <option value="facebook" <?= $lead['fuente'] === 'facebook' ? 'selected' : '' ?>>Facebook</option>
                            <option value="instagram" <?= $lead['fuente'] === 'instagram' ? 'selected' : '' ?>>Instagram</option>
                            <option value="referido" <?= $lead['fuente'] === 'referido' ? 'selected' : '' ?>>Referido</option>
                            <option value="otro" <?= $lead['fuente'] === 'otro' ? 'selected' : '' ?>>Otro</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Tour de Interés</label>
                    <input type="text" name="tour_interes" class="form-control" value="<?= htmlspecialchars($lead['tour_interes'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Mensaje</label>
                    <textarea class="form-control" rows="3" readonly><?= htmlspecialchars($lead['mensaje'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Notas Internas</label>
                    <textarea name="notas" class="form-control" rows="4" placeholder="Notas sobre el lead..."><?= htmlspecialchars($lead['notas'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Guardar Cambios
                </button>
            </form>
        </div>
    </div>

    <div class="card" style="flex: 1;">
        <div class="card-header">
            <h3 class="card-title">Datos Adicionales</h3>
        </div>
        <div class="card-body">
            <p><strong>Fecha de registro:</strong><br><?= date('d/m/Y H:i', strtotime($lead['created_at'])) ?></p>
            <p style="margin-top: 15px;"><strong>Última actualización:</strong><br><?= date('d/m/Y H:i', strtotime($lead['updated_at'])) ?></p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Reservas Asociadas</h3>
    </div>
    <div class="card-body" style="padding: 0;">
        <?php if (empty($reservas)): ?>
        <div class="empty-state">
            <p>No hay reservas para este lead</p>
        </div>
        <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Tour</th>
                    <th>Fecha</th>
                    <th>Personas</th>
                    <th>Total</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reservas as $res): ?>
                <tr>
                    <td><?= htmlspecialchars($res['tour_nombre'] ?? 'Tour #' . $res['tour_id']) ?></td>
                    <td><?= $res['fecha_tour'] ? date('d/m/Y', strtotime($res['fecha_tour'])) : '-' ?></td>
                    <td><?= $res['num_personas'] ?></td>
                    <td>$<?= number_format($res['precio_total'], 2) ?></td>
                    <td>
                        <span class="badge badge-<?= 
                            $res['estado'] === 'confirmada' ? 'success' : 
                            ($res['estado'] === 'cancelada' ? 'danger' : 'warning') ?>">
                            <?= ucfirst($res['estado']) ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>