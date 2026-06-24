<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: https://www.v-expedition.com');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

$expectedOrigin = 'https://www.v-expedition.com';
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin && $origin !== $expectedOrigin && strpos($origin, '://localhost') === false && strpos($origin, '://127.0.0.1') === false) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Origen no autorizado']);
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$phone = trim($_POST['phone'] ?? '');
$message = trim($_POST['message'] ?? '');
$tour = trim($_POST['tour'] ?? '');

if (empty($name) || !$email || empty($message)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Completa todos los campos requeridos.']);
    exit;
}

if (mb_strlen($name) > 100 || mb_strlen($message) > 5000 || mb_strlen($phone) > 30) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Datos inválidos.']);
    exit;
}

$nameClean = htmlspecialchars($name, ENT_QUOTES | ENT_HTML5, 'UTF-8');
$emailClean = htmlspecialchars($email, ENT_QUOTES | ENT_HTML5, 'UTF-8');
$phoneClean = htmlspecialchars($phone, ENT_QUOTES | ENT_HTML5, 'UTF-8');
$messageClean = htmlspecialchars($message, ENT_QUOTES | ENT_HTML5, 'UTF-8');
$tourClean = htmlspecialchars($tour, ENT_QUOTES | ENT_HTML5, 'UTF-8');

$to = 'info@v-expedition.com';
$subject = "Nuevo mensaje de {$nameClean} - V-Expedition";
$headers = "From: V-Expedition <noreply@v-expedition.com>\r\n";
$headers .= "Reply-To: {$emailClean}\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

$tourRow = $tourClean ? "<tr><td style='padding:8px 0;color:#7A8A9E;font-size:13px;'>Tour de interés</td><td style='padding:8px 0;font-weight:600;'>{$tourClean}</td></tr>" : "";

$htmlBody = "
<!DOCTYPE html>
<html>
<head><meta charset='UTF-8'></head>
<body style='font-family:Arial,sans-serif;padding:20px;background:#f5f0e8;'>
<div style='max-width:600px;margin:0 auto;background:#fff;border-radius:12px;padding:30px;border:1px solid #e0d5c0;'>
<div style='font-size:24px;font-weight:bold;color:#0A2E34;margin-bottom:20px;border-bottom:2px solid #C86A3F;padding-bottom:10px;'>
V-Expedition
</div>
<h2 style='color:#C86A3F;'>Nuevo mensaje de contacto</h2>
<table style='width:100%;border-collapse:collapse;'>
<tr><td style='padding:8px 0;color:#7A8A9E;font-size:13px;width:120px;'>Nombre</td><td style='padding:8px 0;font-weight:600;'>{$nameClean}</td></tr>
<tr><td style='padding:8px 0;color:#7A8A9E;font-size:13px;'>Email</td><td style='padding:8px 0;'><a href='mailto:{$emailClean}'>{$emailClean}</a></td></tr>
" . ($phoneClean ? "<tr><td style='padding:8px 0;color:#7A8A9E;font-size:13px;'>Teléfono</td><td style='padding:8px 0;'>{$phoneClean}</td></tr>" : "") . "
{$tourRow}
<tr><td style='padding:8px 0;color:#7A8A9E;font-size:13px;vertical-align:top;'>Mensaje</td><td style='padding:8px 0;'>" . nl2br($messageClean) . "</td></tr>
</table>
<hr style='border:none;border-top:1px solid #e0d5c0;margin:20px 0;'>
<p style='color:#7A8A9E;font-size:12px;'>Enviado desde v-expedition.com</p>
</div>
</body>
</html>";

$sent = mail($to, $subject, $htmlBody, $headers);

if ($sent) {
    echo json_encode(['success' => true, 'message' => 'Mensaje enviado con éxito. Te contactaremos pronto.']);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error al enviar el mensaje. Intenta de nuevo.']);
}
