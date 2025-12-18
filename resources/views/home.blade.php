<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      href="https://cdn.jsdelivr.net/npm/remixicon@3.4.0/fonts/remixicon.css"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <title>Team Espartano Premium | Transforma Tu Cuerpo</title>
    <style>
      @import url("https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap");

      :root {
        --primary-dark: #0a0e17;
        --primary-color: #141a29;
        --primary-light: #1d263d;
        --accent-color: #ff6b00;
        --accent-dark: #e65c00;
        --text-light: #e2e8f0;
        --white: #ffffff;
        --gradient: linear-gradient(135deg, #ff6b00, #ff9d4d);
        --max-width: 1200px;
        --border-radius: 8px;
        --shadow: 0 8px 24px rgba(0, 0, 0, 0.25);
        --transition: all 0.3s ease;
      }

      * {
        padding: 0;
        margin: 0;
        box-sizing: border-box;
      }

      html {
        scroll-behavior: smooth;
        scroll-padding-top: 80px;
      }

      body {
        font-family: "Inter", sans-serif;
        background-color: var(--primary-dark);
        color: var(--text-light);
        line-height: 1.6;
        overflow-x: hidden;
      }

      .section__container {
        max-width: var(--max-width);
        margin: auto;
        padding: 4rem 1rem;
      }

      .section__header {
        margin-bottom: 1.5rem;
        font-size: 2.2rem;
        font-weight: 700;
        text-align: center;
        color: var(--white);
        position: relative;
        display: inline-block;
        width: 100%;
      }

      .section__header:after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 3px;
        background: var(--gradient);
        border-radius: 2px;
      }

      .section__subheader {
        max-width: 600px;
        margin: 0.8rem auto 2.5rem;
        text-align: center;
        color: var(--text-light);
        font-size: 1rem;
        line-height: 1.7;
      }

      .btn {
        padding: 0.9rem 2rem;
        outline: none;
        border: none;
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--white);
        background: var(--gradient);
        border-radius: var(--border-radius);
        cursor: pointer;
        transition: var(--transition);
        box-shadow: var(--shadow);
        display: inline-block;
        text-transform: uppercase;
        letter-spacing: 0.5px;
      }

      .btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 25px rgba(255, 107, 0, 0.3);
      }

      .btn-outline {
        background: transparent;
        border: 2px solid var(--accent-color);
        color: var(--accent-color);
      }

      .btn-outline:hover {
        background: var(--accent-color);
        color: var(--white);
      }

      img {
        width: 100%;
        display: flex;
        border-radius: var(--border-radius);
      }

      a {
        text-decoration: none;
        transition: var(--transition);
      }

      .bg__blur {
        position: absolute;
        box-shadow: 0 0 800px 60px var(--accent-color);
        z-index: -1;
        opacity: 0.1;
        filter: blur(60px);
      }

      /* Navigation */
      nav {
        max-width: var(--max-width);
        margin: auto;
        padding: 1.2rem 1rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 2rem;
        position: sticky;
        top: 0;
        z-index: 1000;
        background: rgba(10, 14, 23, 0.95);
        backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      }

      .nav__logo {
         display: flex;               /* Alinea elementos en fila */
          align-items: center;         /* Centra verticalmente */
          gap: 10px;                   /* Espacio entre la imagen y el texto */
          font-weight: bold;           /* Opcional: estilo del texto */
          font-size: 18px;   
        font-weight: 800;
        color: var(--white);
        background: var(--gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
      }
      .nav__logo img {
        width: 50px;
        height: 40px;
      }

      .nav__links {
        list-style: none;
        display: flex;
        align-items: center;
        gap: 2.5rem;
      }

      .link a {
        position: relative;
        padding-bottom: 0.5rem;
        color: var(--text-light);
        font-weight: 500;
        font-size: 0.95rem;
      }

      .link a::after {
        content: "";
        position: absolute;
        height: 2px;
        width: 0;
        left: 0;
        bottom: 0;
        background: var(--gradient);
        transition: var(--transition);
      }

      .link a:hover::after {
        width: 100%;
      }

      /* Header/Hero Section */
      .header__container {
        position: relative;
        padding-top: 1rem;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        align-items: center;
        gap: 3rem;
        min-height: 85vh;
      }

      .header__container::before {
        content: "ESPARTANO";
        position: absolute;
        bottom: 2rem;
        right: 0;
        font-size: 12rem;
        font-weight: 900;
        line-height: 1;
        color: var(--white);
        opacity: 0.03;
        z-index: -1;
      }

      .header__blur {
        bottom: 4rem;
        right: 0;
      }

      .header__content h4 {
        margin-bottom: 1rem;
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--accent-color);
        text-transform: uppercase;
        letter-spacing: 1.5px;
      }

      .header__content h1 {
        margin-bottom: 1.2rem;
        font-size: 3.2rem;
        font-weight: 800;
        line-height: 1.1;
        color: var(--white);
      }

      .header__content h1 span {
        background: var(--gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
      }

      .header__content p {
        margin-bottom: 2rem;
        color: var(--text-light);
        font-size: 1rem;
        line-height: 1.7;
      }

      .header__image {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
      }

      .header__image::before {
        content: "";
        position: absolute;
        width: 300px;
        height: 200px;
        background: var(--gradient);
        border-radius: 50%;
        opacity: 0.15;
        filter: blur(80px);
        z-index: -1;
      }

      .header__image img {
        max-width: 300px;
        margin: auto;
        transform: rotate(3deg);
        /* box-shadow: var(--shadow); */
        transition: var(--transition);
      }

      .header__image img:hover {
        transform: rotate(0deg);
      }
      /* Sección Nosotros mejorada */
        .about__container {
            position: relative;
            padding: 4rem 0;
        }

        .about__grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin-top: 3rem;
        }

        .about__card {
            padding: 2rem;
            background: var(--primary-color);
            border-radius: var(--border-radius);
            text-align: center;
            transition: var(--transition);
            border: 1px solid rgba(255, 255, 255, 0.05);
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .about__card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow);
            border-color: var(--accent-color);
        }

        .about__icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 70px;
            height: 70px;
            margin-bottom: 1.5rem;
            font-size: 2rem;
            color: var(--white);
            background: var(--gradient);
            border-radius: 50%;
        }

        .about__card h3 {
            margin-bottom: 1rem;
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--white);
        }

        .about__card p {
            color: var(--text-light);
            font-size: 0.95rem;
            line-height: 1.6;
        }
      /* Explore Section */
      .explore__container {
        position: relative;
        overflow: hidden;
      }

      .explore__header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 2rem;
        margin-bottom: 3rem;
      }

      .explore__nav {
        display: flex;
        align-items: center;
        gap: 0.8rem;
      }

      .explore__nav span {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 45px;
        height: 45px;
        font-size: 1.3rem;
        color: var(--white);
        background: var(--primary-color);
        border-radius: 50%;
        cursor: pointer;
        transition: var(--transition);
        border: 1px solid rgba(255, 255, 255, 0.1);
      }

      .explore__nav span:hover {
        background: var(--accent-color);
        transform: translateY(-3px);
      }

      .explore__grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
      }

      .explore__card {
        padding: 1.8rem;
        background: var(--primary-color);
        border-radius: var(--border-radius);
        transition: var(--transition);
        border: 1px solid rgba(255, 255, 255, 0.05);
        display: flex;
        flex-direction: column;
        height: 100%;
      }

      .explore__card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow);
        border-color: var(--accent-color);
      }

      .explore__card span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 55px;
        height: 55px;
        margin-bottom: 1.2rem;
        font-size: 1.8rem;
        color: var(--white);
        background: var(--gradient);
        border-radius: 50%;
      }

      .explore__card h4 {
        margin-bottom: 0.8rem;
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--white);
      }

      .explore__card p {
        margin-bottom: 1.2rem;
        color: var(--text-light);
        font-size: 0.9rem;
        line-height: 1.6;
        flex-grow: 1;
      }

      .explore__card a {
        display: flex;
        align-items: center;
        color: var(--accent-color);
        font-weight: 600;
        margin-top: auto;
        font-size: 0.9rem;
      }

      .explore__card a i {
        transition: var(--transition);
        margin-left: 0.3rem;
      }

      .explore__card a:hover i {
        transform: translateX(5px);
      }

      /* Class Section */
      .class__container {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 3rem;
        align-items: center;
      }

      .class__image {
        position: relative;
        height: 500px;
      }

      .class__image .class__img-1 {
        position: absolute;
        right: 0;
        top: 0;
        max-width: 420px;
        box-shadow: var(--shadow);
        z-index: 2;
      }

      .class__image .class__img-2 {
        position: absolute;
        left: 0;
        bottom: 0;
        max-width: 300px;
        box-shadow: var(--shadow);
        z-index: 1;
        border: 6px solid var(--primary-dark);
      }

      .class__content {
        padding: 1.5rem 0;
      }

      .class__content .section__header {
        text-align: left;
        max-width: 100%;
      }

      .class__content .section__header:after {
        left: 0;
        transform: none;
      }

      .class__content p {
        margin-bottom: 2.5rem;
        color: var(--text-light);
        font-size: 1rem;
        line-height: 1.7;
      }

      /* Join Section */
      .join__container {
        position: relative;
      }

      .join__image {
        margin-top: 3rem;
        position: relative;
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: var(--shadow);
      }

      .join__image img {
        border-radius: var(--border-radius);
        transition: var(--transition);
      }

      .join__image:hover img {
        transform: scale(1.03);
      }

      .join__grid {
        position: absolute;
        bottom: -4rem;
        width: calc(100% - 3rem);
        padding: 2.5rem;
        margin: 0 1.5rem;
        display: flex;
        flex-wrap: wrap;
        gap: 1.5rem;
        background: rgba(20, 26, 41, 0.97);
        backdrop-filter: blur(12px);
        border-radius: var(--border-radius);
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: var(--shadow);
      }

      .join__card {
        flex: 1 1 220px;
        display: flex;
        align-items: flex-start;
        gap: 1.2rem;
      }

      .join__card span {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 55px;
        height: 55px;
        font-size: 1.6rem;
        color: var(--white);
        background: var(--gradient);
        border-radius: 50%;
        flex-shrink: 0;
      }

      .join__card h4 {
        margin-bottom: 0.5rem;
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--white);
      }

      .join__card p {
        color: var(--text-light);
        font-size: 0.9rem;
        line-height: 1.5;
      }

      /* Footer */
      .footer__container {
        position: relative;
        display: grid;
        grid-template-columns: 1.2fr repeat(3, 0.8fr);
        gap: 2.5rem;
        padding-top: 5rem;
        padding-bottom: 3rem;
      }

      .footer__blur {
        bottom: 0;
        right: 0;
      }

      .footer__logo {
        font-size: 1.8rem;
        font-weight: 800;
        color: var(--white);
        background: var(--gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 1.5rem;
      }

      .footer__col p {
        margin-bottom: 1.5rem;
        color: var(--text-light);
        font-size: 0.9rem;
        line-height: 1.6;
      }

      .footer__socials {
        display: flex;
        align-items: center;
        gap: 0.8rem;
      }

      .footer__socials a {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        font-size: 1.1rem;
        color: var(--accent-color);
        border: 1px solid var(--accent-color);
        border-radius: 50%;
        transition: var(--transition);
      }

      .footer__socials a:hover {
        color: var(--white);
        background: var(--accent-color);
        transform: translateY(-3px);
      }

      .footer__col h4 {
        margin-bottom: 1.5rem;
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--white);
        position: relative;
        padding-bottom: 0.5rem;
      }

      .footer__col h4:after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 35px;
        height: 2px;
        background: var(--gradient);
      }

      .footer__col > a {
        display: block;
        margin-bottom: 0.8rem;
        color: var(--text-light);
        transition: var(--transition);
        font-size: 0.9rem;
      }

      .footer__col > a:hover {
        color: var(--accent-color);
        transform: translateX(5px);
      }

      .footer__bar {
        max-width: var(--max-width);
        margin: auto;
        padding: 1.2rem 1rem;
        font-size: 0.85rem;
        color: var(--text-light);
        text-align: center;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
      }

      /* Animations */
      [data-aos] {
        opacity: 0;
        transition: opacity 1.2s ease, transform 1.2s ease;
      }

      [data-aos].aos-animate {
        opacity: 1;
      }

      /* Media Queries */
      @media (max-width: 1024px) {
        
        .explore__grid {
          grid-template-columns: repeat(2, 1fr);
        }
        
        .footer__container {
          grid-template-columns: 1fr 1fr;
        }
      }

      @media (max-width: 900px) {
        .nav__links {
          display: none;
        }

        .header__container {
          grid-template-columns: 1fr;
          text-align: center;
          gap: 2.5rem;
          min-height: auto;
          padding-top: 5rem;
          padding-bottom: 3rem;
        }

        .header__content h1 {
          font-size: 2.8rem;
        }

        .header__image img {
          max-width: 350px;
        }

        .explore__header {
          flex-direction: column;
          text-align: center;
        }

        .class__container {
          grid-template-columns: 1fr;
        }

        .class__image {
          min-height: 450px;
          order: -1;
        }
        
        .join__grid {
          position: relative;
          bottom: 0;
          width: 100%;
          margin: 2rem 0 0;
        }
      }

      @media (max-width: 768px) {
        .section__header {
          font-size: 1.9rem;
        }
        
        .section__container {
          padding: 3rem 1rem;
        }
        
        .footer__container {
          grid-template-columns: 1fr;
          gap: 2rem;
          text-align: center;
        }
        
        .footer__col h4:after {
          left: 50%;
          transform: translateX(-50%);
        }
      }

      @media (max-width: 600px) {
        .header__content h1 {
          font-size: 2.4rem;
        }
        
        .explore__grid {
          grid-template-columns: 1fr;
        }
        
        .join__card {
          flex: 1 1 100%;
        }
        
        .header__container::before {
          font-size: 8rem;
          bottom: 4rem;
        }
      }
    </style>
  </head>
  <body>
    <nav>
      <div class="nav__logo">
        <img src="img/logo2.png" alt="foto" style="width: 50px; height: 40px;">TEAM ESPARTANO
      </div>
      <ul class="nav__links">
        <li class="link"><a href="#inicio">INICIO</a></li>
        <li class="link"><a href="#servicios">SERVICIOS</a></li>
        <li class="link"><a href="#entrenamiento">ENTRENAMIENTO</a></li>
        <li class="link"><a href="#nosotros">NOSOTROS</a></li>
        <li class="link"><a href="#comunidad">COMUNIDAD</a></li>
      </ul>
      <a href="{{ route('sesion.login') }}" class="btn">Iniciar Sesión</a>
    </nav>

    <header id="inicio" class="section__container header__container">
      <div class="header__content">
        <span class="bg__blur"></span>
        <span class="bg__blur header__blur"></span>
        <h4 data-aos="fade-up">EL MEJOR CENTRO DE FITNESS DE CAMIRI</h4>
        <h1 data-aos="fade-up" data-aos-delay="200"><span>MOLDEA</span> TU CUERPO IDEAL</h1>
        <p data-aos="fade-up" data-aos-delay="400">
          Libera tu potencial y embárcate en un viaje hacia una versión más fuerte,
          en forma y segura de ti mismo. Regístrate en 'Team Espartano' ahora
          y ¡presencia la increíble transformación de la que es capaz tu cuerpo!
        </p>
        <div data-aos="fade-up" data-aos-delay="600">
          <button class="btn">Comenzar Ahora</button>
        </div>
      </div>
      <div class="header__image" data-aos="fade-left" data-aos-delay="800">
        <img src="img/header.png" alt="header" />
      </div>
    </header>

    <section id="servicios" class="section__container explore__container">
      <div class="explore__header">
        <h2 class="section__header" data-aos="fade-up">EXPLORA NUESTROS SERVICIOS</h2>
        <div class="explore__nav" data-aos="fade-up" data-aos-delay="200">
          <span><i class="ri-arrow-left-line"></i></span>
          <span><i class="ri-arrow-right-line"></i></span>
        </div>
      </div>
      <div class="explore__grid">
        <div class="explore__card" data-aos="fade-up" data-aos-delay="400">
          <span><i class="ri-boxing-fill"></i></span>
          <h4>CrossFit</h4>
          <p>
            Entrenamiento funcional de alta intensidad que combina ejercicios cardiovasculares,
            de fuerza y agilidad para un acondicionamiento físico completo.
          </p>
        </div>
        <div class="explore__card" data-aos="fade-up" data-aos-delay="600">
          <span><i class="ri-football-line"></i></span>
          <h4>Clases de Futsal</h4>
          <p>
            Mejora tu técnica, coordinación y condición física con nuestras clases
            de fútbol sala dirigidas por entrenadores especializados.
          </p>
        </div>
        <div class="explore__card" data-aos="fade-up" data-aos-delay="800">
          <span><i class="ri-bike-line"></i></span>
          <h4>Spinning</h4>
          <p>
            Sesiones intensivas de ciclismo indoor que te ayudarán a quemar calorías,
            mejorar tu resistencia cardiovascular y tonificar tus piernas.
          </p>
        </div>
        <div class="explore__card" data-aos="fade-up" data-aos-delay="1000">
          <span><i class="ri-weight-line"></i></span>
          <h4>Musculación</h4>
          <p>
            Programa especializado para ganar masa muscular con equipos de última generación
            y seguimiento personalizado según tus objetivos.
          </p>
        </div>
      </div>
    </section>

    <section id="entrenamiento" class="section__container class__container">
      <div class="class__image" data-aos="fade-right" data-aos-delay="400">
        <span class="bg__blur"></span>
        <img src="img/class-1.jpg" alt="clase" class="class__img-1" />
        <img src="img/class-2.jpg" alt="clase" class="class__img-2" />
      </div>
      <div class="class__content" data-aos="fade-left" data-aos-delay="600">
        <h2 class="section__header">ENTRENAMIENTO PERSONALIZADO EN PESAS</h2>
        <p>
          Nuestro gimnasio cuenta con equipos de última generación y entrenadores certificados
          que te guiarán en el uso correcto de las máquinas y pesas. Ofrecemos planes de 
          entrenamiento personalizados según tus objetivos, ya sea ganar fuerza, aumentar masa 
          muscular o definir tu físico. Aprenderás técnicas adecuadas de levantamiento, 
          programas de progresión y principios de nutrición para maximizar tus resultados.
        </p>
      </div>
    </section>

    <section id="nosotros" class="section__container about__container">
        <h2 class="section__header" data-aos="fade-up">SOBRE NOSOTROS</h2>
        <p class="section__subheader" data-aos="fade-up" data-aos-delay="200">
            Team Espartano es más que un gimnasio, es una comunidad dedicada a transformar vidas 
            a través del fitness y el bienestar integral.
        </p>
        
        <div class="about__grid">
            <div class="about__card" data-aos="fade-up" data-aos-delay="400">
                <div class="about__icon">
                    <i class="ri-history-line"></i>
                </div>
                <h3>Nuestra Historia</h3>
                <p>Fundado en 2015, comenzamos como un pequeño local y hoy somos referentes en fitness en Camiri, creciendo gracias a la confianza de nuestra comunidad.</p>
            </div>
            
            <div class="about__card" data-aos="fade-up" data-aos-delay="600">
                <div class="about__icon">
                    <i class="ri-star-smile-line"></i>
                </div>
                <h3>Nuestra Filosofía</h3>
                <p>Creemos en el enfoque integral: mente sana en cuerpo sano. No solo transformamos cuerpos, forjamos carácter y mentalidad ganadora.</p>
            </div>
            
            <div class="about__card" data-aos="fade-up" data-aos-delay="800">
                <div class="about__icon">
                    <i class="ri-medal-line"></i>
                </div>
                <h3>Nuestra Promesa</h3>
                <p>Resultados tangibles mediante programas personalizados, equipamiento de primera y el acompañamiento constante de profesionales certificados.</p>
            </div>
        </div>
    </section>

    <footer class="section__container footer__container">
      <span class="bg__blur"></span>
      <span class="bg__blur footer__blur"></span>
      <div class="footer__col" data-aos="fade-up">
        <div class="footer__logo">TEAM ESPARTANO</div>
        <p>
          Da el primer paso hacia una versión más saludable y fuerte de ti mismo con nuestros
          planes de precios insuperables. ¡Sudemos, logremos y conquistemos juntos!
        </p>
        <div class="footer__socials">
          <a href="#"><i class="ri-facebook-fill"></i></a>
          <a href="#"><i class="ri-instagram-line"></i></a>
          <a href="#"><i class="ri-tiktok-fill"></i></a>
        </div>
      </div>
      <div class="footer__col" data-aos="fade-up" data-aos-delay="600">
        <h4>Contacto</h4>
        <a href="#">Contáctanos</a>
        <a href="#">Política de Privacidad</a>
        <a href="#">Términos y Condiciones</a>
      </div>
    </footer>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
      // Inicializar animaciones
      AOS.init({
        duration: 1000,
        once: true,
        offset: 100,
      });

      // Suavizar el desplazamiento al hacer clic en los enlaces
      document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
          e.preventDefault();
          
          const targetId = this.getAttribute('href');
          if (targetId === '#') return;
          
          const targetElement = document.querySelector(targetId);
          if (targetElement) {
            window.scrollTo({
              top: targetElement.offsetTop - 80,
              behavior: 'smooth'
            });
          }
        });
      });
    </script>
  </body>
</html> 