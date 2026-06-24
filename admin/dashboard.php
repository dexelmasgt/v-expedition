<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Tour.php';
require_once __DIR__ . '/../models/Lead.php';
require_once __DIR__ . '/../models/Reserva.php';
require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../models/Testimonio.php';
require_once __DIR__ . '/../models/Galeria.php';
require_once __DIR__ . '/../models/Config.php';

$pageTitle = 'Dashboard';

require_once __DIR__ . '/layout.php';
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-header">
            <span class="stat-card-title">Tours Activos</span>
            <div class="stat-card-icon primary"><i class="fas fa-map-marked-alt"></i></div>
        </div>
        <div class="stat-card-value"><?= count(Tour::getAll(['estado' => 'activo'])) ?></div>
        <div class="stat-card-label">Paquetes turísticos</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-card-header">
            <span class="stat-card-title">Leads Nuevos</span>
            <div class="stat-card-icon warning"><i class="fas fa-user-plus"></i></div>
        </div>
        <div class="stat-card-value"><?= Lead::getNewCount() ?></div>
        <div class="stat-card-label">Contactos sin atender</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-card-header">
            <span class="stat-card-title">Reservas</span>
            <div class="stat-card-icon success"><i class="fas fa-calendar-check"></i></div>
        </div>
        <?php $reservasStats = Reserva::getEstadisticas(); ?>
        <div class="stat-card-value"><?= $reservasStats['por_estado']['pendiente']['cantidad'] ?? 0 ?></div>
        <div class="stat-card-label">Pendientes de confirmación</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-card-header">
            <span class="stat-card-title">Ingresos</span>
            <div class="stat-card-icon info"><i class="fas fa-dollar-sign"></i></div>
        </div>
        <div class="stat-card-value">$<?= number_format($reservasStats['ingresos_total'] ?? 0, 0) ?></div>
        <div class="stat-card-label">Total confirmado</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-card-header">
            <span class="stat-card-title">Posts</span>
            <div class="stat-card-icon primary"><i class="fas fa-newspaper"></i></div>
        </div>
        <div class="stat-card-value"><?= Post::count('publicado') ?></div>
        <div class="stat-card-label">Artículos publicados</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-card-header">
            <span class="stat-card-title">Testimonios</span>
            <div class="stat-card-icon success"><i class="fas fa-comment-dots"></i></div>
        </div>
        <div class="stat-card-value"><?= Testimonio::getPendientesCount() ?></div>
        <div class="stat-card-label">Pendientes de aprobación</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-card-header">
            <span class="stat-card-title">Galería</span>
            <div class="stat-card-icon warning"><i class="fas fa-images"></i></div>
        </div>
        <div class="stat-card-value"><?= Galeria::count() ?></div>
        <div class="stat-card-label">Imágenes almacenadas</div>
    </div>
</div>

<div class="form-row" style="margin-bottom: 30px;">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Últimos Leads</h3>
            <a href="leads/index.php" class="btn btn-secondary btn-sm">Ver Todos</a>
        </div>
        <div class="card-body" style="padding: 0;">
            <?php $leads = Lead::getAll(); $recentLeads = array_slice($leads, 0, 5); ?>
            <?php if (empty($recentLeads)): ?>
            <div class="empty-state">
                <p>No hay leads aún</p>
            </div>
            <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Tour de Interés</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentLeads as $lead): ?>
                    <tr>
                        <td><?= htmlspecialchars($lead['nombre']) ?></td>
                        <td><?= htmlspecialchars($lead['tour_interes'] ?? 'General') ?></td>
                        <td>
                            <span class="badge badge-<?= $lead['estado'] === 'nuevo' ? 'warning' : ($lead['estado'] === 'convertido' ? 'success' : 'secondary') ?>">
                                <?= ucfirst($lead['estado']) ?>
                            </span>
                        </td>
                        <td><?= date('d/m/Y', strtotime($lead['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Próximas Reservas</h3>
            <a href="reservas/index.php" class="btn btn-secondary btn-sm">Ver Todas</a>
        </div>
        <div class="card-body" style="padding: 0;">
            <?php $reservas = Reserva::getAll(['estado' => 'confirmada']); $proximas = array_slice($reservas, 0, 5); ?>
            <?php if (empty($proximas)): ?>
            <div class="empty-state">
                <p>No hay reservas confirmadas</p>
            </div>
            <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Tour</th>
                        <th>Fecha</th>
                        <th>Personas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($proximas as $res): ?>
                    <tr>
                        <td><?= htmlspecialchars($res['nombre_cliente']) ?></td>
                        <td><?= htmlspecialchars($res['tour_nombre'] ?? 'Tour #' . $res['tour_id']) ?></td>
                        <td><?= $res['fecha_tour'] ? date('d/m/Y', strtotime($res['fecha_tour'])) : '-' ?></td>
                        <td><?= $res['num_personas'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Tours Destacados</h3>
        <a href="tours/index.php" class="btn btn-secondary btn-sm">Gestionar Tours</a>
    </div>
    <div class="card-body" style="padding: 0;">
        <?php $tours = Tour::getDestacados(6); ?>
        <?php if (empty($tours)): ?>
        <div class="empty-state">
            <p>No hay tours configurados</p>
        </div>
        <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Destino</th>
                    <th>Precio</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tours as $tour): ?>
                <tr>
                    <td><?= htmlspecialchars($tour['titulo']) ?></td>
                    <td><?= htmlspecialchars($tour['destino'] ?? '-') ?></td>
                    <td>$<?= number_format($tour['precio'], 2) ?></td>
                    <td>
                        <span class="badge badge-<?= $tour['estado'] === 'activo' ? 'success' : 'secondary' ?>">
                            <?= ucfirst($tour['estado']) ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>