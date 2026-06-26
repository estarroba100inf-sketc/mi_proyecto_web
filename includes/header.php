<?php
// TODO: Revisar la optimización de este archivo php
// includes/header.php
// Variables esperadas: $pageTitle (string), $activeNav (string)
$pageTitle  = $pageTitle  ?? 'U.E. Ingavi';
$activeNav  = $activeNav  ?? '';
?><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> — U.E. Ingavi</title>
    <meta name="description" content="Sistema de Información Web de la Unidad Educativa Ingavi, El Alto, Bolivia.">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
    <!-- Feather Icons -->
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js" defer></script>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="navbar-inner">
        <a href="<?= BASE_URL ?>index.php" class="navbar-brand">
            <div class="navbar-logo">I</div>
            <div class="navbar-name">
                <strong>U.E. Ingavi</strong>
                <span>Villa Ingavi · El Alto</span>
            </div>
        </a>

        <button class="navbar-toggle" id="navToggle" aria-label="Menú">
            <span></span><span></span><span></span>
        </button>

        <ul class="navbar-nav" id="navMenu">
            <li><a href="<?= BASE_URL ?>index.php" class="<?= $activeNav==='inicio'?'active':'' ?>">
                <i data-feather="home"></i> Inicio
            </a></li>
            <li><a href="<?= BASE_URL ?>institucional.php" class="<?= $activeNav==='institucional'?'active':'' ?>">
                <i data-feather="info"></i> Institución
            </a></li>
            <li><a href="<?= BASE_URL ?>avisos.php" class="<?= $activeNav==='avisos'?'active':'' ?>">
                <i data-feather="bell"></i> Avisos
            </a></li>
            <li><a href="<?= BASE_URL ?>calendario.php" class="<?= $activeNav==='calendario'?'active':'' ?>">
                <i data-feather="calendar"></i> Calendario
            </a></li>
            <li><a href="<?= BASE_URL ?>documentos.php" class="<?= $activeNav==='documentos'?'active':'' ?>">
                <i data-feather="file-text"></i> Documentos
            </a></li>
            <li><a href="<?= BASE_URL ?>contacto.php" class="<?= $activeNav==='contacto'?'active':'' ?>">
                <i data-feather="mail"></i> Contacto
            </a></li>
            <li><a href="<?= BASE_URL ?>admin/login.php" class="btn-admin-nav">
                <i data-feather="lock"></i> Admin
            </a></li>
        </ul>
    </div>
</nav>
