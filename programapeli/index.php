<?php
// index.php
require_once 'CatalogoPelicula.php';
$catalogo = new CatalogoPeliculas('datos.txt'); // Inicializa el catálogo
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Película</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container">
        <h1>Registrar Nueva Película</h1>

        <?php
        if (isset($_GET['mensaje'])) {
            $tipo = $_GET['tipo'] ?? 'info';
            echo '<div class="message ' . htmlspecialchars($tipo) . '">' . htmlspecialchars($_GET['mensaje']) . '</div>';
        }
        ?>

        <form id="formularioPelicula" action="procesar.php" method="POST" novalidate>
            <div class="form-group">
                <label for="titulo">Título:</label>
                <input type="text" id="titulo" name="titulo" required minlength="2" maxlength="100">
                <div class="error-message" id="titulo-error"></div>
            </div>

            <div class="form-group">
                <label for="genero">Género:</label>
                <input type="text" id="genero" name="genero" required minlength="2" maxlength="50">
                <div class="error-message" id="genero-error"></div>
            </div>

            <div class="form-group">
                <label for="anyo">Año:</label>
                <input type="number" id="anyo" name="anyo" required min="1888" max="<?php echo date('Y'); ?>">
                <div class="error-message" id="anyo-error"></div>
            </div>

            <div class="form-group">
                <label for="calificacion">Calificación (1-5 estrellas):</label>
                <select id="calificacion" name="calificacion" required>
                    <option value="">Seleccione una calificación</option>
                    <option value="1">1 Estrella</option>
                    <option value="2">2 Estrellas</option>
                    <option value="3">3 Estrellas</option>
                    <option value="4">4 Estrellas</option>
                    <option value="5">5 Estrellas</option>
                </select>
                <div class="error-message" id="calificacion-error"></div>
            </div>

            <div class="form-group">
                <label for="fecha_vista">Fecha de visualización:</label>
                <input type="date" id="fecha_vista" name="fecha_vista" required max="<?php echo date('Y-m-d'); ?>">
                <div class="error-message" id="fecha_vista-error"></div>
            </div>

            <div class="button-group">
                <button type="submit">Registrar Película</button>
                <a href="listar.php" class="btn-link">Ver Listado de Películas</a>
            </div>
        </form>
    </div>

    <script>
        // JavaScript para validación del lado del cliente
        document.getElementById('formularioPelicula').addEventListener('submit', function(event) {
            let esValido = true;
            const titulo = document.getElementById('titulo');
            const genero = document.getElementById('genero');
            const anyo = document.getElementById('anyo');
            const calificacion = document.getElementById('calificacion');
            const fechaVista = document.getElementById('fecha_vista');
            const anyoActual = new Date().getFullYear();
            const fechaActual = new Date().toISOString().split('T')[0]; // YYYY-MM-DD

            // Función para mostrar errores
            function mostrarError(elemento, mensaje) {
                let divError = document.getElementById(elemento.id + '-error');
                if (!divError) { // Crear el div si no existe
                    const nuevoDivError = document.createElement('div');
                    nuevoDivError.classList.add('error-message');
                    nuevoDivError.id = elemento.id + '-error';
                    elemento.parentNode.appendChild(nuevoDivError);
                    divError = nuevoDivError;
                }
                divError.textContent = mensaje;
                elemento.classList.add('input-error'); // Estilo visual para el input
                divError.style.color = 'red';
                divError.style.fontSize = '0.85em';
                divError.style.marginTop = '5px';
            }

            // Función para limpiar errores
            function limpiarError(elemento) {
                const divError = document.getElementById(elemento.id + '-error');
                if (divError) {
                    divError.textContent = '';
                }
                elemento.classList.remove('input-error');
            }

            // Validar Título
            if (titulo.value.trim().length < 2 || titulo.value.trim().length > 100) {
                mostrarError(titulo, 'El título debe tener entre 2 y 100 caracteres.');
                esValido = false;
            } else {
                limpiarError(titulo);
            }

            // Validar Género
            if (genero.value.trim().length < 2 || genero.value.trim().length > 50) {
                mostrarError(genero, 'El género debe tener entre 2 y 50 caracteres.');
                esValido = false;
            } else {
                limpiarError(genero);
            }

            // Validar Año
            const valorAnyo = parseInt(anyo.value);
            if (isNaN(valorAnyo) || valorAnyo < 1888 || valorAnyo > anyoActual) {
                mostrarError(anyo, `El año debe ser un número entre 1888 y ${anyoActual}.`);
                esValido = false;
            } else {
                limpiarError(anyo);
            }

            // Validar Calificación
            const valorCalificacion = parseInt(calificacion.value);
            if (isNaN(valorCalificacion) || valorCalificacion < 1 || valorCalificacion > 5) {
                mostrarError(calificacion, 'Seleccione una calificación válida (1-5).');
                esValido = false;
            } else {
                limpiarError(calificacion);
            }

            // Validar Fecha de visualización
            if (fechaVista.value === '') {
                mostrarError(fechaVista, 'La fecha de visualización es obligatoria.');
                esValido = false;
            } else if (fechaVista.value > fechaActual) {
                 mostrarError(fechaVista, 'La fecha no puede ser futura.');
                 esValido = false;
            }
            else {
                limpiarError(fechaVista);
            }

            if (!esValido) {
                event.preventDefault(); // Evita que el formulario se envíe si hay errores
            }
        });
    </script>
</body>
</html> 