<?php
require "../config/db.php";

$id = $_GET['id'] ?? null;
if (!$id) die("ID no válido");

/* ALUMNO */
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
if (!$student) die("Alumno no encontrado");

/* CONTACTOS */
$contacts = $conn->prepare("
    SELECT name, relationship, phone, is_emergency
    FROM student_contacts
    WHERE student_id = ?
");
$contacts->bind_param("i", $id);
$contacts->execute();
$contacts = $contacts->get_result();

/* REGISTROS MÉDICOS */
$medical = $conn->prepare("
    SELECT *
    FROM medical_records
    WHERE student_id = ?
    ORDER BY created_at DESC
");
$medical->bind_param("i", $id);
$medical->execute();
$medical = $medical->get_result();

/* SALIDAS JUSTIFICADAS */
$exits = $conn->prepare("
    SELECT *
    FROM justified_exits
    WHERE student_id = ?
    ORDER BY exit_date DESC
");
$exits->bind_param("i", $id);
$exits->execute();
$exits = $exits->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Expediente del alumno</title>

    <style>
        body {
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: #f0f4f8;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: #fff;
            padding: 25px 30px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }

        h2 { margin-top: 0; }
        h3 {
            margin-top: 30px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 6px;
        }

        .info p { margin: 6px 0; font-size: 14px; }
        .info strong { width: 170px; display: inline-block; }

        .card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-top: 12px;
            border-left: 4px solid #0d6efd;
        }

        .medical { border-left-color: #dc3545; }
        .exit { border-left-color: #17a2b8; }

        .btn {
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 6px;
            font-size: 14px;
            color: #fff;
            display: inline-block;
            margin-top: 10px;
        }

        .btn-edit { background: #ffc107; color:#000; }
        .btn-back { background: #6c757d; }
        .btn-medical { background: #dc3545; }
        .btn-exit { background: #17a2b8; }

        .actions {
            margin-top: 30px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .empty {
            font-size: 14px;
            color: #777;
            margin-top: 10px;
        }

        img {
            max-width: 120px;
            border-radius: 6px;
            margin-top: 8px;
        }
    </style>
</head>
<body>

<div class="container">

<h2>📄 Expediente del alumno</h2>

<!-- DATOS -->
<div class="info">
    <p><strong>Nombre:</strong> <?= htmlspecialchars($student['full_name']) ?></p>
    <p><strong>Grado:</strong> <?= htmlspecialchars($student['grade'] ?? '—') ?></p>
    <p><strong>Fecha nacimiento:</strong> <?= $student['birth_date'] ?? '—' ?></p>
    <p><strong>Dirección:</strong> <?= htmlspecialchars($student['address'] ?? '—') ?></p>
</div>

<!-- CONTACTOS -->
<h3>📞 Contactos</h3>
<?php if ($contacts->num_rows): while ($c = $contacts->fetch_assoc()): ?>
    <div class="card">
        <p><strong>Nombre:</strong> <?= htmlspecialchars($c['name']) ?></p>
        <p><strong>Parentesco:</strong> <?= htmlspecialchars($c['relationship'] ?? '—') ?></p>
        <p><strong>Teléfono:</strong> <?= htmlspecialchars($c['phone']) ?></p>
        <p><strong>Emergencia:</strong> <?= $c['is_emergency'] ? 'Sí' : 'No' ?></p>
    </div>
<?php endwhile; else: ?>
    <div class="empty">No hay contactos</div>
<?php endif; ?>

<!-- REGISTROS MÉDICOS -->
<h3>🩺 Registros médicos</h3>
<a class="btn btn-medical" href="medical_create.php?student_id=<?= $id ?>">➕ Agregar registro médico</a>

<?php if ($medical->num_rows): while ($m = $medical->fetch_assoc()): ?>
    <div class="card medical">
        <p><strong>Condición:</strong> <?= htmlspecialchars($m['condition_name']) ?></p>
        <p><strong>Alergias:</strong> <?= htmlspecialchars($m['allergies'] ?? '—') ?></p>
        <p><strong>Medicamentos:</strong> <?= htmlspecialchars($m['medications'] ?? '—') ?></p>
        <p><strong>Médico:</strong> <?= htmlspecialchars($m['doctor_name'] ?? '—') ?></p>
        <p><strong>Teléfono:</strong> <?= htmlspecialchars($m['doctor_phone'] ?? '—') ?></p>
        <p><strong>Fecha:</strong> <?= $m['created_at'] ?></p>
    </div>
<?php endwhile; else: ?>
    <div class="empty">No hay registros médicos</div>
<?php endif; ?>

<!-- SALIDAS JUSTIFICADAS -->
<h3>🚪 Salidas justificadas</h3>
<a class="btn btn-exit" href="../exits/create.php?student_id=<?= $id ?>">➕ Registrar salida</a>

<?php if ($exits->num_rows): while ($e = $exits->fetch_assoc()): ?>
    <div class="card exit">
        <p><strong>Fecha:</strong> <?= $e['exit_date'] ?></p>
        <p><strong>Motivo:</strong> <?= htmlspecialchars($e['reason']) ?></p>
        <p><strong>Autorizado por:</strong> <?= htmlspecialchars($e['authorized_by']) ?></p>

        <?php
        $ev = $conn->query("
            SELECT image_path
            FROM exit_evidence
            WHERE exit_id = {$e['id']}
        ");
        while ($img = $ev->fetch_assoc()):
        ?>
            <img src="<?= htmlspecialchars($img['file_path']) ?>">
        <?php endwhile; ?>
    </div>
<?php endwhile; else: ?>
    <div class="empty">No hay salidas registradas</div>
<?php endif; ?>

<div class="actions">
    <a class="btn btn-edit" href="edit.php?id=<?= $id ?>">✏️ Editar</a>
    <a class="btn btn-back" href="index.php">⬅ Volver</a>
</div>

</div>
</body>
</html>
