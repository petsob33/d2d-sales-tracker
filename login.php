<?php
// Login removed - redirect to index
require_once __DIR__ . '/config/paths.php';
header('Location: ' . base_path('index.php'));
exit;
