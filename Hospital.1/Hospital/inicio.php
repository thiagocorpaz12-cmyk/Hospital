<?php
include 'conexion.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio - Hospital</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
</head>
<body class="bg-light">

<div class="container py-4">
    <h1 class="text-center mb-4">🏥 Hospital - Reserva de Turnos</h1>

    <!-- Selección dinámica de especialidad, médico y horario -->
    <div class="row mb-4">
        <div class="col-md-4">
            <select id="especialidad" class="form-select" required>
                <option value="">Seleccione una especialidad</option>
                <?php
                $query = "SELECT * FROM especialidades ORDER BY nombre ASC";
                $result = $conn->query($query);
                while ($row = $result->fetch_assoc()) {
                    echo "<option value='{$row['id_especialidad']}'>{$row['nombre']}</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-md-4">
            <select id="medico" class="form-select" disabled>
                <option value="">Seleccione un médico</option>
            </select>
        </div>
        <div class="col-md-4">
            <select id="horario" class="form-select" disabled>
                <option value="">Seleccione un horario</option>
            </select>
        </div>
    </div>

    <div id="info-medico" class="mb-4"></div>

    <script>
    document.getElementById('especialidad').addEventListener('change', function() {
        const id = this.value;
        const medicoSelect = document.getElementById('medico');
        const horarioSelect = document.getElementById('horario');
        medicoSelect.innerHTML = '<option value="">Cargando...</option>';
        horarioSelect.innerHTML = '<option value="">Seleccione un horario</option>';
        horarioSelect.disabled = true;
        document.getElementById('info-medico').innerHTML = '';
        if (id) {
            fetch('get_medicos.php?especialidad=' + id)
                .then(res => res.json())
                .then(data => {
                    medicoSelect.innerHTML = '<option value="">Seleccione un médico</option>';
                    if (data.length > 0) {
                        data.forEach(medico => {
                            medicoSelect.innerHTML += `<option value="${medico.id_medico}">${medico.nombre} ${medico.apellido}</option>`;
                        });
                        medicoSelect.disabled = false;
                    } else {
                        medicoSelect.innerHTML = '<option value="">No hay médicos</option>';
                        medicoSelect.disabled = true;
                    }
                });
        } else {
            medicoSelect.innerHTML = '<option value="">Seleccione un médico</option>';
            medicoSelect.disabled = true;
        }
    });

    document.getElementById('medico').addEventListener('change', function() {
        const id = this.value;
        const horarioSelect = document.getElementById('horario');
        horarioSelect.innerHTML = '<option value="">Cargando...</option>';
        if (id) {
            fetch('get_horarios.php?medico=' + id)
                .then(res => res.json())
                .then(data => {
                    horarioSelect.innerHTML = '<option value="">Seleccione un horario</option>';
                    if (data.length > 0) {
                        data.forEach(horario => {
                            horarioSelect.innerHTML += `<option value="${horario.id_agenda}">${horario.fecha} ${horario.hora}</option>`;
                        });
                        horarioSelect.disabled = false;
                    } else {
                        horarioSelect.innerHTML = '<option value="">No hay horarios</option>';
                        horarioSelect.disabled = true;
                    }
                });

            // Mostrar info del médico seleccionado (opcional)
            fetch('get_medicos.php?especialidad=' + document.getElementById('especialidad').value)
                .then(res => res.json())
                .then(data => {
                    const medico = data.find(m => m.id_medico == id);
                    if (medico) {
                        document.getElementById('info-medico').innerHTML = `<div class='alert alert-info'>Médico seleccionado: <strong>${medico.nombre} ${medico.apellido}</strong></div>`;
                    }
                });
        } else {
            horarioSelect.innerHTML = '<option value="">Seleccione un horario</option>';
            horarioSelect.disabled = true;
            document.getElementById('info-medico').innerHTML = '';
        }
    });
    </script>
</div>

</body>
</html>
