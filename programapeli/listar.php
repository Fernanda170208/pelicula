<?php
// listar.php
require_once 'CatalogoPelicula.php';

session_start();

$catalogo = new CatalogoPeliculas('datos.txt');
$peliculas = [];
$filtroAnyo = $_GET['filtro_anyo'] ?? '';
$filtroGenero = $_GET['filtro_genero'] ?? '';
$mensaje = $_GET['mensaje'] ?? '';
$tipo = $_GET['tipo'] ?? 'info';

try {
    // Obtener listas únicas para los filtros
    $generosUnicos = $catalogo->obtenerGenerosUnicos();
    $anyosUnicos = $catalogo->obtenerAnyosUnicos();

    // Filtrar películas
    $peliculas = $catalogo->filtrarPeliculas($filtroAnyo, $filtroGenero);

} catch (Exception $e) {
    error_log("Error en listar.php: " . $e->getMessage());
    $mensaje = "Error al cargar las películas: " . $e->getMessage();
    $tipo = 'error';
    $peliculas = []; // Asegurarse de que no haya películas si hay un error de carga
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Películas</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container">
        <h1>Catálogo de Películas Vistas</h1>

        <?php if (!empty($mensaje)): ?>
            <div class="message <?php echo htmlspecialchars($tipo); ?>">
                <?php echo htmlspecialchars($mensaje); ?>
            </div>
        <?php endif; ?>

        <h2>Filtrar Películas</h2>
        <form action="listar.php" method="GET" class="filter-form">
            <div class="form-group">
                <label for="filtro_anyo">Año:</label>
                <select id="filtro_anyo" name="filtro_anyo">
                    <option value="">Todos los años</option>
                    <?php foreach ($anyosUnicos as $anyo_opcion): ?>
                        <option value="<?php echo htmlspecialchars($anyo_opcion); ?>"
                                <?php echo ($filtroAnyo == $anyo_opcion) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($anyo_opcion); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="filtro_genero">Género:</label>
                <select id="filtro_genero" name="filtro_genero">
                    <option value="">Todos los géneros</option>
                    <?php foreach ($generosUnicos as $genero_opcion): ?>
                        <option value="<?php echo htmlspecialchars($genero_opcion); ?>"
                                <?php echo (strtolower($filtroGenero) == strtolower($genero_opcion)) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($genero_opcion); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit">Filtrar</button>
            <a href="listar.php" class="btn-link">Limpiar Filtros</a>
        </form>

        <h2>Películas Registradas</h2>
        <div class="movie-list">
            <?php if (count($peliculas) > 0): ?>
                <?php foreach ($peliculas as $pelicula): ?>
                    <div class="movie-item">
                        <h3><?php echo htmlspecialchars($pelicula->titulo); ?></h3>
                        <p><strong>Género:</strong> <?php echo htmlspecialchars($pelicula->genero); ?></p>
                        <p><strong>Año:</strong> <?php echo htmlspecialchars($pelicula->anyo); ?></p>
                        <p><strong>Calificación:</strong> <span class="rating-stars"><?php echo $pelicula->obtenerEstrellasCalificacion(); ?></span> (<?php echo htmlspecialchars($pelicula->calificacion); ?>/5)</p>
                        <p class="meta-info">Vista el: <?php echo htmlspecialchars(date('d/m/Y', strtotime($pelicula->fecha_vista))); ?></p>
                        <!-- Opcional: botón de eliminar -->
                        <!-- <a href="eliminar.php?id=<?php echo htmlspecialchars($pelicula->id); ?>" class="btn-link" onclick="return confirm('¿Está seguro de que desea eliminar esta película?');">Eliminar</a> -->
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-results">
                    <p>No se encontraron películas que coincidan con los filtros o no hay películas registradas.</p>
                </div>
            <?php endif; ?>
        </div>
        <div class="button-group">
            <a href="index.php" class="btn-link">Volver al Formulario de Registro</a>
        </div>
    </div>
</body>
</html>