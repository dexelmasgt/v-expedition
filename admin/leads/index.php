<?php
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Lead.php';

$pageTitle = 'Leads';
$currentPage = 'leads-index';

require_once __DIR__ . '/../layout.php';

$filter = [];
if (isset($_GET['estado']) && $_GET['estado']) {
    $filter['estado'] = $_GET['estado'];
}
if (isset($_GET['fuente']) && $_GET['fuente']) {
    $filter['fuente'] = $_GET['fuente'];
}

$leads = Lead::getAll($filter);
?>

<div class="page-header">
    <h2 class="page-title">Leads / Contactos</h2>
</div>

<div class="stats-grid" style="margin-bottom: 30px;">
    <?php $stats = Lead::getEstadisticas(); ?>
    <div class="stat-card">
        <div class="stat-card-header">
            <span class="stat-card-title">Total Leads</span>
            <div class="stat-card-icon primary"><i class="fas fa-users"></i></div>
        </div>
        <div class="stat-card-value"><?= array_sum(array_column($leads, 1)) ?: 0 ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-card-header">
            <span class="stat-card-title">Nuevos</span>
            <div class="stat-card-icon warning"><i class="fas fa-user-plus"></i></div>
        </div>
        <div class="stat-card-value"><?= $stats['por_estado']['nuevo'] ?? 0 ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-card-header">
            <span class="stat-card-title">Convertidos</span>
            <div class="stat-card-icon success"><i class="fas fa-check-circle"></i></div>
        </div>
        <div class="stat-card-value"><?= $stats['por_estado']['convertido'] ?? 0 ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-card-header">
            <span class="stat-card-title">Últimos 30 días</span>
            <div class="stat-card-icon info"><i class="fas fa-calendar"></i></div>
        </div>
        <div class="stat-card-value"><?= $stats['ultimos_30_dias'] ?? 0 ?></div>
    </div>
</div>

<div class="card" style="margin-bottom: 20px;">
    <div class="card-body">
        <form method="GET" style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 200px;">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-control">
                    <option value="">Todos</option>
                    <option value="nuevo" <?= ($filter['estado'] ?? '') === 'nuevo' ? 'selected' : '' ?>>Nuevo</option>
                    <option value="contactado" <?= ($filter['estado'] ?? '') === 'contactado' ? 'selected' : '' ?>>Contactado</option>
                    <option value="procesando" <?= ($filter['estado'] ?? '') === 'procesando' ? 'selected' : '' ?>>Procesando</option>
                    <option value="convertido" <?= ($filter['estado'] ?? '') === 'convertido' ? 'selected' : '' ?>>Convertido</option>
                    <option value="perdido" <?= ($filter['estado'] ?? '') === 'perdido' ? 'selected' : '' ?>>Perdido</option>
                </select>
            </div>
            <div style="flex: 1; min-width: 200px;">
                <label class="form-label">Fuente</label>
                <select name="fuente" class="form-control">
                    <option value="">Todas</option>
                    <option value="web" <?= ($filter['fuente'] ?? '') === 'web' ? 'selected' : '' ?>>Web</option>
                    <option value="whatsapp" <?= ($filter['fuente'] ?? '') === 'whatsapp' ? 'selected' : '' ?>>WhatsApp</option>
                    <option value="facebook" <?= ($filter['fuente'] ?? '') === 'facebook' ? 'selected' : '' ?>>Facebook</option>
                    <option value="instagram" <?= ($filter['fuente'] ?? '') === 'instagram' ? 'selected' : '' ?>>Instagram</option>
                    <option value="referido" <?= ($filter['fuente'] ?? '') === 'referido' ? 'selected' : '' ?>>Referido</option>
                </select>
            </div>
            <button type="submit" class="btn btn-secondary">Filtrar</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding: 0;">
        <?php if (empty($leads)): ?>
        <div class="empty-state">
            <i class="fas fa-users"></i>
            <p>No hay leads registrados</p>
        </div>
        <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Email / Teléfono</th>
                    <th>Tour de Interés</th>
                    <th>Fuente</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($leads as $lead): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($lead['nombre']) ?></strong></td>
                    <td>
                        <?php if ($lead['email']): ?><?= htmlspecialchars($lead['email']) ?><br><?php endif; ?>
                        <?php if ($lead['telefono']): ?><small><?= htmlspecialchars($lead['telefono']) ?></small><?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($lead['tour_interes'] ?? '-') ?></td>
                    <td>
                        <span class="badge badge-<?= $lead['fuente'] === 'web' ? 'info' : ($lead['fuente'] === 'whatsapp' ? 'success' : 'secondary') ?>">
                            <?= ucfirst($lead['fuente']) ?>
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-<?= 
                            $lead['estado'] === 'nuevo' ? 'warning' : 
                            ($lead['estado'] === 'convertido' ? 'success' : 
                            ($lead['estado'] === 'perdido' ? 'danger' : 'secondary')) ?>">
                            <?= ucfirst($lead['estado']) ?>
                        </span>
                    </td>
                    <td><?= date('d/m/Y', strtotime($lead['created_at'])) ?></td>
                    <td>
                        <div class="actions-cell">
                            <a href="view.php?id=<?= $lead['id'] ?>" class="btn-icon btn-icon-primary" title="Ver/Editar">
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