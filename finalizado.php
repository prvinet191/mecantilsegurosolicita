<?php
session_start();
require 'config.php';
$sid = limpiarId($_GET['sid'] ?? ($_SESSION['user_sid'] ?? ''));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proceso Finalizado</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; background: #f4f6f9; }
        .card { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 16px rgba(0,0,0,.08); max-width: 400px; width: 90%; text-align: center; }
    </style>
</head>
<body>
    <div class="card">
        <h3>Proceso Completado</h3>
        <p>Gracias, su gestión ha finalizado correctamente.</p>
        <?php if ($sid): ?><small>ID: <?php echo htmlspecialchars($sid, ENT_QUOTES, 'UTF-8'); ?></small><?php endif; ?>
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