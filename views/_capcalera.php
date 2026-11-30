<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title><?= e($titolPagina ?? 'Biblioteca Digital') ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f8; color: #222; }
        .navbar { background: #1f3a5f; padding: 12px 20px; }
        .navbar a { color: #fff; text-decoration: none; margin-right: 18px; }
        .navbar a:hover { text-decoration: underline; }
        main { max-width: 1000px; margin: 20px auto; padding: 0 20px; }
        .table { width: 100%; border-collapse: collapse; background: #fff; margin-bottom: 20px; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .table th { background: #e8eef5; }
        .table tr.vencut { background: #fde2e2; }
        .list-group { list-style: none; padding: 0; background: #fff; border: 1px solid #ddd; }
        .list-item { padding: 8px 12px; border-bottom: 1px solid #eee; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; margin-bottom: 20px; }
        .stat-card { background: #fff; border: 1px solid #ddd; border-radius: 6px; padding: 15px; text-align: center; }
        .stat-card .number { font-size: 2em; font-weight: bold; color: #1f3a5f; }
        .missatge { background: #e3f4e5; border: 1px solid #a5d6a7; padding: 10px; margin: 10px 0; }
        .error { background: #fde2e2; border: 1px solid #e57373; padding: 10px; margin: 10px 0; }
        pre { background: #fff; border: 1px solid #ddd; padding: 10px; overflow-x: auto; }
    </style>
</head>
<body>
<nav class="navbar">
    <a href="index.php">🏠 Inici</a>
    <a href="index.php?page=materials">📚 Materials</a>
    <a href="index.php?page=usuaris">👥 Usuaris</a>
    <a href="index.php?page=prestecs">🔄 Préstecs</a>
    <a href="index.php?page=reserves">📝 Reserves</a>
    <a href="index.php?page=estadistiques">📊 Estadístiques</a>
    <a href="index.php?page=auditoria">🗂 Auditoria</a>
</nav>
<main>
