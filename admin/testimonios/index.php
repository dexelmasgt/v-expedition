<?php
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Testimonio.php';

$pageTitle = 'Testimonios';
$currentPage = 'testimonios-index';

$testimonios = Testimonio::getAll();

require_once __DIR__ . '/../layout.php';
?>

<div class="page-header">
    <h2 class="page-title">Testimonios</h2>
    <a href="create.php" class="btn btn-primary"><i class="fas fa-plus"></i> Nuevo Testimonio</a>
</div>

<div class="card">
    <div class="card-header">
        <div style="display:flex;gap:8px;">
            <a href="?estado=pendiente" class="btn btn-secondary btn-sm">Pendientes</a>
            <a href="?estado=aprobado" class="btn btn-secondary btn-sm">Aprobados</a>
            <a href="index.php" class="btn btn-secondary btn-sm">Todos</a>
        </div>
    </div>
    <div class="card-body" style="padding:0;">
        <?php if (empty($testimonios)): ?>
        <div class="empty-state">
            <i class="fas fa-comment-dots"></i>
            <p>No hay testimonios</p>
        </div>
        <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Tour</th>
                    <th>Calificación</th>
                    <th>Estado</th>
                    <th>Destacado</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($testimonios as $t): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($t['nombre']) ?></strong></td>
                    <td><?= htmlspecialchars($t['tour_realizado'] ?? '-') ?></td>
                    <td><?= str_repeat('⭐', $t['calificacion']) ?></td>
                    <td>
                        <span class="badge badge-<?= $t['estado'] === 'aprobado' ? 'success' : ($t['estado'] === 'pendiente' ? 'warning' : 'danger') ?>">
                            <?= ucfirst($t['estado']) ?>
                        </span>
                    </td>
                    <td><?= $t['destacado'] ? '<i class="fas fa-star" style="color:var(--warning)"></i>' : '-' ?></td>
                    <td><?= date('d/m/Y', strtotime($t['created_at'])) ?></td>
                    <td>
                        <div class="actions-cell">
                            <a href="edit.php?id=<?= $t['id'] ?>" class="btn-icon btn-icon-primary" title="Editar"><i class="fas fa-edit"></i></a>
                            <a href="delete.php?id=<?= $t['id'] ?>" class="btn-icon btn-icon-danger" title="Eliminar" onclick="return confirm('¿Eliminar este testimonio?')"><i class="fas fa-trash"></i></a>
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
