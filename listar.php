<?php
// Muestra todos los usuarios registrados en una tabla

require_once 'class/Usuario.php';

$usuario = new Usuario();
$usuarios = $usuario->listar();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Usuarios - CRUD PHP</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .nav-links {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .nav-links a {
            color: #667eea;
            text-decoration: none;
            padding: 10px 20px;
            background: #f0f0f0;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        .nav-links a:hover {
            background: #667eea;
            color: white;
        }
        
        .table-container {
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background: #667eea;
            color: white;
            font-weight: bold;
        }
        
        tr:hover {
            background: #f5f5f5;
        }
        
        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 0 5px;
            transition: all 0.3s;
        }
        
        .btn-editar {
            background: #28a745;
            color: white;
        }
        
        .btn-editar:hover {
            background: #218838;
        }
        
        .btn-eliminar {
            background: #dc3545;
            color: white;
        }
        
        .btn-eliminar:hover {
            background: #c82333;
        }
        
        .no-datos {
            text-align: center;
            padding: 40px;
            color: #666;
            font-size: 18px;
        }
    </style>
    
    <script>
        function confirmarEliminacion(id, nombre) {
            if (confirm('¿Está seguro de eliminar al usuario ' + nombre + '?')) {
                window.location.href = 'eliminar.php?id=' + id;
            }
        }
    </script>
</head>
<body>
    <div class="container">
        <h1>👥 Lista de Usuarios Registrados</h1>
        
        <div class="nav-links">
            <a href="index.php">➕ Registrar Nuevo Usuario</a>
        </div>
        
        <div class="table-container">
            <?php if (count($usuarios) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th>Fecha Registro</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $user): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo htmlspecialchars($user['nombre']); ?></td>
                                <td><?php echo htmlspecialchars($user['apellido']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo htmlspecialchars($user['telefono']); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($user['fecha_registro'])); ?></td>
                                <td>
                                    <a href="editar.php?id=<?php echo $user['id']; ?>" class="btn btn-editar">
                                        ✏️ Editar
                                    </a>
                                    <button 
                                        onclick="confirmarEliminacion(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['nombre']); ?>')" 
                                        class="btn btn-eliminar">
                                        🗑️ Eliminar
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-datos">
                    <p>No hay usuarios registrados aún.</p>
                    <p>Comienza registrando tu primer usuario.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>