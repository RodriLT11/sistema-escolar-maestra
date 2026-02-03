<?php
require "../config/db.php";

$error = null;

if ($_POST) {

    /* VALIDAR AL MENOS 1 CONTACTO */
    if (empty($_POST['contacts']) || count($_POST['contacts']) < 1) {
        $error = "Debes agregar al menos un contacto de emergencia.";
    } else {

        /* INSERTAR ALUMNO */
        $stmt = $conn->prepare("
            INSERT INTO students (full_name, grade, birth_date, address)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "ssss",
            $_POST['full_name'],
            $_POST['grade'],
            $_POST['birth_date'],
            $_POST['address']
        );

        $stmt->execute();
        $student_id = $stmt->insert_id;

        /* INSERTAR CONTACTOS */
        $contactStmt = $conn->prepare("
            INSERT INTO student_contacts
            (student_id, name, relationship, phone, is_emergency)
            VALUES (?, ?, ?, ?, ?)
        ");

        foreach ($_POST['contacts'] as $c) {

            if (empty($c['name']) || empty($c['phone'])) {
                continue;
            }

            $isEmergency = isset($c['is_emergency']) ? 1 : 0;

            $contactStmt->bind_param(
                "isssi",
                $student_id,
                $c['name'],
                $c['relationship'],
                $c['phone'],
                $isEmergency
            );

            $contactStmt->execute();
        }

        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo alumno</title>

    <style>
        body {
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: #f0f4f8;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }

        h2 {
            margin-bottom: 20px;
        }

        label {
            font-size: 14px;
            font-weight: 600;
            display: block;
            margin-top: 10px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        .contact {
            border: 1px dashed #ccc;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
            background: #f9fafb;
        }

        .contact-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .btn {
            padding: 8px 14px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-add {
            background: #198754;
            color: #fff;
        }

        .btn-remove {
            background: #dc3545;
            color: #fff;
        }

        .btn-save {
            background: #0d6efd;
            color: #fff;
            margin-top: 20px;
        }

        .back {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #0d6efd;
            font-size: 14px;
        }

        .error {
            background: #fdecea;
            color: #842029;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
        }
    </style>

    <script>
        let contactIndex = 0;

        function addContact() {
            const container = document.getElementById('contacts');

            const html = `
                <div class="contact">
                    <div class="contact-header">
                        <span>📞 Contacto</span>
                        <button type="button" class="btn btn-remove" onclick="this.parentElement.parentElement.remove()">Eliminar</button>
                    </div>

                    <label>Nombre</label>
                    <input name="contacts[${contactIndex}][name]" required>

                    <label>Parentesco</label>
                    <input name="contacts[${contactIndex}][relationship]" placeholder="Ej. Madre, Tío, Abuela">

                    <label>Teléfono</label>
                    <input name="contacts[${contactIndex}][phone]" required>

                    <label>
                        <input type="checkbox" name="contacts[${contactIndex}][is_emergency]" checked>
                        Contacto de emergencia
                    </label>
                </div>
            `;

            container.insertAdjacentHTML('beforeend', html);
            contactIndex++;
        }

        window.onload = addContact; // mínimo 1 contacto
    </script>
</head>
<body>

<div class="container">
    <h2>➕ Nuevo alumno</h2>

    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">

        <label>Nombre completo</label>
        <input name="full_name" required>

        <label>Grado</label>
        <input name="grade">

        <label>Fecha de nacimiento</label>
        <input type="date" name="birth_date">

        <label>Dirección</label>
        <input name="address">

        <h3>📞 Contactos</h3>

        <div id="contacts"></div>

        <button type="button" class="btn btn-add" onclick="addContact()">➕ Agregar contacto</button>

        <br>

        <button class="btn btn-save">Guardar alumno</button>
    </form>

    <a href="index.php" class="back">⬅ Volver</a>
</div>

</body>
</html>
