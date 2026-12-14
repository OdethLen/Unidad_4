<?php
$host = 'localhost';
$db   = 'redcorp_web';
$user = 'webuser';
$pass = 'WebPass123!';

$serverHost = gethostname() . '.redcorp.local';
$dbStatus = '';
$visitas = [];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    $dbStatus = "Conexión exitosa a MariaDB ($db)";

    $stmt = $pdo->query("SELECT id, mensaje, fecha FROM visitas ORDER BY id ASC");
    $visitas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $dbStatus = "Error de conexión a MariaDB: " . htmlspecialchars($e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Portal Seguro - redcorp.local</title>
</head>
<body>
    <h1>Servidor Web Corporativo - redcorp.local</h1>

    <p><strong>Host del servidor:</strong> <?php echo htmlspecialchars($serverHost); ?></p>
    <p><strong>Estado de Base de Datos:</strong> <?php echo htmlspecialchars($dbStatus); ?></p>

    <h2>Registros de prueba en MariaDB</h2>
    <?php if (!empty($visitas)): ?>
        <ul>
            <?php foreach ($visitas as $row): ?>
                <li>#<?php echo htmlspecialchars($row['id']); ?> - <?php echo htmlspecialchars($row['mensaje']); ?> (<?php echo htmlspecialchars($row['fecha']); ?>)</li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>No hay registros para mostrar.</p>
    <?php endif; ?>
</body>
</html>