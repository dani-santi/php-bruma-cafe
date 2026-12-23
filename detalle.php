<?php
require __DIR__ . "/api-cliente.php";

$id = $_GET["id"];

$cafe = apiGet("https://api.sampleapis.com/coffee/hot/" . $id);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latte | Bruma Café</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <header class="cabecera">
        <div class="contenedor navegacion">
            <a class="marca" href="index.php">bruma<span>.</span>
                <small>CAFÉ DE ESPECIALIDAD</small>
            </a>
            <nav aria-label="Navegación principal">
                <a href="index.php">Inicio</a>
                <a href="index.php#carta">Nuestra carta</a>
            </nav>
        </div>
    </header>

    <main class="contenedor pagina-detalle">
        <a class="volver" href="index.php#carta"><span aria-hidden="true">←</span> Volver a la carta</a>

        <article class="detalle">
            <div class="detalle-imagen">
                <img
                src="<?php echo $cafe ["image"]; ?>"
                alt="<?php echo $cafe ["title"]; ?>">
            </div>

            <div class="detalle-contenido">
                <p class="etiqueta">La carta de Bruma · Cafés calientes</p>
                <h1>Latte</h1>
                <p class="detalle-descripcion">
                    Una combinación delicada de espresso y leche vaporizada
                    con una textura suave y cremosa.
                    Una elección perfecta para disfrutar de un café equilibrado.
                </p>

                <section class="detalle-ingredientes">
                    <h2>Ingredientes</h2>
                    <ul>
                        <li>Espresso</li>
                        <li>Leche vaporizada</li>
                    </ul>
                </section>

                <a class="boton boton-oscuro" href="index.php#carta">
                    Explorar otros cafés <span aria-hidden="true">↗</span>
                </a>
            </div>
        </article>
    </main>

    <footer class="pie">
        <div class="contenedor pie-contenido">
            <a class="marca" href="index.php">bruma<span>.</span></a>
            <p>El placer de un buen café.</p>
            <small>Bruma Café · Proyecto didáctico</small>
        </div>
    </footer>
</body>
</html>
