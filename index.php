<?php
require_once 'conexion.php';

$editando = false;
$id_edit = '';
$titulo_edit = '';
$autor_edit = '';
$categoria_edit = '';
$anio_edit = '';
$cantidad_edit = '';

if (isset($_GET['editar'])) {
    $id_edit = $_GET['editar'];
    $stmt = $conexion->prepare("SELECT * FROM libros WHERE id = :id");
    $stmt->execute([':id' => $id_edit]);
    $libro = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($libro) {
        $editando = true;
        $titulo_edit = $libro['titulo'];
        $autor_edit = $libro['autor'];
        $categoria_edit = $libro['categoria'];
        $anio_edit = $libro['anio_publicacion'];
        $cantidad_edit = $libro['cantidad'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $categoria = $_POST['categoria'];
    $anio = $_POST['anio_publicacion'];
    $cantidad = $_POST['cantidad'];

    if (isset($_POST['id_libro']) && !empty($_POST['id_libro'])) {
        // ACTUALIZAR
        $id = $_POST['id_libro'];
        $sql = "UPDATE libros SET titulo = :t, autor = :a, categoria = :c, anio_publicacion = :p, cantidad = :can WHERE id = :id";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([':t' => $titulo, ':a' => $autor, ':c' => $categoria, ':p' => $anio, ':can' => $cantidad, ':id' => $id]);
    } else {
        // INSERTAR
        $sql = "INSERT INTO libros (titulo, autor, categoria, anio_publicacion, cantidad) VALUES (:t, :a, :c, :p, :can)";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([':t' => $titulo, ':a' => $autor, ':c' => $categoria, ':p' => $anio, ':can' => $cantidad]);
    }
    header("Location: index.php");
    exit();
}

if (isset($_GET['eliminar'])) {
    $id_eliminar = $_GET['eliminar'];
    $stmt = $conexion->prepare("DELETE FROM libros WHERE id = :id");
    $stmt->execute([':id' => $id_eliminar]);
    header("Location: index.php");
    exit();
}

$stmt = $conexion->query("SELECT * FROM libros ORDER BY id DESC");
$listaLibros = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Scriptorium - Gestión de Inventario</title>
 <style>
        :root {
            --bg-principal: #0f172a;      
            --bg-card: #1e293b;           
            --bg-input: #334155;          
            --texto-principal: #f8fafc;   
            --texto-mutado: #94a3b8;      
            --accent: #10b981;             
            --accent-hover: #059669;
            --borde: #334155;
        }

        body { 
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; 
            background-color: var(--bg-principal); 
            margin: 0; 
            padding: 40px 20px; 
            color: var(--texto-principal); 
        }

        .container { 
            max-width: 1000px; 
            margin: 0 auto; 
            background: var(--bg-card); 
            padding: 35px; 
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3); 
            border-radius: 12px; 
            border: 1px solid var(--borde);
        }

        h1 { 
            color: #14b8a6; 
            text-align: center; 
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        h2 { 
            color: var(--texto-principal); 
            font-size: 18px;
            font-weight: 600;
            margin-top: 25px;
            margin-bottom: 15px;
            border-left: 4px solid #14b8a6;
            padding-left: 10px;
        }

        hr {
            border: 0;
            height: 1px;
            background: var(--borde);
            margin-bottom: 30px;
        }

        form { 
            background: rgba(15, 23, 42, 0.4); 
            padding: 24px; 
            border-radius: 8px; 
            margin-bottom: 35px; 
            display: grid; 
            grid-template-columns: 1fr 1fr; 
            gap: 16px; 
            border: 1px solid var(--borde);
        }

        .full-width { grid-column: span 2; }
        
        label { 
            font-weight: 600; 
            font-size: 14px;
            color: var(--texto-mutado);
            margin-bottom: 6px; 
            display: block; 
        }

        input, select { 
            width: 100%; 
            padding: 10px 12px; 
            border: 1px solid var(--borde); 
            border-radius: 6px; 
            background-color: var(--bg-input);
            font-size: 14px;
            color: var(--texto-principal);
            transition: border-color 0.2s;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #14b8a6;
            box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.25);
        }

        select option {
            background-color: var(--bg-card);
            color: var(--texto-principal);
        }

        button { 
            background-color: var(--accent); 
            color: #0f172a; 
            padding: 12px; 
            border: none; 
            border-radius: 6px; 
            cursor: pointer; 
            font-size: 15px; 
            font-weight: 700; 
            transition: background-color 0.2s, transform 0.1s;
        }

        button:hover { 
            background-color: var(--accent-hover);
            transform: translateY(-1px);
        }

        .btn-cancelar { 
            background-color: #475569; 
            text-decoration: none; 
            color: var(--texto-principal); 
            padding: 12px; 
            border-radius: 6px; 
            text-align: center; 
            font-weight: 600; 
            font-size: 15px;
            display: block; 
            transition: background-color 0.2s;
        }
        
        .btn-cancelar:hover {
            background-color: #334155;
        }

        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 15px; 
            font-size: 14px;
        }

        th, td { 
            padding: 14px 16px; 
            text-align: left; 
            border-bottom: 1px solid var(--borde); 
        }

        th { 
            background-color: rgba(15, 23, 42, 0.6); 
            color: #14b8a6; 
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }

        tr:hover { 
            background-color: rgba(255, 255, 255, 0.02); 
        }

        .actions a { 
            text-decoration: none; 
            padding: 6px 12px; 
            border-radius: 4px; 
            font-size: 13px; 
            font-weight: 600;
            margin-right: 5px; 
            color: white; 
            display: inline-block;
            transition: opacity 0.2s;
        }

        .actions a:hover {
            opacity: 0.85;
        }

        .btn-edit { background-color: #d97706; }
        .btn-delete { background-color: #dc2626; }
    </style>
</head>
<body>

<div class="container">
    <h1>📚 El Scriptorium - Panel de Inventario</h1>
    <hr>

    <h2><?php echo $editando ? "Editar Datos del Libro" : "Registrar Nuevo Libro"; ?></h2>
    <form action="index.php" method="POST">
        <input type="hidden" name="id_libro" value="<?php echo $id_edit; ?>">

        <div>
            <label>Título del Libro:</label>
            <input type="text" name="titulo" value="<?php echo $titulo_edit; ?>" required>
        </div>
        <div>
            <label>Autor:</label>
            <input type="text" name="autor" value="<?php echo $autor_edit; ?>" required>
        </div>
        <div>
            <label>Categoría / Género:</label>
            <select name="categoria" required>
                <option value="">Seleccione...</option>
                <option value="Fantasía" <?php if($categoria_edit == 'Fantasía') echo 'selected'; ?>>Fantasía</option>
                <option value="Ciencia Ficción" <?php if($categoria_edit == 'Ciencia Ficción') echo 'selected'; ?>>Ciencia Ficción</option>
                <option value="Novela Histórica" <?php if($categoria_edit == 'Novela Histórica') echo 'selected'; ?>>Novela Histórica</option>
                <option value="Terror" <?php if($categoria_edit == 'Terror') echo 'selected'; ?>>Terror</option>
                <option value="Académico" <?php if($categoria_edit == 'Académico') echo 'selected'; ?>>Académico</option>
            </select>
        </div>
        <div>
            <label>Año de Publicación:</label>
            <input type="number" name="anio_publicacion" value="<?php echo $anio_edit; ?>" max="2026" required>
        </div>
        <div>
            <label>Cantidad Ejemplares:</label>
            <input type="number" name="cantidad" value="<?php echo $cantidad_edit; ?>" min="1" required>
        </div>

        <div class="full-width" style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
            <button type="submit"><?php echo $editando ? "Guardar Cambios" : "Registrar Libro"; ?></button>
            <?php if ($editando): ?>
                <a href="index.php" class="btn-cancelar">Cancelar</a>
            <?php endif; ?>
        </div>
    </form>

    <h2>Libros en Sistema</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Categoría</th>
                <th>Año</th>
                <th>Cantidad</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($listaLibros)): ?>
                <tr>
                    <td colspan="7" style="text-align: center; color: #7f8c8d;">No hay libros registrados en el inventario actualmente.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($listaLibros as $row): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($row['titulo']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['autor']); ?></td>
                        <td><?php echo htmlspecialchars($row['categoria']); ?></td>
                        <td><?php echo $row['anio_publicacion']; ?></td>
                        <td><?php echo $row['cantidad']; ?></td>
                        <td class="actions">
                            <a href="index.php?editar=<?php echo $row['id']; ?>" class="btn-edit">Editar</a>
                            <a href="index.php?eliminar=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('¿Seguro que desea eliminar este libro?')">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>