<?php
require_once 'conexion.php';

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $local = (int) ($_POST['local'] ?? 0);
    $visitante = (int) ($_POST['visitante'] ?? 0);
    $fecha = $_POST['fecha'] ?? '';
    $estadio = trim($_POST['estadio'] ?? '');

    if (!$local || !$visitante || !$fecha || !$estadio) {

        $mensaje = 'Completa todos los campos.';

    } elseif ($local === $visitante) {

        $mensaje = 'Los equipos deben ser diferentes.';

    } else {

        try {
            $stmt = $pdo->prepare(
                "INSERT INTO partidos 
                (equipo_local, equipo_visitante, fecha, estadio)
                VALUES (?, ?, ?, ?)"
            );

            $stmt->execute([
                $local,
                $visitante,
                $fecha,
                $estadio
            ]);

            header('Location: partidos.php');
            exit;

        } catch (PDOException $e) {
            $mensaje = 'No se pudo registrar el partido.';
        }
    }
}

$equipos = $pdo->query(
    "SELECT * FROM equipos ORDER BY nombre"
)->fetchAll(PDO::FETCH_ASSOC);

$partidos = $pdo->query(
    "SELECT p.*, 
    l.nombre AS local,
    v.nombre AS visitante
    FROM partidos p
    INNER JOIN equipos l ON p.equipo_local = l.id
    INNER JOIN equipos v ON p.equipo_visitante = v.id
    ORDER BY p.fecha DESC"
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
    <title>SportZone | Partidos</title>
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

    <h1>Programación de partidos</h1>

    <section class="card">

        <h3>Programar encuentro</h3>

        <p><?= escapar($mensaje) ?></p>

        <form method="POST">

            <label>Equipo local</label>

            <select name="local" required>
                <option value="">Seleccionar equipo</option>

                <?php foreach ($equipos as $equipo): ?>
                    <option value="<?= $equipo['id'] ?>">
                        <?= escapar($equipo['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Equipo visitante</label>

            <select name="visitante" required>
                <option value="">Seleccionar equipo</option>

                <?php foreach ($equipos as $equipo): ?>
                    <option value="<?= $equipo['id'] ?>">
                        <?= escapar($equipo['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Fecha y hora</label>
            <input type="datetime-local" name="fecha" required>

            <label>Estadio</label>
            <input type="text" name="estadio"
                   maxlength="150" required>

            <button class="btn" type="submit">
                Programar partido
            </button>

        </form>

    </section>

    <h2>Partidos registrados</h2>

    <table>
        <thead>
            <tr>
                <th>Local</th>
                <th>Visitante</th>
                <th>Fecha</th>
                <th>Estadio</th>
                <th>Estado</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($partidos as $partido): ?>
                <tr>
                    <td><?= escapar($partido['local']) ?></td>
                    <td><?= escapar($partido['visitante']) ?></td>
                    <td><?= escapar($partido['fecha']) ?></td>
                    <td><?= escapar($partido['estadio']) ?></td>
                    <td><?= escapar($partido['estado']) ?></td>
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