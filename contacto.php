<?php
$nombreEntrenador = "Luis Carlos Ortega";
$tituloPagina = "Contacto";
$rutaCSS = "css/contacto.css";
    
$tituloCTA = "Luis Carlos Ortega";
$descripcionCTA = "WhatsApp - Instagram - Outlook";
$textoBotonCTA = "@2026";   

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $tituloPagina; ?></title>
  <link rel="stylesheet" href="<?php echo $rutaCSS; ?>">
</head>

<body>
    <header class="navbar">
        <div class="logo">
                <h2><?php echo $nombreEntrenador; ?></h2>
        </div>
    
        <nav>
            <div>
                <a href="index.php">Inicio</a>
                <a href="sobre_mi.php">Sobre Mí</a>
                <a href="servicios.php">Servicios</a>
            </div>
        </nav>
    </header>

    <main class="contenedor-principal">
        <div class="contenedor-texto">
        <h1>Contacto</h1>
        <p>Estoy aquí para ayudarte</p>
        </div>
    </main>

    <div class="contenedor-contacto">

    <!-- Tarjeta 1: Formulario -->
    <section class="tarjeta-contacto">
        <form action="#" method="POST">
            <label for="nombre">Nombre completo:</label>
            <input type="text" id="nombre" name="nombre">

            <label for="correo">Correo electrónico:</label>
            <input type="email" id="correo" name="correo">

            <label for="cel">Celular:</label>
            <input type="text" id="cel" name="cel">

            <label for="objetivo">¿Cuál es tu objetivo principal?:</label>
            <input type="text" id="objetivo" name="objetivo">

            <button type="submit" class="btn-enviar">Enviar</button>
        </form>
    </section>

    <!-- Tarjeta 2: Información -->
    <section class="tarjeta-contacto">
        <div class="info-item">
            <h3>WhatsApp</h3>
            <h4>300123456</h4>
        </div>
        <div class="info-item">
            <h3>Correo</h3>
            <h4>lucho@hotmail.com</h4>
        </div>
        <div class="info-item">
            <h3>Ubicación</h3>
            <h4>Bogotá - Colombia</h4>
        </div>
    </section>

</div>

    <section class="contenedor-final">
        <div class="banner-cta">
            
            <!-- Parte Izquierda: Icono y Título -->
            <div class="cta-izquierda">
                <!--<img src="<?php echo $iconoDumbbell; ?>" alt="Icono Mancuerna" class="icono-dumbbell">-->
                <h2><?php echo $tituloCTA; ?></h2>
            </div>
            
            <!-- Parte Central: Descripción (con la línea divisoria a la izquierda) -->
            <div class="cta-central">
                <?php echo $descripcionCTA; ?>
            </div>
            
            <!-- Parte Derecha: Botón Neón -->
            <div class="cta-derecha">
                    <?php echo $textoBotonCTA; ?> 
                </a>
            </div>
            
        </div>
    </section>

</body>
</html>