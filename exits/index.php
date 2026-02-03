<?php
require "../config/db.php";

$student_id = $_GET['id'] ?? null;
if (!$student_id) die("Alumno no especificado");

/* ALUMNO */
$student = $conn->query("
    SELECT full_name
    FROM students
    WHERE id = $student_id
")->fetch_assoc();

/* SALIDAS */
$exits = $conn->query("
    SELECT exit_date, justified, reason
    FROM student_exits
    WHERE student_id = $student_id
    ORDER BY exit_date DESC
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Salidas</title>
</head>
<body>

<h2>📋 Historial de salidas</h2>
<p><strong>Alumno:</strong> <?= htmlspecialchars($student['full_name']) ?></p>

<a href="create.php?id=<?= $student_id ?>">➕ Nueva salida</a>

<table border="1" cellpadding="6">
    <tr>
        <th>Fecha</th>
        <th>Justificada</th>
        <th>Motivo</th>
    </tr>

    <?php if ($exits->num_rows > 0): ?>
        <?php while ($e = $exits->fetch_assoc()): ?>
        <tr>
            <td><?= $e['exit_date'] ?></td>
            <td><?= $e['justified'] ? 'Sí' : 'No' ?></td>
            <td><?= htmlspecialchars($e['reason']) ?></td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="3">Sin salidas registradas</td>
        </tr>
    <?php endif; ?>
</table>

<br>
<a href="../students/view.php?id=<?= $student_id ?>">⬅ Volver al expediente</a>

</body>
</html>
