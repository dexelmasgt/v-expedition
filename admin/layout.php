<?php
require_once __DIR__ . '/../config/constants.php';

if (!isLoggedIn()) {
    redirect(ADMIN_URL . '/login.php');
}

$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$userName = $_SESSION['user_nombre'] ?? 'Admin';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>V-Expedition Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #2D5A27;
            --primary-dark: #1e3d1a;
            --secondary: #8B5A2B;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
            --dark: #1f2937;
            --gray: #6b7280;
            --light: #f3f4f6;
            --white: #ffffff;
            --border: #e5e7eb;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--light);
            color: var(--dark);
            min-height: 100vh;
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            background: var(--white);
            border-right: 1px solid var(--border);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 100;
        }

        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid var(--border);
            background: var(--primary);
        }

        .sidebar-header img {
            display: block;
            margin-bottom: 8px;
        }

        .sidebar-header span {
            color: rgba(255,255,255,0.7);
            font-size: 0.75rem;
        }

        .sidebar-nav {
            padding: 15px 0;
        }

        .nav-section {
            padding: 10px 20px;
            font-size: 0.7rem;
            text-transform: uppercase;
            color: var(--gray);
            font-weight: 600;
            letter-spacing: 0.05em;
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: var(--dark);
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }

        .nav-item:hover {
            background: var(--light);
            color: var(--primary);
        }

        .nav-item.active {
            background: #f0f9eb;
            color: var(--primary);
            border-left-color: var(--primary);
            font-weight: 500;
        }

        .nav-item i {
            width: 20px;
            margin-right: 10px;
            color: var(--gray);
        }

        .nav-item.active i {
            color: var(--primary);
        }

        .nav-badge {
            margin-left: auto;
            background: var(--danger);
            color: var(--white);
            font-size: 0.7rem;
            padding: 2px 8px;
            border-radius: 10px;
        }

        .main-content {
            flex: 1;
            margin-left: 260px;
            padding: 0;
        }

        .topbar {
            background: var(--white);
            border-bottom: 1px solid var(--border);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--dark);
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            background: var(--primary);
            color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
        }

        .user-name {
            font-size: 0.9rem;
            font-weight: 500;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--primary);
            color: var(--white);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        .btn-secondary {
            background: var(--white);
            color: var(--dark);
            border: 1px solid var(--border);
        }

        .btn-secondary:hover {
            background: var(--light);
        }

        .btn-danger {
            background: var(--danger);
            color: var(--white);
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 0.8rem;
        }

        .content-area {
            padding: 30px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--dark);
        }

        .card {
            background: var(--white);
            border-radius: 8px;
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .card-header {
            padding: 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--dark);
        }

        .card-body {
            padding: 20px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        .table th {
            background: var(--light);
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            color: var(--gray);
        }

        .table tbody tr:hover {
            background: #f9fafb;
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-info { background: #dbeafe; color: #1e40af; }
        .badge-secondary { background: #f3f4f6; color: #374151; }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--dark);
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 0.9rem;
            transition: border-color 0.2s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .alert-warning {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--gray);
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--white);
            border-radius: 8px;
            border: 1px solid var(--border);
            padding: 20px;
        }

        .stat-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .stat-card-title {
            font-size: 0.85rem;
            color: var(--gray);
            font-weight: 500;
        }

        .stat-card-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        .stat-card-icon.primary { background: #dbeafe; color: #1e40af; }
        .stat-card-icon.success { background: #d1fae5; color: #065f46; }
        .stat-card-icon.warning { background: #fef3c7; color: #92400e; }
        .stat-card-icon.info { background: #e0e7ff; color: #4338ca; }

        .stat-card-value {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--dark);
        }

        .stat-card-label {
            font-size: 0.8rem;
            color: var(--gray);
            margin-top: 5px;
        }

        .actions-cell {
            display: flex;
            gap: 8px;
        }

        .btn-icon {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-icon-primary { background: #dbeafe; color: #1e40af; }
        .btn-icon-primary:hover { background: #bfdbfe; }
        .btn-icon-danger { background: #fee2e2; color: #991b1b; }
        .btn-icon-danger:hover { background: #fecaca; }
        .btn-icon-success { background: #d1fae5; color: #065f46; }
        .btn-icon-success:hover { background: #a7f3d0; }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 8px;
            padding: 20px;
        }

        .pagination a {
            padding: 8px 12px;
            border: 1px solid var(--border);
            border-radius: 4px;
            text-decoration: none;
            color: var(--dark);
            font-size: 0.85rem;
        }

        .pagination a:hover,
        .pagination a.active {
            background: var(--primary);
            color: var(--white);
            border-color: var(--primary);
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                height: auto;
            }
            .main-content {
                margin-left: 0;
            }
            .form-row {
                grid-template-columns: 1fr;
            }
            .page-header {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
    <meta name="robots" content="noindex, nofollow">
</head>
<body>
    <div class="admin-wrapper">
        <aside class="sidebar">
            <div class="sidebar-header">
                <img src="../../images/logo%20v-expedition.png" alt="V-Expedition" height="28">
                <span>Panel de Administración</span>
            </div>
            <nav class="sidebar-nav">
                <div class="nav-section">Principal</div>
                <a href="dashboard.php" class="nav-item <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
                    <i class="fas fa-chart-pie"></i> Dashboard
                </a>
                
                <div class="nav-section">Gestión</div>
                <a href="tours/index.php" class="nav-item <?= in_array($currentPage, ['tours-index', 'tours-create', 'tours-edit']) ? 'active' : '' ?>">
                    <i class="fas fa-map-marked-alt"></i> Tours
                </a>
                <a href="leads/index.php" class="nav-item <?= in_array($currentPage, ['leads-index', 'leads-view']) ? 'active' : '' ?>">
                    <i class="fas fa-users"></i> Leads
                    <?php $newLeads = Lead::getNewCount(); if($newLeads > 0): ?>
                    <span class="nav-badge"><?= $newLeads ?></span>
                    <?php endif; ?>
                </a>
                <a href="reservas/index.php" class="nav-item <?= in_array($currentPage, ['reservas-index', 'reservas-view']) ? 'active' : '' ?>">
                    <i class="fas fa-calendar-check"></i> Reservas
                </a>
                
                <div class="nav-section">Contenido</div>
                <a href="posts/index.php" class="nav-item <?= in_array($currentPage, ['posts-index', 'posts-create', 'posts-edit']) ? 'active' : '' ?>">
                    <i class="fas fa-newspaper"></i> Blog
                </a>
                <a href="testimonios/index.php" class="nav-item <?= in_array($currentPage, ['testimonios-index', 'testimonios-create', 'testimonios-edit']) ? 'active' : '' ?>">
                    <i class="fas fa-comment-dots"></i> Testimonios
                </a>
                <a href="galeria/index.php" class="nav-item <?= $currentPage === 'galeria-index' ? 'active' : '' ?>">
                    <i class="fas fa-images"></i> Galería
                </a>
                
                <div class="nav-section">Sistema</div>
                <a href="config/index.php" class="nav-item <?= $currentPage === 'config-index' ? 'active' : '' ?>">
                    <i class="fas fa-cog"></i> Configuración
                </a>
                <a href="logout.php" class="nav-item">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </a>
            </nav>
        </aside>
        
        <main class="main-content">
            <header class="topbar">
                <h1 class="topbar-title"><?= $pageTitle ?? 'Dashboard' ?></h1>
                <div class="topbar-actions">
                    <a href="<?= BASE_URL ?>/public" target="_blank" class="btn btn-secondary btn-sm">
                        <i class="fas fa-external-link-alt"></i> Ver Sitio
                    </a>
                    <div class="user-info">
                        <div class="user-avatar">
                            <?= strtoupper(substr($userName, 0, 1)) ?>
                        </div>
                        <span class="user-name"><?= $userName ?></span>
                    </div>
                </div>
            </header>
            
            <div class="content-area">