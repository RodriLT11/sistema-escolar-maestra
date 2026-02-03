<?php
require "../config/db.php";

$student_id = $_GET['student_id'] ?? null;
if (!$student_id) die("Alumno no válido");

if ($_POST) {

    $stmt = $conn->prepare("
        INSERT INTO medical_records
        (
            student_id,
            condition_name,
            description,
            allergies,
            medications,
            doctor_name,
            doctor_phone
        )
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "issssss",
        $student_id,
        $_POST['condition_name'],
        $_POST['description'],
        $_POST['allergies'],
        $_POST['medications'],
        $_POST['doctor_name'],
        $_POST['doctor_phone']
    );

    $stmt->execute();

    header("Location: view.php?id=$student_id");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro médico</title>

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
    background: #dc3545;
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
<h2>🩺 Nuevo registro médico</h2>

<form method="POST">
    <label>Condición médica *</label>
    <input name="condition_name" required>

    <label>Descripción</label>
    <textarea name="description"></textarea>

    <label>Alergias</label>
    <input name="allergies">

    <label>Medicamentos</label>
    <input name="medications">

    <label>Médico</label>
    <input name="doctor_name">

    <label>Teléfono del médico</label>
    <input name="doctor_phone">

    <button>Guardar registro</button>
</form>

<a href="view.php?id=<?= $student_id ?>" class="back">⬅ Volver</a>
</div>

</body>
</html>
