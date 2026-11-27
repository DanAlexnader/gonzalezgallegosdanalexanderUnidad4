<?php
require_once 'conexion.php';

$totalEquipos = $pdo->query(
    "SELECT COUNT(*) FROM equipos"
)->fetchColumn();

$totalPartidos = $pdo->query(
    "SELECT COUNT(*) FROM partidos"
)->fetchColumn();

$finalizados = $pdo->query(
    "SELECT COUNT(*) FROM partidos WHERE estado = 'Finalizado'"
)->fetchColumn();

$pendientes = $totalPartidos - $finalizados;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SportZone | Inicio</title>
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

    <section class="hero">
        <span>SISTEMA DE GESTIÓN DEPORTIVA</span>
        <h1>Bienvenido a SportZone</h1>
        <p>Administra equipos, organiza partidos y consulta los resultados de tus torneos.</p>
        <a class="btn" href="equipos.php">Administrar equipos</a>
    </section>

    <h2>Resumen del torneo</h2>

    <section class="stats">
        <article class="card">
            <span>⚽ Equipos registrados</span>
            <h2><?= $totalEquipos ?></h2>
        </article>

        <article class="card">
            <span>📅 Partidos programados</span>
            <h2><?= $totalPartidos ?></h2>
        </article>

        <article class="card">
            <span>🏆 Partidos finalizados</span>
            <h2><?= $finalizados ?></h2>
        </article>

        <article class="card">
            <span>⏳ Partidos pendientes</span>
            <h2><?= $pendientes ?></h2>
        </article>
    </section>

</main>

<footer>
    SportZone 2026 | Desarrollo Web Profesional
</footer>

</body>
</html>