<?php
$nombre = "Fayber Hernando Sánchez Malambo";
$rol = "DESARROLLADOR DE SOFTWARE";
$descripcion = "Transformo ideas en soluciones digitales eficientes. Técnico en desarrollo de software especializado en pensamiento computacional, resolución de problemas y creación de código estructurado.";

$habilidades = [
    ["titulo" => "Lógica y Programación", "icono" => "fas fa-robot", "desc" => "Dominio del pensamiento computacional y fundamentos sólidos en algoritmos (con certificación en Python Básico), aplicados al desarrollo de software estructurado."],
    ["titulo" => "Disciplina y Organización", "icono" => "fas fa-brain", "desc" => "Capacidad innata para gestionar proyectos de manera meticulosa, cumplir con tiempos de entrega y mantener un código limpio y ordenado."],
    ["titulo" => "Tecnología y Adaptabilidad", "icono" => "fas fa-code", "desc" => "Curiosidad constante por las herramientas modernas, respaldada por una formación dual que potencia mi adaptabilidad a diferentes entornos de desarrollo."]
];

$proyectos = [
    [
        "titulo" => "S.I.C.A.E", 
        "imagen" => "img/sicae.jpg",
        "desc" => "El SICAE se concibe como un sistema web/móvil que centraliza la gestión de citas escolares, permitiendo un flujo de información claro, ordenado y accesible en tiempo real. Su diseño se enfoca en la simplicidad, la organización digital y la comunicación efectiva, garantizando que cada usuario pueda cumplir sus funciones de manera eficiente. Además, la estructura modular del sistema y su base de datos robusta aseguran un tratamiento adecuado de la información, evitando duplicidades y facilitando la trazabilidad de cada estudiante.", 
        "tags" => ["PHP", "CSS", "MySQL"]
    ],
    [
        "titulo" => "Cinemagic", 
        "imagen" => "img/cinemagic.jpg",
        "desc" => "Las plataformas digitales han transformado la manera en que las personas interactúan con el entretenimiento, especialmente en el ámbito del cine. A partir de esta necesidad, se desarrolló el proyecto Cinemagic, una página web orientada a la visualización y exploración de películas.", 
        "tags" => ["Python", "AI", "API"]
    ]
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $nombre; ?> | Portafolio</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <header class="navbar">
        <div class="logo">F.H.S.M</div>
        <nav class="nav-links">
            <a href="#inicio" class="active">Inicio</a>
            <a href="#perfil">Perfil</a>
            <a href="#habilidades">Habilidades</a>
            <a href="#educacion">Educación</a>
            <a href="#proyectos">Proyectos</a>
            <a href="#contacto">Contacto</a>
        </nav>
        <a href="#contacto" class="btn-cta">Contáctame</a>
    </header>

    <section id="inicio" class="hero">
        <div class="hero-wrapper">
            <div class="hero-left">
                <p class="subtitle"><?php echo $rol; ?></p>
                <h1 class="main-title">Fayber Hernando<br><span class="glow-text">Sánchez Malambo</span></h1>
                <p class="description"><?php echo $descripcion; ?></p>
                
                <div class="actions">
                    <a href="#contacto" class="btn-filled">Contáctame</a>
                    <a href="#proyectos" class="btn-outline">Ver Proyectos</a>
                </div>

                <div class="social-icons">
                    <a href="https://github.com/Faybervisual-lang" target="_blank"><i class="fab fa-github"></i></a>
                    <a href="mailto:softwarefaibersanchez@gmail.com"><i class="fas fa-envelope"></i></a>
                    <a href="https://youtube.com/@f4ib3r_yt27" target="_blank"><i class="fab fa-youtube"></i></a>
                    <a href="https://tiktok.com/@Faiber.2009" target="_blank"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>
            <div class="hero-right">
                <div class="image-box">
                    <img src="img/perfil.jpg" alt="Fayber Hernando Sánchez Malambo">
                </div>
            </div>
        </div>
        <div class="scroll-indicator">
            <p>Descubre más</p>
            <i class="fas fa-arrow-down"></i>
        </div>
    </section>

    <section id="perfil" class="container">
        <h2 class="title-section">Perfil Profesional</h2>
        <div class="content-box">
            <p>Soy un desarrollador de software con una sólida formación técnica y un enfoque apasionado por la lógica de programación. Me destaco por mi disciplina, creatividad y capacidad para resolver problemas complejos mediante soluciones tecnológicas. Mi objetivo es integrarme a un entorno profesional dinámico donde pueda aportar mis conocimientos, seguir expandiendo mis habilidades técnicas y contribuir al desarrollo de software innovador con impacto real.</p>
        </div>
    </section>

    <section id="habilidades" class="container">
        <h2 class="title-section">Habilidades</h2>
        <div class="grid-cards3">
            <?php foreach($habilidades as $hab): ?>
                <div class="skill-card">
                    <div class="icon-wrap"><i class="<?php echo $hab['icono']; ?>"></i></div>
                    <h3><?php echo $hab['titulo']; ?></h3>
                    <p><?php echo $hab['desc']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="educacion" class="container">
        <h2 class="title-section">Educación y Trayectoria</h2>
        <div class="timeline">
            <div class="timeline-card">
                <span class="date">Enero 2025 - Presente</span>
                <h3>Técnica en Desarrollo de Software</h3>
                <p class="institution">Francisco de Paula Santander (Ibagué, Tolima)</p>
            </div>
            <div class="timeline-card">
                <span class="date">Abril 2025 - Presente</span>
                <h3>Técnica en Desarrollo de Software</h3>
                <p class="institution">S.E.N.A. (Ibagué, Tolima)</p>
            </div>
            <div class="timeline-card">
                <span class="date">Abril 2025 - Mayo 2025</span>
                <h3>Certificación en Python Básico</h3>
                <p class="institution">Certificado de Competencia Técnica</p>
            </div>
            <div class="timeline-card">
                <span class="date">Febrero 2026 - Marzo 2026</span>
                <h3>Curso Especializado en Seguridad y Protección Ambiental</h3>
                <p class="institution">Aplicación de prácticas de protección ambiental, seguridad y salud en el trabajo según normativas legales.</p>
            </div>
        </div>
    </section>

    <section id="proyectos" class="container">
        <h2 class="title-section">Proyectos Destacados</h2>
        <div class="grid-cards2">
            <?php foreach($proyectos as $proyecto): ?>
                <div class="project-card">
                    <div class="project-img-box">
                        <img src="<?php echo $proyecto['imagen']; ?>" alt="Captura de <?php echo $proyecto['titulo']; ?>">
                    </div>
                    
                    <div class="project-content">
                        <div class="project-header">
                            <h3><?php echo $proyecto['titulo']; ?></h3>
                            <i class="fas fa-external-link-alt project-icon"></i>
                        </div>
                        <p><?php echo $proyecto['desc']; ?></p>
                        <div class="tags">
                            <?php foreach($proyecto['tags'] as $tag): ?>
                                <span class="tag"><?php echo $tag; ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="contacto" class="container">
        <h2 class="title-section">Contacto</h2>
        <div class="contact-grid">
            <form class="form-contact" action="" method="POST">
                <div class="form-group">
                    <input type="text" placeholder="Tu Nombre" required>
                </div>
                <div class="form-group">
                    <input type="email" placeholder="Tu Correo Electrónico" required>
                </div>
                <div class="form-group">
                    <textarea placeholder="Cuéntame sobre tu proyecto..." rows="5" required></textarea>
                </div>
                <button type="submit" class="btn-filled">Enviar Mensaje</button>
            </form>

            <div class="contact-info-panel">
                <h3>Información de Redes</h3>
                <p class="info-subtitle">Hablemos sobre tu próximo software o idea digital.</p>
                <div class="info-links-list">
                    <div class="info-item">
                        <i class="fas fa-envelope-open-text cyan-icon"></i>
                        <div>
                            <span>Correo Electrónico</span>
                            <a href="mailto:softwarefaibersanchez@gmail.com">softwarefaibersanchez@gmail.com</a>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fab fa-github cyan-icon"></i>
                        <div>
                            <span>GitHub</span>
                            <a href="https://github.com/Faybervisual-lang" target="_blank">@Faybervisual-lang</a>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-phone cyan-icon"></i>
                        <div>
                            <span>Teléfono</span>
                            <a href="tel:+573045942927">3045942927</a>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fab fa-tiktok tiktok-icon"></i>
                        <div>
                            <span>TikTok</span>
                            <a href="https://tiktok.com/@Faiber.2009" target="_blank">@Faiber.2009</a>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fab fa-youtube red-icon"></i>
                        <div>
                            <span>YouTube</span>
                            <a href="https://youtube.com/@f4ib3r_yt27" target="_blank">@f4ib3r_yt27</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="main-footer">
        <p>&copy; <?php echo date('Y'); ?> | Desarrollado por <?php echo $nombre; ?></p>
    </footer>

</body>
</html>