<?php
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tour.php';

$pageTitle = 'Gestión de Tours';
$currentPage = 'tours-index';

require_once __DIR__ . '/../layout.php';

$filter = [];
if (isset($_GET['estado']) && $_GET['estado']) {
    $filter['estado'] = $_GET['estado'];
}
if (isset($_GET['destino']) && $_GET['destino']) {
    $filter['destino'] = $_GET['destino'];
}

$tours = Tour::getAll($filter);
$destinos = Tour::getDestinos();
?>

<div class="page-header">
    <h2 class="page-title">Tours</h2>
    <a href="create.php" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nuevo Tour
    </a>
</div>

<div class="card" style="margin-bottom: 20px;">
    <div class="card-body">
        <form method="GET" style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 200px;">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-control">
                    <option value="">Todos</option>
                    <option value="activo" <?= ($filter['estado'] ?? '') === 'activo' ? 'selected' : '' ?>>Activo</option>
                    <option value="inactivo" <?= ($filter['estado'] ?? '') === 'inactivo' ? 'selected' : '' ?>>Inactivo</option>
                </select>
            </div>
            <div style="flex: 1; min-width: 200px;">
                <label class="form-label">Destino</label>
                <select name="destino" class="form-control">
                    <option value="">Todos</option>
                    <?php foreach ($destinos as $dest): ?>
                    <option value="<?= $dest ?>" <?= ($filter['destino'] ?? '') === $dest ? 'selected' : '' ?>><?= $dest ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-secondary">Filtrar</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding: 0;">
        <?php if (empty($tours)): ?>
        <div class="empty-state">
            <i class="fas fa-map-marked-alt"></i>
            <p>No hay tours configurados</p>
            <a href="create.php" class="btn btn-primary btn-sm">Crear Primer Tour</a>
        </div>
        <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Orden</th>
                    <th>Título</th>
                    <th>Destino</th>
                    <th>Precio</th>
                    <th>Duración</th>
                    <th>Destacado</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tours as $tour): ?>
                <tr>
                    <td><?= $tour['orden'] ?></td>
                    <td><strong><?= htmlspecialchars($tour['titulo']) ?></strong></td>
                    <td><?= htmlspecialchars($tour['destino'] ?? '-') ?></td>
                    <td>$<?= number_format($tour['precio'], 2) ?></td>
                    <td><?= htmlspecialchars($tour['duracion'] ?? '-') ?></td>
                    <td>
                        <?php if ($tour['destacado']): ?>
                        <span class="badge badge-success"><i class="fas fa-star"></i> Sí</span>
                        <?php else: ?>
                        <span class="badge badge-secondary">No</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="badge badge-<?= $tour['estado'] === 'activo' ? 'success' : 'secondary' ?>">
                            <?= ucfirst($tour['estado']) ?>
                        </span>
                    </td>
                    <td>
                        <div class="actions-cell">
                            <a href="edit.php?id=<?= $tour['id'] ?>" class="btn-icon btn-icon-primary" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="delete.php?id=<?= $tour['id'] ?>" class="btn-icon btn-icon-danger" title="Eliminar" onclick="return confirm('¿Estás seguro de eliminar este tour?');">
                                <i class="fas fa-trash"></i>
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