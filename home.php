<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/Home.css">
    <title>Barbería & Peluquería | Estilo y Elegancia</title>
</head>
<body>

    <!-- CABECERA -->
    <header>
        <div class="contenedor nav-bar">
            <div class="logo">VIENA<span>'S</span></div>
            <nav class="menu">
                <a href="#inicio">Inicio</a>
                <a href="#servicios">Servicios</a>
                <a href="#galeria">Galería</a>
                <a href="#testimonios">Opiniones</a>
                <a href="#ubicacion">Contacto</a>
            </nav>
            <div style="display:flex;gap:8px;align-items:center;">
                <a href="index.php?controller=auth&action=showLogin" class="btn" style="padding: 8px 20px; font-size: 0.8rem;">Iniciar Sesión</a>
                <a href="index.php?controller=auth&action=showRegister" class="btn" style="padding: 8px 16px; font-size: 0.8rem; background: transparent; border: 1px solid rgba(255,255,255,0.12);">Registrarse</a>
            </div>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section id="inicio" class="hero">
        <div class="contenedor hero-content">
            <h1>Cortes & <span>Barba Perfecta</span></h1>
            <p>No es solo un corte, es tu carta de presentación. Agenda tu cita y vive la experiencia premium con toalla caliente y navaja libre.</p>
            <a href="index.php?controller=auth&action=showLogin" class="btn">Agendar Cita Ahora</a>
        </div>
    </section>

    <!-- SERVICIOS -->
    <section id="servicios" class="seccion">
        <div class="contenedor">
            <h2 class="titulo-seccion">Nuestros Servicios</h2>
            <table class="tabla-servicios">
                <tr>
                    <td class="servicio-info">
                        <h3>Corte de Cabello Tradicional</h3>
                        <p>Asesoría de imagen, lavado con productos premium y peinado final.</p>
                    </td>
                    <td class="servicio-precio">S/20.00</td>
                </tr>
                <tr>
                    <td class="servicio-info">
                        <h3>Perfilado de Barba</h3>
                        <p>Diseño de líneas con navaja, toalla caliente y aceites hidratantes esenciales.</p>
                    </td>
                    <td class="servicio-precio">S/15.00</td>
                </tr>
                <tr>
                    <td class="servicio-info">
                        <h3>Combo Ejecutivo</h3>
                        <p>Corte clásico o moderno + Tratamiento completo de barba + Exfoliación express.</p>
                    </td>
                    <td class="servicio-precio">S/32.00</td>
                </tr>
                <tr>
                    <td class="servicio-info">
                        <h3>Color & Tendencia urbana</h3>
                        <p>Tinte completo, camuflaje de canas o platinados personalizados.</p>
                    </td>
                    <td class="servicio-precio">S/25.00</td>
                </tr>
            </table>
        </div>
    </section>

    <!-- GALERÍA -->
    <section id="galeria" class="seccion seccion-alt">
        <div class="contenedor">
            <h2 class="titulo-seccion">El Lookbook</h2>
            <div class="galeria-grid">
                <div class="galeria-item">
                    <img src="assets/imgs/images1.jpg" alt="Corte Fade">
                </div>
                <div class="galeria-item">
                    <img src="assets/imgs/images2.jpg" alt="Arreglo de Barba">
                </div>
                <div class="galeria-item">
                    <img src="assets/imgs/images3.jpg" alt="Estilo Clásico">
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONIOS -->
    <section id="testimonios" class="seccion">
        <div class="contenedor">
            <h2 class="titulo-seccion">Clientes Satisfechos</h2>
            <div class="testimonios-grid">
                <div class="testimonio-card">
                    <div class="estrellas">★★★★★</div>
                    <p>"La atención al detalle es increíble. Es la primera vez que un barbero comprende exactamente el tipo de degradado que quería."</p>
                    <div class="cliente-nombre">- Carlos Mendoza</div>
                </div>
                <div class="testimonio-card">
                    <div class="estrellas">★★★★★</div>
                    <p>"Excelente puntualidad con el sistema de citas y la experiencia de la toalla caliente para la barba es simplemente otro nivel."</p>
                    <div class="cliente-nombre">- Andrés Rivera</div>
                </div>
            </div>
        </div>
    </section>

    <!-- UBICACIÓN Y HORARIOS -->
    <section id="ubicacion" class="seccion seccion-alt">
        <div class="contenedor info-grid">
            <div class="info-detalles">
                <h3>Visítanos</h3>
                <p><strong>Dirección:</strong> Av. Principal #123, Centro de la Ciudad</p>
                <p><strong>Teléfono / WhatsApp:</strong> +51 999 666 333</p>
                <br>
                <h3>Horarios de Atención</h3>
                <ul class="horarios-lista">
                    <li>Lunes a Viernes <span>9:00 AM - 8:00 PM</span></li>
                    <li>Sábados <span>9:00 AM - 6:00 PM</span></li>
                    <li>Domingos <span>10:00 AM - 2:00 PM</span></li>
                </ul>
                <br>
                <button class="btn" onclick="window.location.href='https://wa.me/51999666333'">Enviar WhatsApp</button>
            </div>
            <div style="width: 100%; height: 350px; background-color: #222; border-radius: 4px; overflow: hidden;">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3949.27318357022!2d-74.550000!3d-8.383333!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zOMKwMjMnMDAuMCJTIDc0wrAzMycwMC4wIlc!5e0!3m2!1ses!2spe!4v1650000000000!5m2!1ses!2spe" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <p>&copy; 2026 VIENA'S Barbería. Todos los derechos reservados.</p>
        <div class="redes-sociales">
            <a href="#">Instagram</a>
            <a href="#">Facebook</a>
            <a href="#">TikTok</a>
        </div>
    </footer>

</body>
</html>