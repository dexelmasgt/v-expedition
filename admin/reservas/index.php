<?php
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Reserva.php';
require_once __DIR__ . '/../../models/Tour.php';

$pageTitle = 'Reservas';
$currentPage = 'reservas-index';

require_once __DIR__ . '/../layout.php';

$filter = [];
if (isset($_GET['estado']) && $_GET['estado']) {
    $filter['estado'] = $_GET['estado'];
}
if (isset($_GET['fechaDesde']) && $_GET['fechaDesde']) {
    $filter['fechaDesde'] = $_GET['fechaDesde'];
}
if (isset($_GET['fechaHasta']) && $_GET['fechaHasta']) {
    $filter['fechaHasta'] = $_GET['fechaHasta'];
}

$reservas = Reserva::getAll($filter);
$stats = Reserva::getEstadisticas();
?>

<div class="page-header">
    <h2 class="page-title">Reservas</h2>
</div>

<div class="stats-grid" style="margin-bottom: 30px;">
    <div class="stat-card">
        <div class="stat-card-header">
            <span class="stat-card-title">Pendientes</span>
            <div class="stat-card-icon warning"><i class="fas fa-clock"></i></div>
        </div>
        <div class="stat-card-value"><?= $stats['por_estado']['pendiente']['cantidad'] ?? 0 ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-card-header">
            <span class="stat-card-title">Confirmadas</span>
            <div class="stat-card-icon success"><i class="fas fa-check"></i></div>
        </div>
        <div class="stat-card-value"><?= $stats['por_estado']['confirmada']['cantidad'] ?? 0 ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-card-header">
            <span class="stat-card-title">Canceladas</span>
            <div class="stat-card-icon danger"><i class="fas fa-times"></i></div>
        </div>
        <div class="stat-card-value"><?= $stats['por_estado']['cancelada']['cantidad'] ?? 0 ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-card-header">
            <span class="stat-card-title">Ingresos Totales</span>
            <div class="stat-card-icon info"><i class="fas fa-dollar-sign"></i></div>
        </div>
        <div class="stat-card-value">$<?= number_format($stats['ingresos_total'] ?? 0, 0) ?></div>
    </div>
</div>

<div class="card" style="margin-bottom: 20px;">
    <div class="card-body">
        <form method="GET" style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 150px;">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-control">
                    <option value="">Todos</option>
                    <option value="pendiente" <?= ($filter['estado'] ?? '') === 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                    <option value="confirmada" <?= ($filter['estado'] ?? '') === 'confirmada' ? 'selected' : '' ?>>Confirmada</option>
                    <option value="cancelada" <?= ($filter['estado'] ?? '') === 'cancelada' ? 'selected' : '' ?>>Cancelada</option>
                    <option value="completada" <?= ($filter['estado'] ?? '') === 'completada' ? 'selected' : '' ?>>Completada</option>
                </select>
            </div>
            <div style="flex: 1; min-width: 150px;">
                <label class="form-label">Desde</label>
                <input type="date" name="fechaDesde" class="form-control" value="<?= $filter['fechaDesde'] ?? '' ?>">
            </div>
            <div style="flex: 1; min-width: 150px;">
                <label class="form-label">Hasta</label>
                <input type="date" name="fechaHasta" class="form-control" value="<?= $filter['fechaHasta'] ?? '' ?>">
            </div>
            <button type="submit" class="btn btn-secondary">Filtrar</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding: 0;">
        <?php if (empty($reservas)): ?>
        <div class="empty-state">
            <i class="fas fa-calendar-check"></i>
            <p>No hay reservas</p>
        </div>
        <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Tour</th>
                    <th>Fecha Tour</th>
                    <th>Personas</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reservas as $res): ?>
                <tr>
                    <td>#<?= $res['id'] ?></td>
                    <td><strong><?= htmlspecialchars($res['nombre_cliente']) ?></strong><br><small><?= htmlspecialchars($res['email_cliente'] ?? '') ?></small></td>
                    <td><?= htmlspecialchars($res['tour_nombre'] ?? 'Tour #' . $res['tour_id']) ?></td>
                    <td><?= $res['fecha_tour'] ? date('d/m/Y', strtotime($res['fecha_tour'])) : '-' ?></td>
                    <td><?= $res['num_personas'] ?></td>
                    <td>$<?= number_format($res['precio_total'], 2) ?></td>
                    <td>
                        <span class="badge badge-<?= 
                            $res['estado'] === 'confirmada' ? 'success' : 
                            ($res['estado'] === 'cancelada' ? 'danger' : 
                            ($res['estado'] === 'completada' ? 'info' : 'warning')) ?>">
                            <?= ucfirst($res['estado']) ?>
                        </span>
                    </td>
                    <td>
                        <div class="actions-cell">
                            <a href="view.php?id=<?= $res['id'] ?>" class="btn-icon btn-icon-primary" title="Ver/Editar">
                                <i class="fas fa-eye"></i>
                            </a>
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