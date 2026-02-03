<?php
require "../config/db.php";

/* OBTENER TODOS LOS ALUMNOS */
$result = $conn->query("
    SELECT 
        full_name,
        grade,
        birth_date,
        address,
        phone_father,
        phone_mother,
        phone_tutor
    FROM students
    ORDER BY grade, full_name
");

/* CABECERAS PARA EXCEL */
header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=reporte_general_alumnos.csv");
header("Pragma: no-cache");
header("Expires: 0");

/* BOM PARA QUE EXCEL LEA UTF-8 */
echo "\xEF\xBB\xBF";

/* ENCABEZADOS */
echo "Nombre,Grado,Fecha Nacimiento,Dirección,Tel. Padre,Tel. Madre,Tel. Tutor\n";

/* FILAS */
while ($row = $result->fetch_assoc()) {
    echo "\"{$row['full_name']}\",";
    echo "\"{$row['grade']}\",";
    echo "\"{$row['birth_date']}\",";
    echo "\"{$row['address']}\",";
    echo "\"{$row['phone_father']}\",";
    echo "\"{$row['phone_mother']}\",";
    echo "\"{$row['phone_tutor']}\"\n";
}
