<?php
require "../config/db.php";

$id = $_GET['id'] ?? null;
if (!$id) die("ID no válido");

/* OBTENER ALUMNO */
$student = $conn->query("
    SELECT * FROM students WHERE id = $id
")->fetch_assoc();

if (!$student) die("Alumno no encontrado");

/* OBTENER CONTACTOS */
$contacts = $conn->query("
    SELECT * FROM student_contacts
    WHERE student_id = $id
")->fetch_all(MYSQLI_ASSOC);

$error = null;

if ($_POST) {

    if (empty($_POST['contacts']) || count($_POST['contacts']) < 1) {
        $error = "Debes tener al menos un contacto de emergencia.";
    } else {

        /* ACTUALIZAR ALUMNO */
        $stmt = $conn->prepare("
            UPDATE students SET
            full_name = ?, grade = ?, birth_date = ?, address = ?
            WHERE id = ?
        ");

        $stmt->bind_param(
            "ssssi",
            $_POST['full_name'],
            $_POST['grade'],
            $_POST['birth_date'],
            $_POST['address'],
            $id
        );

        $stmt->execute();

        /* ELIMINAR CONTACTOS ANTERIORES */
        $conn->query("DELETE FROM student_contacts WHERE student_id = $id");

        /* INSERTAR CONTACTOS NUEVOS */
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
                $id,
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
    <title>Editar alumno</title>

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
            background: #28a745;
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
        let contactIndex = <?= count($contacts) ?>;

        function addContact(name = '', relationship = '', phone = '', emergency = true) {
            const container = document.getElementById('contacts');

            const html = `
                <div class="contact">
                    <div class="contact-header">
                        <span>📞 Contacto</span>
                        <button type="button" class="btn btn-remove"
                            onclick="this.parentElement.parentElement.remove()">
                            Eliminar
                        </button>
                    </div>

                    <label>Nombre</label>
                    <input name="contacts[${contactIndex}][name]" value="${name}" required>

                    <label>Parentesco</label>
                    <input name="contacts[${contactIndex}][relationship]" value="${relationship}">

                    <label>Teléfono</label>
                    <input name="contacts[${contactIndex}][phone]" value="${phone}" required>

                    <label>
                        <input type="checkbox" name="contacts[${contactIndex}][is_emergency]"
                            ${emergency ? 'checked' : ''}>
                        Contacto de emergencia
                    </label>
                </div>
            `;

            container.insertAdjacentHTML('beforeend', html);
            contactIndex++;
        }
    </script>
</head>
<body>

<div class="container">
    <h2>✏️ Editar alumno</h2>

    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">

        <label>Nombre completo</label>
        <input name="full_name" value="<?= htmlspecialchars($student['full_name']) ?>" required>

        <label>Grado</label>
        <input name="grade" value="<?= htmlspecialchars($student['grade']) ?>">

        <label>Fecha de nacimiento</label>
        <input type="date" name="birth_date" value="<?= $student['birth_date'] ?>">

        <label>Dirección</label>
        <input name="address" value="<?= htmlspecialchars($student['address']) ?>">

        <h3>📞 Contactos</h3>

        <div id="contacts"></div>

        <button type="button" class="btn btn-add" onclick="addContact()">➕ Agregar contacto</button>

        <br>

        <button class="btn btn-save">Actualizar alumno</button>
    </form>

    <a href="index.php" class="back">⬅ Volver</a>
</div>

<script>
<?php foreach ($contacts as $c): ?>
    addContact(
        "<?= htmlspecialchars($c['name']) ?>",
        "<?= htmlspecialchars($c['relationship']) ?>",
        "<?= htmlspecialchars($c['phone']) ?>",
        <?= $c['is_emergency'] ? 'true' : 'false' ?>
    );
<?php endforeach; ?>
</script>

</body>
</html>
