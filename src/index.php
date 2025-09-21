<?php
require 'db.php'; // Conexión a la base de datos

// Configuración inicial
$msg = '';
$msg_type = ''; // success o error

// Manejo del formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre  = trim($_POST['nombre'] ?? '');
    $mascota = trim($_POST['mascota'] ?? '');
    $correo  = trim($_POST['correo'] ?? '');

    // Validación mejorada
    $errors = [];
    
    if (empty($nombre)) {
        $errors[] = "El nombre es obligatorio.";
    } elseif (strlen($nombre) < 3) {
        $errors[] = "El nombre debe tener al menos 3 caracteres.";
    }
    
    if (empty($mascota)) {
        $errors[] = "El nombre de la mascota es obligatorio.";
    }
    
    if (empty($correo)) {
        $errors[] = "El correo electrónico es obligatorio.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "El formato del correo electrónico no es válido.";
    }

    // Si no hay errores, proceder con la inserción
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO solicitudes (nombre, mascota, correo) VALUES (?, ?, ?)");
            $stmt->execute([$nombre, $mascota, $correo]);
            
            $msg = "¡Solicitud registrada correctamente! Nos pondremos en contacto contigo pronto.";
            $msg_type = "success";
            
            // Limpiar campos después de un envío exitoso
            $_POST = array();
        } catch (PDOException $e) {
            $msg = "Error al registrar la solicitud. Por favor, intenta nuevamente.";
            $msg_type = "error";
            error_log("Error en base de datos: " . $e->getMessage());
        }
    } else {
        $msg = implode("<br>", $errors);
        $msg_type = "error";
    }
}

// Obtener listado de solicitudes
try {
    $solicitudes = $pdo->query("SELECT * FROM solicitudes ORDER BY fecha DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error al obtener solicitudes: " . $e->getMessage());
    $solicitudes = [];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Refugio Patitas - Solicitudes de Adopción</title>
    <style>
        /* ==== ESTILOS MANTENIDOS ====
           Todo igual que tu versión anterior
        */
        :root {
            --primary: #4e89ae;
            --secondary: #43658b;
            --accent: #ed9b40;
            --light: #f6f5f5;
            --dark: #313638;
            --success: #77dd77;
            --error: #ff6961;
        }
        
        * { margin:0; padding:0; box-sizing:border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f8f9fa; color: var(--dark); line-height: 1.6; }
        .container { max-width: 1200px; margin:0 auto; padding:20px; }
        header { background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color:white; padding:2rem 0; text-align:center; border-radius:0 0 10px 10px; margin-bottom:2rem; box-shadow:0 4px 6px rgba(0,0,0,0.1); }
        .logo { font-size:2.5rem; margin-bottom:0.5rem; }
        .tagline { font-style:italic; opacity:0.9; }
        .card { background:white; border-radius:10px; padding:2rem; margin-bottom:2rem; box-shadow:0 2px 10px rgba(0,0,0,0.05); }
        h2 { color: var(--secondary); margin-bottom:1.5rem; padding-bottom:0.5rem; border-bottom:2px solid var(--accent); }
        .form-group { margin-bottom:1.5rem; }
        label { display:block; margin-bottom:0.5rem; font-weight:600; }
        input, textarea, select { width:100%; padding:12px; border:1px solid #ddd; border-radius:5px; font-size:1rem; transition:border 0.3s; }
        input:focus, textarea:focus, select:focus { border-color: var(--primary); outline:none; box-shadow:0 0 0 2px rgba(78, 137, 174, 0.2); }
        button { background-color: var(--accent); color:white; border:none; padding:12px 24px; border-radius:5px; cursor:pointer; font-size:1rem; font-weight:600; transition:background 0.3s; }
        button:hover { background-color:#e08a2a; }
        .alert { padding:15px; border-radius:5px; margin-bottom:20px; }
        .alert-success { background-color: var(--success); color:#155724; }
        .alert-error { background-color: var(--error); color:#721c24; }
        table { width:100%; border-collapse:collapse; margin-top:1rem; }
        th, td { padding:12px 15px; text-align:left; border-bottom:1px solid #ddd; }
        th { background-color: var(--primary); color:white; }
        tr:nth-child(even) { background-color:#f8f9fa; }
        tr:hover { background-color:#f1f3f5; }
        footer { text-align:center; margin-top:3rem; padding:1rem; color:#6c757d; border-top:1px solid #ddd; }
        @media (max-width:768px) { .container { padding:10px; } table { display:block; overflow-x:auto; } .card { padding:1rem; } }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1 class="logo">🐾 Refugio Patitas</h1>
            <p class="tagline">Donde cada mascota encuentra un hogar</p>
        </div>
    </header>
    
    <div class="container">
        <div class="card">
            <h2>Registrar solicitud de adopción</h2>
            
            <?php if ($msg): ?>
                <div class="alert alert-<?= $msg_type ?>">
                    <?= $msg ?>
                </div>
            <?php endif; ?>
            
            <form method="post">
                <div class="form-group">
                    <label for="nombre">Tu nombre completo:</label>
                    <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="mascota">Nombre de la mascota que te interesa:</label>
                    <input type="text" id="mascota" name="mascota" value="<?= htmlspecialchars($_POST['mascota'] ?? '') ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="correo">Correo electrónico:</label>
                    <input type="email" id="correo" name="correo" value="<?= htmlspecialchars($_POST['correo'] ?? '') ?>" required>
                </div>
                
                <button type="submit">Enviar solicitud</button>
            </form>
        </div>
        
        <div class="card">
            <h2>Listado de solicitudes</h2>
            
            <?php if (empty($solicitudes)): ?>
                <p>No hay solicitudes registradas.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Mascota</th>
                            <th>Correo</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($solicitudes as $s): ?>
                        <tr>
                            <td><?= $s['id'] ?></td>
                            <td><?= htmlspecialchars($s['nombre']) ?></td>
                            <td><?= htmlspecialchars($s['mascota']) ?></td>
                            <td><?= htmlspecialchars($s['correo']) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($s['fecha'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
    
    <footer>
        <div class="container">
            <p>Refugio Patitas &copy; <?= date('Y') ?> - Todos los derechos reservados</p>
        </div>
    </footer>
</body>
</html>
