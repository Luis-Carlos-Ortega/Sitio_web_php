<?php
$nombreEntrenador = "Luis Carlos Ortega";
$tituloPagina = "Sobre mi";
$rutaCSS = "css/sobre_mi.css";

$subtituloHero = "TRANSFORMA TU CUERPO";
$tituloPrincipal = "DISCIPLINA<br>ENFOQUE<br>RESULTADOS";
$descripcion = "Planes de entrenamiento personalizados, nutrición y acompañamiento para llevarte a <strong>tu mejor versión</strong>.";

$iconoDumbbell = "img/mancuerna.png"; 
$tituloCTA = "¿LISTO PARA CAMBIAR <span class='resaltado'>TU VIDA?</span>";
$descripcionCTA = "Agenda tu asesoría y comencemos a trabajar en tus objetivos.";
$textoBotonCTA = "AGENDA TU ASESORÍA";

$servicios = [
    [
        "titulo" => "10+",
        "descripcion" => "Años de experiencia"
    ],
    [
        "titulo" => "200+",
        "descripcion" => "Alumnos transformados"
    ],
    [
        "titulo" => "100%",
        "descripcion" => "Compromiso contigo"
    ]
];

$servicios2 = [
    [
        "titulo" => "Certificaciones",
        "descripcion" => "Entrenador Certificado por el COCED.
        Asesor en nutrición deportiva.
        Actualización continua en entrenamiento y composición corporal."
    ],
    [
        "titulo" => "Mi compromiso contigo",
        "descripcion" => "Si decides trabajar conmigo, tendrás mucho más que una rutina de ejercicios.
        contaras con un acompañamiento constante, seguimiento de tus avances y los ajhustes necesarios para que alcances
        tus objetivos de forma segura y eficiente."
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
                <a href="index.php">Inicio</a>
                <a href="servicios.php">Servicios</a>
                <a href="contacto.php">Contacto</a>
            </div>
        </nav>
    </header>

    <main class="contenedor-principal">
        <div class="contenedor-texto">
        <h1>Sobre Mí</h1>
        <p>Más que un entrenador, tu aliado para transformar tu vida</p>
        </div>
    </main>

    <section class="hero">
        <div class="hero-texto">
            <p class="tagline"><?php echo $subtituloHero; ?></p>
            <p class="descripcion">
                Hola, soy Luis Carlos Ortega, entrenador personal apasioonado por ayudar a las personalizados
                a alcanzar su mejor versión mediante el entrenamiento inteligente, la nutricion adecuada y la disciplina.
                <br>
                Mi proposito es demostrar que cualquier persona puede transformar su cuerpo y mejorar su spl_autoloadcon un plan 
                personalizado, constancia y el acompañamiento correcto.
                Cada cliente tiene objetivos, necesidades y ritmos diferentes, por eso diseño programas adaptados a cada proceso.
                <br>
                Con mas de 10 años de experiencia en el mundo fitness, he acompañado a cientos de personas en sus procesos de pérdida
                de grasa, aumento de masa muscular, recomposición corporal y mejora del rendimiento físico.
                <br>
                Mi filosofía es sencilla: <strong>los resultados sostenibles se consiguen con hábitos saludables, compromiso y un entrenamiento 
                basado en la ciencia,</strong> no con soluciones rápidas.
        
            </p>
        </div>
    
    
        <div class="hero-imagen">
            <img src="img/entrenador2.png" alt="Entrenador Personal">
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

    <section class="servicios-grid2">
        <?php foreach ($servicios2 as $servicio): ?>
            <div class="tarjeta-servicio2">
                <h3><?php echo $servicio['titulo']; ?></h3>
                <p><?php echo $servicio['descripcion']; ?></p>
            </div>
        <?php endforeach; ?>
    </section>

    <section class="contenedor-final">
        <div class="banner-cta">
            
            <!-- Parte Izquierda: Icono y Título -->
            <div class="cta-izquierda">
                <!--<img src="<?php echo $iconoDumbbell; ?>" alt="Icono Mancuerna" class="icono-dumbbell">-->
                <h2><?php echo $tituloCTA; ?></h2>
            </div>
            
            <!-- Parte Central: Descripción (con la línea divisoria a la izquierda) -->
            <div class="cta-central">
                <p><?php echo $descripcionCTA; ?></p>
            </div>
            
            <!-- Parte Derecha: Botón Neón -->
            <div class="cta-derecha">
                <a href="#contacto" class="btn-neon-final">
                    <?php echo $textoBotonCTA; ?> <span>&gt;</span>
                </a>
            </div>
            
        </div>
    </section>

</body>
</html>