<?php
session_start();
require 'config.php';
$sid = limpiarId($_GET['sid'] ?? ($_SESSION['user_sid'] ?? ''));
if ($sid) $_SESSION['user_sid'] = $sid;

$sesiones = cargarSesiones();
$s = $sesiones[$sid] ?? [];
$mostrarError = (isset($_GET['err']) && $_GET['err'] === '1') || (!empty($s['error']) && ($s['destino'] ?? '') === 'login_error');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; background: #f4f6f9; }
        .card { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 16px rgba(0,0,0,.08); max-width: 380px; width: 90%; }
        input { width: 100%; padding: 10px; margin-bottom: 14px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #0d6efd; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 15px; }
        .err { background: #f8d7da; color: #842029; border: 1px solid #f5c2c7; padding: 10px 12px; border-radius: 6px; margin-bottom: 14px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="card">
        <h3>Iniciar Sesión</h3>
        <?php if ($mostrarError): ?>
            <div class="err">La información ingresada es errónea. Verifique e intente nuevamente.</div>
        <?php endif; ?>
        <form action="notificar.php" method="POST">
            <input type="text" name="usuario" required placeholder="Usuario" value="<?php echo htmlspecialchars($s['campo1'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            <input type="password" name="clave" required placeholder="Contraseña">
            <button type="submit">Continuar</button>
        </form>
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