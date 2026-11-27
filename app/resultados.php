<?php
require_once 'conexion.php';

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int) ($_POST['partido'] ?? 0);

    $local = filter_var(
        $_POST['goles_local'] ?? '',
        FILTER_VALIDATE_INT
    );

    $visitante = filter_var(
        $_POST['goles_visitante'] ?? '',
        FILTER_VALIDATE_INT
    );

    if ($id > 0 && $local !== false &&
        $visitante !== false &&
        $local >= 0 && $visitante >= 0 &&
        $local <= 99 && $visitante <= 99) {

        $stmt = $pdo->prepare(
            "UPDATE partidos SET
            goles_local = ?,
            goles_visitante = ?,
            estado = 'Finalizado'
            WHERE id = ? AND estado = 'Pendiente'"
        );

        $stmt->execute([$local, $visitante, $id]);

        header('Location: resultados.php');
        exit;

    } else {
        $mensaje = 'Ingresa un marcador valido.';
    }
}

$partidos = $pdo->query(
    "SELECT p.*, l.nombre AS local,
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
    <title>SportZone | Resultados</title>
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

    <h1>Resultados deportivos</h1>

    <section class="card">

        <h3>Registrar marcador</h3>

        <p><?= escapar($mensaje) ?></p>

        <form method="POST">

            <label>Seleccionar partido</label>

            <select name="partido" required>
                <option value="">Seleccionar</option>

                <?php foreach ($partidos as $p): ?>
                    <?php if ($p['estado'] === 'Pendiente'): ?>

                        <option value="<?= $p['id'] ?>">
                            <?= escapar($p['local']) ?>
                            vs
                            <?= escapar($p['visitante']) ?>
                        </option>

                    <?php endif; ?>
                <?php endforeach; ?>
            </select>

            <label>Goles del equipo local</label>
            <input type="number" name="goles_local"
                   min="0" max="99" required>

            <label>Goles del equipo visitante</label>
            <input type="number" name="goles_visitante"
                   min="0" max="99" required>

            <button class="btn" type="submit">
                Guardar resultado
            </button>

        </form>
    </section>

    <h2>Partidos finalizados</h2>

    <table>
        <thead>
            <tr>
                <th>Local</th>
                <th>Marcador</th>
                <th>Visitante</th>
                <th>Estado</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($partidos as $p): ?>

                <?php if ($p['estado'] === 'Finalizado'): ?>

                    <tr>
                        <td><?= escapar($p['local']) ?></td>

                        <td>
                            <?= $p['goles_local'] ?>
                            -
                            <?= $p['goles_visitante'] ?>
                        </td>

                        <td><?= escapar($p['visitante']) ?></td>
                        <td>Finalizado</td>
                    </tr>

                <?php endif; ?>

            <?php endforeach; ?>
        </tbody>
    </table>

</main>

<footer>
    SportZone 2026 | Desarrollo Web Profesional
</footer>

</body>
</html>