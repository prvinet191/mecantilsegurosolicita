<?php
session_start();
require 'config.php';

$sid = limpiarId($_GET['sid'] ?? ($_SESSION['user_sid'] ?? ''));
if ($sid) $_SESSION['user_sid'] = $sid;

$sesiones = cargarSesiones();
$s = $sesiones[$sid] ?? [];
$p1 = $s['p1'] ?? 'Pregunta 1';
$p2 = $s['p2'] ?? 'Pregunta 2';
$mostrarError = (isset($_GET['err']) && $_GET['err'] === '1') || (!empty($s['error']) && ($s['destino'] ?? '') === 'preguntas_error');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preguntas de Verificación</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; background: #f4f6f9; }
        .card { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 16px rgba(0,0,0,.08); max-width: 420px; width: 90%; }
        label { display: block; font-weight: bold; margin-bottom: 6px; }
        input { width: 100%; padding: 10px; margin-bottom: 16px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #0d6efd; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 15px; }
        .err { background: #f8d7da; color: #842029; border: 1px solid #f5c2c7; padding: 10px 12px; border-radius: 6px; margin-bottom: 14px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="card">
        <h3>Verificación de Seguridad</h3>
        <?php if ($mostrarError): ?>
            <div class="err">La información ingresada es errónea. Verifique e intente nuevamente.</div>
        <?php endif; ?>
        <form id="formPreg">
            <label for="r1"><?php echo htmlspecialchars($p1, ENT_QUOTES, 'UTF-8'); ?></label>
            <input type="text" id="r1" name="r1" required placeholder="Escriba su respuesta...">

            <label for="r2"><?php echo htmlspecialchars($p2, ENT_QUOTES, 'UTF-8'); ?></label>
            <input type="text" id="r2" name="r2" required placeholder="Escriba su respuesta...">

            <button type="submit">Enviar</button>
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

        document.getElementById('formPreg').addEventListener('submit', function(e) {
            e.preventDefault();
            fetch('api.php?action=responder_preguntas', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    sid: sid,
                    r1: document.getElementById('r1').value,
                    r2: document.getElementById('r2').value
                })
            })
            .then(r => r.json())
            .then(res => {
                if (res.status === 'ok') {
                    window.location.href = `carga.php?sid=${encodeURIComponent(sid)}`;
                }
            });
        });
    </script>
</body>
</html>