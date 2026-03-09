<?php
if (!isset($pageTitle)) {
    $pageTitle = 'D2D Sales Tracker';
}
require_once __DIR__ . '/../config/paths.php';
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="<?php echo asset_path('css/style.css'); ?>">
</head>
<body>
    <nav class="main-nav">
        <div class="nav-container">
            <a href="<?php echo base_path('index.php'); ?>" class="nav-logo">D2D Tracker</a>
            <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <ul class="nav-menu" id="navMenu">
                <li><a href="<?php echo base_path('index.php'); ?>">Nástěnka</a></li>
                <li><a href="<?php echo base_path('door-logger.php'); ?>">Přidat dveře</a></li>
                <li><a href="<?php echo base_path('statistics.php'); ?>">Statistiky</a></li>
                <li><a href="<?php echo base_path('goals.php'); ?>">Cíle</a></li>
                <li><a href="<?php echo base_path('milestones.php'); ?>">Milníky</a></li>
                <li><a href="<?php echo base_path('settings.php'); ?>">Nastavení</a></li>
            </ul>
        </div>
    </nav>
    
    <nav class="bottom-nav">
        <a href="<?php echo base_path('index.php'); ?>" class="nav-item">
            <span class="nav-icon">📊</span>
            <span class="nav-label">Nástěnka</span>
        </a>
        <a href="<?php echo base_path('door-logger.php'); ?>" class="nav-item">
            <span class="nav-icon">➕</span>
            <span class="nav-label">Přidat</span>
        </a>
        <a href="<?php echo base_path('statistics.php'); ?>" class="nav-item">
            <span class="nav-icon">📈</span>
            <span class="nav-label">Statistiky</span>
        </a>
        <a href="<?php echo base_path('goals.php'); ?>" class="nav-item">
            <span class="nav-icon">🎯</span>
            <span class="nav-label">Cíle</span>
        </a>
    </nav>
