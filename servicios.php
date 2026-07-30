<?php
$nombreEntrenador = "Luis Carlos Ortega";
$tituloPagina = "Servicios";
$rutaCSS = "css/servicios.css";

$subtituloHero = "TRANSFORMA TU CUERPO";
$tituloPrincipal = "DISCIPLINA<br>ENFOQUE<br>RESULTADOS";
$descripcion = "Planes de entrenamiento personalizados, nutrición y acompañamiento para llevarte a <strong>tu mejor versión</strong>.";

$iconoDumbbell = "img/mancuerna.png"; 
$tituloCTA = "¿No sabes qué servicio elegir?";
$descripcionCTA = "Agenda tu asesoría y te ayudaré a legir el mejor para tí";
$textoBotonCTA = "AGENDA TU ASESORÍA";

$servicios = [
    [
        "titulo" => "Entrenamiento personal",
        "descripcion" => "Recibe un plan de entrenamiento totalmente personalizado según tus objetivos, ya sea perder grasa,
        aumentar masa muscular, mejorar tu condición física o fortalecer tu cuerpo.
        Incluye:
        Evaluación inicial.
        Rutina personalizada.
        Seguimineto d progreso.
        Ajustes periodicos."
    ],
    [
        "titulo" => "Hipertrofia muscular",
        "descripcion" => "programas enfocados en el desarrollo de masa muscular mediante una planificación basada en 
        pricipios de entrenamiento y progresión de cargas.
        idela para quienes desean:
        Gamnar musculo.
        Mejorar fuerza.
        Aumentar volumen muscular."
    ],
    [
        "titulo" => "Pérdida de gras y definición",
        "descripcion" => "Combina entrenamiento, nutrición y seguimiento para reducir el porcentaje de grasa corporal
        mientras conservas la masa muscular.
        Beneficios:
        Mayor definición muscular.
        Mejor condición física.
        Habitos saludables y sostenibles."
    ],
    [
        "titulo" => "Asesoria nutricional",
        "descripcion" => "La alimentación es fundamental para alcanzar cualquier objetivo. Te ayudaré a organizar 
        un plan nutricional práctico, equilibrado y adaptado a tus necesidades.
        Incluye:
        Recomendaciones nutricionales.
        Distribución de macronutrientes.
        Guia de alimentación.
        Ajustes segun tu progreso."
    ],
    [
        "titulo" => "Entrenamiento online",
        "descripcion" => "Entrena desde cualquier lugar con un programa personalizado y seguimiento constante.
        Obtendras:
        Rutinas digitales.
        Videos explicativos.
        Control de avances.
        Comunicación permanente para resolver dudas."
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
                <a href="sobre_mi.php">Sobre Mí</a>
                <a href="contacto.php">Contacto</a>
            </div>
        </nav>
    </header>

    <main class="contenedor-principal">
        <div class="contenedor-texto">
        <h1>Servicios</h1>
        <p>¿Cómo puedo ayudarte?</p>
        </div>
    </main>

    <section class="servicios-grid">
        <?php foreach ($servicios as $servicio): ?>
            <div class="tarjeta-servicio">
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