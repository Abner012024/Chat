<?php
session_start();

// Si el usuario NO está logueado, lo redirigimos al login
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit();
}

require_once '../includes/db.php'; // Conexión a DB
$usuario_id = $_SESSION['usuario_id'];
$usuario_nombre = $_SESSION['usuario_nombre'];

// Lógica para cargar los contactos del usuario (necesaria para la columna izquierda)
$stmt = $pdo->prepare("
    SELECT 
        u.id, 
        u.nombre, 
        u.estado
    FROM usuarios u
    JOIN contactos c ON (u.id = c.contacto_id)
    WHERE c.usuario_id = ?
    ORDER BY u.nombre
");
$stmt->execute([$usuario_id]);
$contactos = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Chat UNAB - Bienvenido <?php echo htmlspecialchars($usuario_nombre); ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/chat_layout.css"> </head>
<body>

    <div id="chat-app-container">
        
        <aside id="sidebar-contactos">
            <header>
                <h3><?php echo htmlspecialchars($usuario_nombre); ?></h3>
                <a href="../logout.php" class="logout-btn">Salir</a>
            </header>
            
            <div id="contact-list-header">
                <h4>Mis Contactos (<?php echo count($contactos); ?>)</h4>
                <button id="add-contact-btn">➕</button>
            </div>
            
            <ul id="contactos-lista">
                <?php if (count($contactos) > 0): ?>
                    <?php foreach ($contactos as $contacto): ?>
                        <li class="contacto-item" data-id="<?php echo $contacto['id']; ?>">
                            <span class="status-indicator <?php echo strtolower($contacto['estado']); ?>"></span>
                            <span class="contact-name"><?php echo htmlspecialchars($contacto['nombre']); ?></span>
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li class="no-contacts">Aún no tienes contactos. Agrégalos.</li>
                <?php endif; ?>
            </ul>
        </aside>

        <main id="chat-area">
            <div id="chat-header">
                <h3 id="recipient-name">Selecciona un contacto para empezar a chatear.</h3>
            </div>

            <div id="messages-display">
                <p class="initial-message">¡Bienvenido al Chat UNAB! 😎</p>
            </div>

            <form id="message-form">
                <input type="hidden" id="receptor-id" name="receptor_id" value="">
                <textarea id="message-input" name="contenido" placeholder="Escribe tu mensaje..." disabled></textarea>
                <button type="submit" disabled>Enviar</button>
            </form>
        </main>

    </div>

   <script>
        // Definimos una variable global con el ID del usuario logueado
        const MI_USUARIO_ID = <?php echo $usuario_id; ?>;
    </script>

    <script src="../assets/js/chat.js"></script> 
</body>
</html>