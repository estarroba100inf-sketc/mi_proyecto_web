<?php
// TODO: Revisar la optimización de este archivo php
// admin/includes/admin_header.php
// Variables esperadas: $pageTitle, $activeMenu
$pageTitle  = $pageTitle  ?? 'Panel Admin';
$activeMenu = $activeMenu ?? '';
$adminNombre = $_SESSION['admin_nombre'] ?? 'Admin';
$adminRol    = $_SESSION['admin_rol']    ?? '';
?><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> — Admin U.E. Ingavi</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js" defer></script>
</head>
<body>
<div class="admin-layout">

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <strong>U.E. Ingavi</strong>
        <span>Panel Administrativo</span>
    </div>

    <nav class="sidebar-nav">
        <div class="sidebar-section-label">Principal</div>
        <a href="<?= BASE_URL ?>admin/dashboard.php" class="<?= $activeMenu==='dashboard'?'active':'' ?>">
            <i data-feather="grid"></i> Dashboard
        </a>

        <div class="sidebar-section-label">Contenido</div>
        <a href="<?= BASE_URL ?>admin/avisos.php" class="<?= $activeMenu==='avisos'?'active':'' ?>">
            <i data-feather="bell"></i> Avisos
        </a>
        <a href="<?= BASE_URL ?>admin/documentos.php" class="<?= $activeMenu==='documentos'?'active':'' ?>">
            <i data-feather="file-text"></i> Documentos
        </a>
        <a href="<?= BASE_URL ?>admin/calendario.php" class="<?= $activeMenu==='calendario'?'active':'' ?>">
            <i data-feather="calendar"></i> Calendario
        </a>
        <a href="<?= BASE_URL ?>admin/institucional.php" class="<?= $activeMenu==='institucional'?'active':'' ?>">
            <i data-feather="info"></i> Institución
        </a>

        <div class="sidebar-section-label">Comunicación</div>
        <a href="<?= BASE_URL ?>admin/contactos.php" class="<?= $activeMenu==='contactos'?'active':'' ?>">
            <i data-feather="mail"></i> Consultas
        </a>

        <?php if ($adminRol === 'superadmin'): ?>
        <div class="sidebar-section-label">Sistema</div>
        <a href="<?= BASE_URL ?>admin/usuarios.php" class="<?= $activeMenu==='usuarios'?'active':'' ?>">
            <i data-feather="users"></i> Usuarios Admin
        </a>
        <?php endif; ?>

        <div class="sidebar-section-label">Sitio</div>
        <a href="<?= BASE_URL ?>index.php" target="_blank">
            <i data-feather="external-link"></i> Ver sitio
        </a>
    </nav>

    <div class="sidebar-footer">
        <strong><?= htmlspecialchars($adminNombre) ?></strong>
        <span style="display:block;margin-top:.2rem;margin-bottom:.6rem;"><?= ucfirst($adminRol) ?></span>
        <a href="<?= BASE_URL ?>admin/logout.php" style="color:rgba(255,200,200,.8);font-size:.82rem;display:flex;align-items:center;gap:.4rem;">
            <i data-feather="log-out" style="width:14px;height:14px;"></i> Cerrar sesión
        </a>
    </div>
</aside>

<!-- CONTENIDO PRINCIPAL -->
<div class="admin-main">
    <div class="admin-topbar">
        <h1><?= htmlspecialchars($pageTitle) ?></h1>
        <div style="display:flex;align-items:center;gap:1rem;">
            <span style="font-size:.85rem;color:var(--gray-600);">
                <i data-feather="user" style="width:14px;height:14px;vertical-align:middle;"></i>
                <?= htmlspecialchars($adminNombre) ?>
            </span>
            <a href="<?= BASE_URL ?>admin/logout.php" class="btn btn-secondary btn-sm">
                <i data-feather="log-out"></i> Salir
            </a>
        </div>
    </div>
    <div class="admin-content">
