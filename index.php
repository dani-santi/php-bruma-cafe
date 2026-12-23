
<?php 

//conectar con api-cliente
require __DIR__ . "/api-cliente.php";
$producto = null;
$error = "";

$cafes = apiGet("https://api.sampleapis.com/coffee/hot");


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuestra carta | Bruma Café</title>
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

    <main>
        <section class="hero">
            <div class="contenedor hero-contenido">
                <div class="hero-texto">
                    <p class="etiqueta">Café de especialidad</p>
                    <h1>La vida sabe mejor<br>con un buen café.</h1>
                    <p>Un rincón para hacer una pausa, descubrir nuevos sabores
                       y disfrutar de cada taza.</p>
                    <a class="boton" href="#carta">Descubre nuestra carta <span aria-hidden="true">↓</span></a>
                </div>
                <div class="hero-imagen">
                    <img src="https://images.unsplash.com/photo-1494314671902-399b18174975?auto=format&amp;fit=crop&amp;w=900&amp;q=85" alt="Una taza de café recién preparado">
                </div>
            </div>
        </section>

        <section class="contenedor carta" id="carta">
            <div class="titulo-seccion">
                <div>
                    <p class="etiqueta">Preparados al momento</p>
                    <h2>Nuestra carta</h2>
                </div>
                <p>3 especialidades calientes</p>
            </div>

            <div class="productos">

                    <?php 
                    foreach ($cafes as $cafe) { ?>
                    
                    <article class="tarjeta">
                        <a class="tarjeta-imagen" href="detalle.php?id=<?php echo $cafe["id"]; ?>">
                             
                            <img 
                            src="<?php echo $cafe["image"]; ?>" 
                            alt="<?Php echo $cafe ["name"]; ?>">
                        </a>                        
                        
                        <div class="tarjeta-contenido">
                            <h3><?php echo $cafe["title"] ?></h3>
                            
                            <a class="detalle.php" href="detalle.php?id=<?php echo $cafe["id"]; ?>">
                                Ver detalle <span aria-hidden="true">↗</span>

                            </a>
                        </div>
                    </article>
                    <?php } ?> 
            

            <!-- FIN DE LA TARJETA -->


            </div>
        </section>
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
