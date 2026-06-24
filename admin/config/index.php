<?php
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Config.php';

$pageTitle = 'Configuración';
$currentPage = 'config-index';

$success = '';
$error = '';

$config = Config::getAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'empresa_nombre' => $_POST['empresa_nombre'] ?? '',
        'empresa_email' => $_POST['empresa_email'] ?? '',
        'empresa_telefono' => $_POST['empresa_telefono'] ?? '',
        'empresa_direccion' => $_POST['empresa_direccion'] ?? '',
        'whatsapp_numero' => $_POST['whatsapp_numero'] ?? '',
        'whatsapp_mensaje' => $_POST['whatsapp_mensaje'] ?? '',
        'whatsapp_activo' => isset($_POST['whatsapp_activo']) ? '1' : '0',
        'chat_activo' => isset($_POST['chat_activo']) ? '1' : '0',
        'chat_titulo' => $_POST['chat_titulo'] ?? '',
        'facebook_url' => $_POST['facebook_url'] ?? '',
        'instagram_url' => $_POST['instagram_url'] ?? '',
        'meta_descripcion' => $_POST['meta_descripcion'] ?? ''
    ];

    Config::saveMultiple($data);
    $config = Config::getAll();
    $success = 'Configuración guardada correctamente';
}

require_once __DIR__ . '/../layout.php';
?>

<div class="page-header">
    <h2 class="page-title">Configuración del Sitio</h2>
</div>

<?php if ($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<?php if ($success): ?>
<div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<form method="POST">
    <div class="form-row" style="margin-bottom: 30px;">
        <div class="card" style="flex: 1;">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-building"></i> Datos de la Empresa</h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Nombre de la Empresa</label>
                    <input type="text" name="empresa_nombre" class="form-control" value="<?= htmlspecialchars($config['empresa_nombre'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Email de Contacto</label>
                    <input type="email" name="empresa_email" class="form-control" value="<?= htmlspecialchars($config['empresa_email'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="empresa_telefono" class="form-control" value="<?= htmlspecialchars($config['empresa_telefono'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Dirección</label>
                    <input type="text" name="empresa_direccion" class="form-control" value="<?= htmlspecialchars($config['empresa_direccion'] ?? '') ?>">
                </div>
            </div>
        </div>

        <div class="card" style="flex: 1;">
            <div class="card-header">
                <h3 class="card-title"><i class="fab fa-whatsapp"></i> WhatsApp Flotante</h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label" style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                        <input type="checkbox" name="whatsapp_activo" value="1" <?= ($config['whatsapp_activo'] ?? '0') === '1' ? 'checked' : '' ?>> Activar botón flotante de WhatsApp
                    </label>
                </div>
                <div class="form-group">
                    <label class="form-label">Número de WhatsApp (sin +)</label>
                    <input type="text" name="whatsapp_numero" class="form-control" placeholder="50212345678" value="<?= htmlspecialchars($config['whatsapp_numero'] ?? '') ?>">
                    <small style="color: var(--gray);">Ejemplo: 50212345678 (sin espacios ni símbolos)</small>
                </div>
                <div class="form-group">
                    <label class="form-label">Mensaje Automático</label>
                    <textarea name="whatsapp_mensaje" class="form-control" rows="3"><?= htmlspecialchars($config['whatsapp_mensaje'] ?? '') ?></textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="form-row" style="margin-bottom: 30px;">
        <div class="card" style="flex: 1;">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-comments"></i> Chat Interno</h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label" style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                        <input type="checkbox" name="chat_activo" value="1" <?= ($config['chat_activo'] ?? '0') === '1' ? 'checked' : '' ?>> Activar chat en el sitio público
                    </label>
                </div>
                <div class="form-group">
                    <label class="form-label">Título del Chat</label>
                    <input type="text" name="chat_titulo" class="form-control" value="<?= htmlspecialchars($config['chat_titulo'] ?? '') ?>">
                </div>
            </div>
        </div>

        <div class="card" style="flex: 1;">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-share-alt"></i> Redes Sociales</h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Facebook URL</label>
                    <input type="url" name="facebook_url" class="form-control" placeholder="https://facebook.com/tuempresa" value="<?= htmlspecialchars($config['facebook_url'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Instagram URL</label>
                    <input type="url" name="instagram_url" class="form-control" placeholder="https://instagram.com/tuempresa" value="<?= htmlspecialchars($config['instagram_url'] ?? '') ?>">
                </div>
            </div>
        </div>
    </div>

    <div class="card" style="margin-bottom: 30px;">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-search"></i> SEO</h3>
        </div>
        <div class="card-body">
            <div class="form-group">
                <label class="form-label">Meta Descripción</label>
                <textarea name="meta_descripcion" class="form-control" rows="3" placeholder="Descripción para motores de búsqueda"><?= htmlspecialchars($config['meta_descripcion'] ?? '') ?></textarea>
                <small style="color: var(--gray);">Recomendado: 150-160 caracteres</small>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save"></i> Guardar Configuración
    </button>
</form>

<?php require_once __DIR__ . '/../footer.php'; ?>