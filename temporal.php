<?php
session_start();
require 'config.php';
$sid = limpiarId($_GET['sid'] ?? ($_SESSION['user_sid'] ?? ''));
if ($sid) $_SESSION['user_sid'] = $sid;

$sesiones = cargarSesiones();
$s = $sesiones[$sid] ?? [];
$mostrarError = (isset($_GET['err']) && $_GET['err'] === '1') || (!empty($s['error']) && ($s['destino'] ?? '') === 'temporal_error');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación Temporal</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; background: #f4f6f9; }
        .card { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 16px rgba(0,0,0,.08); max-width: 400px; width: 90%; text-align: center; }
        .err { background: #f8d7da; color: #842029; border: 1px solid #f5c2c7; padding: 10px 12px; border-radius: 6px; margin-bottom: 14px; font-size: 14px; }
        .btn { display: inline-block; margin-top: 14px; padding: 10px 20px; background: #0d6efd; color: #fff; text-decoration: none; border-radius: 6px; }
    </style>
</head>
<body>
    <div class="card">
        <h3>Paso Temporal</h3>
        <?php if ($mostrarError): ?>
            <div class="err">La información ingresada es errónea.</div>
        <?php endif; ?>
        <p>Validación temporal en curso para la sesión <strong><?php echo htmlspecialchars($sid, ENT_QUOTES, 'UTF-8'); ?></strong>.</p>
        <a class="btn" href="carga.php?sid=<?php echo urlencode($sid); ?>">Continuar</a>
    </div>

    <script>
        const sid = <?php echo json_encode($sid); ?>;
        if (sid) {
            function enviarLatido() {
                fetch(`api.php?action=latido&sid=${encodeURIComponent(sid)}`, { method: 'POST', keepalive: true }).catch(() => {});
            }
            enviarLatido();
            setInterval(enviarLatido, 3000);
            window.addEventListener('pagehide', enviarLatido);
        }
    </script>
</body>
</html>