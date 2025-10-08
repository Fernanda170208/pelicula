<?php
// procesar.php
require_once 'CatalogoPelicula.php';

session_start(); // Iniciar sesión para mensajes flash

$url_redireccion = 'index.php'; // URL a la que redirigir en caso de éxito o error

try {
    // 1. Configuración de errores para desarrollo
    error_reporting(E_ALL);
    ini_set('display_errors', 0); // No mostrar errores directamente en producción
    ini_set('log_errors', 1); // Registrar errores
    ini_set('error_log', __DIR__ . '/php_errors.log'); // Archivo de log de errores

    // 2. Comprobar si la solicitud es POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Método de solicitud no permitido.");
    }

    // 3. Crear instancia del catálogo de películas
    $catalogo = new CatalogoPeliculas('datos.txt');

    // 4. Obtener y sanear entradas del formulario
    $titulo = filter_input(INPUT_POST, 'titulo', FILTER_SANITIZE_STRING);
    $genero = filter_input(INPUT_POST, 'genero', FILTER_SANITIZE_STRING);
    $anyo = filter_input(INPUT_POST, 'anyo', FILTER_VALIDATE_INT);
    $calificacion = filter_input(INPUT_POST, 'calificacion', FILTER_VALIDATE_INT);
    $fecha_vista = filter_input(INPUT_POST, 'fecha_vista', FILTER_SANITIZE_STRING); // Las fechas son strings por ahora

    // 5. Validación del lado del servidor (más estricta que JS)
    $errores = [];

    if (empty($titulo) || strlen($titulo) < 2 || strlen($titulo) > 100) {
        $errores[] = "El título debe tener entre 2 y 100 caracteres.";
    }

    if (empty($genero) || strlen($genero) < 2 || strlen($genero) > 50) {
        $errores[] = "El género debe tener entre 2 y 50 caracteres.";
    }

    $anyo_actual = (int)date('Y');
    if ($anyo === false || $anyo < 1888 || $anyo > $anyo_actual) {
        $errores[] = "El año debe ser un número válido entre 1888 y el año actual.";
    }

    if ($calificacion === false || $calificacion < 1 || $calificacion > 5) {
        $errores[] = "La calificación debe ser un número entre 1 y 5.";
    }

    // Validación de fecha: formato y no futura
    if (empty($fecha_vista)) {
        $errores[] = "La fecha de visualización es obligatoria.";
    } else {
        $objeto_fecha = DateTime::createFromFormat('Y-m-d', $fecha_vista);
        if (!$objeto_fecha || $objeto_fecha->format('Y-m-d') !== $fecha_vista) {
            $errores[] = "La fecha de visualización no tiene un formato válido (YYYY-MM-DD).";
        } elseif ($objeto_fecha > new DateTime()) {
            $errores[] = "La fecha de visualización no puede ser en el futuro.";
        }
    }

    if (!empty($errores)) {
        // Si hay errores, redirigir al formulario con mensajes de error
        $url_redireccion .= '?mensaje=' . urlencode(implode('<br>', $errores)) . '&tipo=error';
        header("Location: " . $url_redireccion);
        exit;
    }

    // 6. Añadir la película al catálogo
    $catalogo->agregarPelicula($titulo, $genero, $anyo, $calificacion, $fecha_vista);

    // 7. Redirigir con mensaje de éxito
    $url_redireccion .= '?mensaje=' . urlencode('Película "' . htmlspecialchars($titulo) . '" registrada con éxito.') . '&tipo=success';
    header("Location: " . $url_redireccion);
    exit;

} catch (Exception $e) {
    // Capturar cualquier excepción lanzada en el proceso
    error_log("Error en procesar.php: " . $e->getMessage() . " - Pila: " . $e->getTraceAsString());
    $url_redireccion .= '?mensaje=' . urlencode('Ocurrió un error inesperado al procesar la solicitud. Por favor, intente de nuevo más tarde.') . '&tipo=error';
    header("Location: " . $url_redireccion);
    exit;
}
?>