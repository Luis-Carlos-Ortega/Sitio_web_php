<?php
$nombreEntrenador = "Luis Carlos Ortega";
$tituloPagina = "Entrenador Personal";
$rutaCSS = "css/styles.css";

$subtituloHero = "TRANSFORMA TU CUERPO";
$tituloPrincipal = "DISCIPLINA<br>ENFOQUE<br>RESULTADOS";
$descripcionHero = "Planes de entrenamiento personalizados, nutrición y acompañamiento para llevarte a <strong>tu mejor versión</strong>.";

$iconoDumbbell = "img/mancuerna.png"; 
$tituloCTA = "¿LISTO PARA CAMBIAR <span class='resaltado'>TU VIDA?</span>";
$descripcionCTA = "Agenda tu asesoría y comencemos a trabajar en tus objetivos.";
$textoBotonCTA = "AGENDA TU ASESORÍA ";

$servicios = [
    [
        "titulo" => "PLANES PERSONALIZADOS",
        "descripcion" => "Entrenamientos adaptados a ti y a tus objetivos."
    ],
    [
        "titulo" => "NUTRICIÓN INTELIGENTE",
        "descripcion" => "Guía nutricional para maximizar tus resultados."
    ]
];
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
                <a href="sobre_mi.php">Sobre Mí</a>
                <a href="servicios.php">Servicios</a>
                <a href="contacto.php">Contacto</a>
            </div>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-texto">
            <p class="tagline"><?php echo $subtituloHero; ?></p>
            <h1><?php echo $tituloPrincipal; ?></h1>
            <p class="descripcion"><?php echo $descripcionHero; ?></p>

        <div class="hero-botones">
            <a href="#planes" class="btn-primario">QUIERO MI PLAN &gt;</a>
        </div>
        </div>
    
        <div class="hero-imagen">
            <img src="img/entrenador.png" alt="Entrenador Personal">
        </div>
    </section>

    <section class="servicios-grid">
        <?php foreach ($servicios as $servicio): ?>
            <div class="tarjeta-servicio">
                <h3><?php echo $servicio['titulo']; ?></h3>
                <p><?php echo $servicio['descripcion']; ?></p>
            </div>
        <?php endforeach; ?>
    </section>

    <?php

?>

    <!-- Parte final -->
    <section class="contenedor-final">
        <div class="banner-cta">
            
            <!-- Parte Izquierda: Icono y Título -->
            <div class="cta-izquierda">
                <img src="<?php echo $iconoDumbbell; ?>" alt="Icono Mancuerna" class="icono-dumbbell">
                <h2><?php echo $tituloCTA; ?></h2>
            </div>
            
            <!-- Parte Central - línea divisoria izquierda -->
            <div class="cta-central">
                <p><?php echo $descripcionCTA; ?></p>
            </div>
            
            <!-- Parte Derecha: Botón -->
            <div class="cta-derecha">
                <a href="#contacto" class="btn-neon-final">
                    <?php echo $textoBotonCTA; ?> <span>&gt;</span>
                </a>
            </div>
            
        </div>
    </section>

</body>
</html>