<?php
require_once 'conexion.php';

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = trim($_POST['nombre'] ?? '');
    $entrenador = trim($_POST['entrenador'] ?? '');
    $ciudad = trim($_POST['ciudad'] ?? '');

    if ($nombre && $entrenador && $ciudad) {
        try {
            $sql = "INSERT INTO equipos 
                    (nombre, entrenador, ciudad)
                    VALUES (?, ?, ?)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nombre, $entrenador, $ciudad]);

            header('Location: equipos.php');
            exit;

        } catch (PDOException $e) {
            $mensaje = 'No se pudo registrar el equipo.';
        }
    } else {
        $mensaje = 'Completa todos los campos.';
    }
}

$equipos = $pdo->query(
    "SELECT * FROM equipos ORDER BY id DESC"
)->fetchAll(PDO::FETCH_ASSOC);

function escapar($texto) {
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SportZone | Equipos</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<nav class="navbar">
    <h2>⚽ SportZone</h2>
    <div class="nav-links">
        <a href="index.php">Inicio</a>
        <a href="equipos.php">Equipos</a>
        <a href="partidos.php">Partidos</a>
        <a href="resultados.php">Resultados</a>
    </div>
</nav>

<main class="container">

    <h1>Gestión de equipos</h1>

    <section class="card">
        <h3>Registrar nuevo equipo</h3>

        <p><?= escapar($mensaje) ?></p>

        <form method="POST">

            <label>Nombre del equipo</label>
            <input type="text" name="nombre"
                   maxlength="100" required>

            <label>Entrenador</label>
            <input type="text" name="entrenador"
                   maxlength="100" required>

            <label>Ciudad</label>
            <input type="text" name="ciudad"
                   maxlength="100" required>

            <button class="btn" type="submit">
                Registrar equipo
            </button>

        </form>
    </section>

    <h2>Equipos registrados</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Equipo</th>
                <th>Entrenador</th>
                <th>Ciudad</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($equipos as $equipo): ?>
                <tr>
                    <td><?= $equipo['id'] ?></td>
                    <td><?= escapar($equipo['nombre']) ?></td>
                    <td><?= escapar($equipo['entrenador']) ?></td>
                    <td><?= escapar($equipo['ciudad']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</main>

<footer>
    SportZone 2026 | Desarrollo Web Profesional
</footer>

</body>
</html>