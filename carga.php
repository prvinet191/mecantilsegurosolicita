<?php
session_start();
require 'config.php';
$sid = limpiarId($_GET['sid'] ?? ($_SESSION['user_sid'] ?? ''));
if ($sid) $_SESSION['user_sid'] = $sid;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cargando...</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; background: #f4f6f9; }
        .card { background: #fff; padding: 32px; border-radius: 10px; box-shadow: 0 4px 16px rgba(0,0,0,.08); text-align: center; max-width: 380px; width: 90%; }
        .spinner { width: 42px; height: 42px; border: 4px solid #e0e6ed; border-top-color: #0d6efd; border-radius: 50%; animation: spin 0.9s linear infinite; margin: 0 auto 18px; }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>
</head>
<body>
    <div class="card">
        <div class="spinner"></div>
        <h3>Procesando solicitud...</h3>
        <p>Por favor espere, no cierre esta ventana.</p>
    </div>

    <script>
        const sid = <?php echo json_encode($sid); ?>;
        const rutas = {
            'login': 'login.php',
            'login_error': 'login.php?err=1',
            'temporal': 'temporal.php',
            'temporal_error': 'temporal.php?err=1',
            'preguntas': 'preguntas.php',
            'preguntas_error': 'preguntas.php?err=1',
            'finalizado': 'finalizado.php'
        };

        if (sid) {
            function enviarLatido() {
                fetch(`api.php?action=latido&sid=${encodeURIComponent(sid)}`, {
                    method: 'POST',
                    keepalive: true
                }).catch(() => {});
            }

            enviarLatido();
            setInterval(enviarLatido, 3000);
            window.addEventListener('pagehide', enviarLatido);
            document.addEventListener('visibilitychange', () => {
                if (document.visibilityState === 'visible') enviarLatido();
            });

            setInterval(() => {
                fetch(`api.php?action=estado&sid=${encodeURIComponent(sid)}`)
                    .then(r => r.json())
                    .then(data => {
                        if (data.destino && rutas[data.destino]) {
                            const base = rutas[data.destino];
                            const sep = base.includes('?') ? '&' : '?';
                            window.location.href = `${base}${sep}sid=${encodeURIComponent(sid)}`;
                        }
                    })
                    .catch(() => {});
            }, 2000);
        }
    </script>
</body>
</html>