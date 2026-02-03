<?php
require "../config/db.php";

$id = $_GET['id'] ?? null;
if (!$id) die("Alumno no válido");

$student = $conn->query("
    SELECT 
        full_name,
        grade,
        birth_date,
        address,
        phone_father,
        phone_mother,
        phone_tutor
    FROM students
    WHERE id = $id
")->fetch_assoc();

if (!$student) die("Alumno no encontrado");

/* CABECERAS PARA EXCEL */
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=alumno_{$id}.csv");
header("Pragma: no-cache");
header("Expires: 0");

/* CONTENIDO CSV */
echo "Campo,Valor\n";
echo "Nombre,{$student['full_name']}\n";
echo "Grado,{$student['grade']}\n";
echo "Fecha de nacimiento,{$student['birth_date']}\n";
echo "Dirección,{$student['address']}\n";
echo "Teléfono Padre,{$student['phone_father']}\n";
echo "Teléfono Madre,{$student['phone_mother']}\n";
echo "Teléfono Tutor,{$student['phone_tutor']}\n";
