<?php
require "../config/db.php";

/* OBTENER ALUMNOS */
$students = $conn->query("
    SELECT id, full_name, grade
    FROM students
    ORDER BY full_name
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alumnos</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: linear-gradient(120deg, #f0f4f8, #e9eff5);
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: #fff;
            padding: 25px 30px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }

        h2 {
            margin: 0 0 20px;
            font-weight: 600;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        /* BOTONES */
        .btn {
            display: inline-block;
            padding: 9px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
            white-space: nowrap;
            border: none;
            cursor: pointer;
        }

        .btn-add {
            background: #198754;
            color: #fff;
        }

        .btn-view {
            background: #0d6efd;
            color: #fff;
        }

        .btn-edit {
            background: #ffc107;
            color: #000;
        }

        .btn-excel {
            background: #20c997;
            color: #fff;
        }

        .btn-delete {
            background: #dc3545;
            color: #fff;
        }

        .btn:hover {
            transform: translateY(-1px);
            opacity: 0.95;
        }

        .btn-delete:hover {
            background: #bb2d3b;
        }

        /* TABLA */
        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 8px;
        }

        thead {
            background: #f1f3f5;
        }

        th {
            padding: 12px;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #555;
            text-align: left;
        }

        td {
            padding: 12px;
            font-size: 14px;
            border-top: 1px solid #eee;
        }

        tbody tr:hover {
            background: #f8f9fa;
        }

        /* BADGE */
        .badge {
            background: #e7f1ff;
            color: #0d6efd;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        /* ACCIONES */
        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #888;
        }

        @media (max-width: 600px) {
            body {
                padding: 20px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .actions {
                flex-direction: column;
                width: 100%;
            }
        }
    </style>

    <script>
        function confirmDelete() {
            return confirm(
                "⚠️ ¿Eliminar este alumno?\n\n" +
                "Se borrarán también:\n" +
                "• Contactos de emergencia\n" +
                "• Registros médicos\n" +
                "• Salidas justificadas y fotos\n\n" +
                "Esta acción NO se puede deshacer."
            );
        }
    </script>
</head>
<body>

<div class="container">

    <div class="header">
        <h2>📘 Lista de alumnos</h2>
        <div class="actions">
            <a href="create.php" class="btn btn-add">➕ Nuevo alumno</a>
            <a href="export_all_excel.php" class="btn btn-excel">📊 Reporte general</a>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Grado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>

        <?php if ($students && $students->num_rows > 0): ?>
            <?php while ($s = $students->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($s['full_name']) ?></td>
                <td>
                    <span class="badge"><?= htmlspecialchars($s['grade'] ?? '—') ?></span>
                </td>
                <td>
                    <div class="actions">
                        <a class="btn btn-view" href="view.php?id=<?= $s['id'] ?>">👁 Ver</a>
                        <a class="btn btn-edit" href="edit.php?id=<?= $s['id'] ?>">✏️ Editar</a>

                        <form action="delete.php" method="POST" onsubmit="return confirmDelete();">
                            <input type="hidden" name="id" value="<?= $s['id'] ?>">
                            <button type="submit" class="btn btn-delete">🗑 Eliminar</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="3" class="empty">No hay alumnos registrados</td>
            </tr>
        <?php endif; ?>

        </tbody>
    </table>

</div>

</body>
</html>
