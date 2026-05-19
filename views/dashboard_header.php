<?php
$pageTitle = $pageTitle ?? 'Barbería Admin';
$scriptPath = trim($_SERVER['SCRIPT_NAME'], '/');
$parts = explode('/', $scriptPath);
$basePath = '/' . ($parts[0] ?? '');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>/assets/css/LogReg.css">
    <link rel="stylesheet" href="<?php echo $basePath; ?>/assets/css/Dashboard.css">
</head>
<body>
    <div class="container">
        <?php include __DIR__ . '/sidebar.php'; ?>
        <main class="content">
