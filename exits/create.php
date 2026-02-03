<?php
require "../config/db.php";

$student_id = $_GET['student_id'] ?? null;
if (!$student_id) die("Alumno no válido");

if ($_POST) {

    /* INSERTAR SALIDA */
    $stmt = $conn->prepare("
        INSERT INTO justified_exits
        (
            student_id,
            exit_date,
            reason,
            authorized_by
        )
        VALUES (?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "isss",
        $student_id,
        $_POST['exit_date'],
        $_POST['reason'],
        $_POST['authorized_by']
    );

    $stmt->execute();
    $exit_id = $stmt->insert_id;

    /* SUBIR EVIDENCIA (OPCIONAL) */
    if (!empty($_FILES['evidence']['name'][0])) {

        $uploadDir = "../uploads/exits/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        foreach ($_FILES['evidence']['tmp_name'] as $i => $tmp) {

            if (!$tmp) continue;

            $name = time() . "_" . basename($_FILES['evidence']['name'][$i]);
            $path = $uploadDir . $name;

            move_uploaded_file($tmp, $path);

            $img = $conn->prepare("
                INSERT INTO exit_evidence (exit_id, file_path)
                VALUES (?, ?)
            ");
            $img->bind_param("is", $exit_id, $path);
            $img->execute();
        }
    }

    header("Location: ../students/view.php?id=$student_id");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Salida justificada</title>

<style>
body {
    font-family: "Segoe UI", Tahoma, sans-serif;
    background: #f0f4f8;
    padding: 30px;
}
.container {
    max-width: 600px;
    margin: auto;
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}
label {
    font-weight: 600;
    margin-top: 10px;
    display: block;
}
input, textarea {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border-radius: 6px;
    border: 1px solid #ccc;
}
textarea { resize: vertical; }
button {
    margin-top: 20px;
    background: #17a2b8;
    color: #fff;
    padding: 10px 18px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}
.back {
    display: inline-block;
    margin-top: 15px;
    text-decoration: none;
    color: #0d6efd;
}
</style>
</head>
<body>

<div class="container">
<h2>🚪 Registrar salida</h2>

<form method="POST" enctype="multipart/form-data">
    <label>Fecha de salida *</label>
    <input type="date" name="exit_date" required>

    <label>Motivo *</label>
    <textarea name="reason" required></textarea>

    <label>Autorizado por *</label>
    <input name="authorized_by" required>

    <label>Evidencia (opcional)</label>
    <input type="file" name="evidence[]" multiple accept="image/*">

    <button>Guardar salida</button>
</form>

<a href="../students/view.php?id=<?= $student_id ?>" class="back">⬅ Volver</a>
</div>

</body>
</html>
