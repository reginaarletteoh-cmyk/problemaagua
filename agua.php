<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tijuana: Perspectiva Crítica, Cultura y Futuro Hídrico</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;800&family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* --- VARIABLES DE LA PALETA DE OTOÑO --- */
        :root {
            --bg-cream: #F4EFEA;
            --cherry-red: #750A0A;
            --copper: #A22A0F;
            --olive-green: #808000;
            --burgundy: #470B24;
            --mustard: #DA9413;
            --teal-blue: #115F78;
            --caramel: #5D2806;
            --claret: #8E1137;
            --text-dark: #1E1A17;
            --white: #FFFFFF;
            --transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* --- RESET Y CONFIGURACIÓN --- */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-cream);
            color: var(--text-dark);
            overflow-x: hidden;
        }

       /* --- HERO HEADER MINIMALISTA Y MODERNO (Cero vibras de gobierno) --- */
        header {
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            color: var(--text-dark);
            padding: 80px 20px;
            text-align: center;
            position: relative;
            border-bottom: 1px solid rgba(93, 40, 6, 0.1);
            box-shadow: 0 4px 20px rgba(0,0,0,0.02);
        }

        header h1 {
            font-family: 'Cinzel', serif;
            font-size: 4rem;
            letter-spacing: 4px;
            margin-bottom: 15px;
            /* Efecto de texto con degradado */
            background: linear-gradient(135deg, var(--cherry-red) 0%, var(--copper) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 800;
        }

        header p {
            font-size: 1.1rem;
            font-weight: 400;
            color: var(--caramel);
            max-width: 600px;
            margin: 0 auto;
            letter-spacing: 1px;
            text-transform: uppercase;
            opacity: 0.8;
        
        }

        /* --- CONTENEDOR MÁSTER --- */
        .main-container {
            max-width: 1200px;
            margin: 60px auto;
            padding: 0 30px;
        }

        /* --- SECCIÓN 1: GRID ASIMÉTRICO CULTURAL --- */
        .section-title {
            font-family: 'Cinzel', serif;
            font-size: 2.2rem;
            color: var(--burgundy);
            margin-bottom: 40px;
            text-align: center;
            position: relative;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background-color: var(--mustard);
            margin: 15px auto 0 auto;
        }

        .cultural-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 35px;
            margin-bottom: 80px;
        }

        .interactive-card {
            background: var(--white);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.03);
            transition: var(--transition);
            border: 1px solid rgba(93, 40, 6, 0.05);
            display: flex;
            flex-direction: column;
        }

        .interactive-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(71, 11, 36, 0.12);
        }

        .card-img-wrapper {
            position: relative;
            width: 100%;
            height: 220px;
            overflow: hidden;
            background-color: var(--caramel);
        }

        .card-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
            opacity: 0.85;
        }

        .interactive-card:hover .card-img {
            transform: scale(1.1);
            opacity: 1;
        }

        .card-content {
            padding: 30px;
            flex-grow: 1;
        }

        .card-content h3 {
            color: var(--cherry-red);
            font-size: 1.4rem;
            margin-bottom: 15px;
        }

        /* --- SECCIÓN 2: ANALÍTICA AVANZADA (EL RETO DEL AGUA) --- */
        .water-dashboard {
            background: var(--white);
            border-radius: 24px;
            padding: 50px;
            box-shadow: 0 15px 45px rgba(17, 95, 120, 0.08);
            border-top: 10px solid var(--teal-blue);
            margin-bottom: 80px;
        }

        .water-dashboard h2 {
            color: var(--teal-blue);
            font-family: 'Cinzel', serif;
            font-size: 2.2rem;
            margin-bottom: 25px;
        }

        .dashboard-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: center;
        }

        @media (max-width: 900px) {
            .dashboard-layout { grid-template-columns: 1fr; }
        }

        /* --- TABLA ESTILIZADA --- */
        .premium-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 12px;
        }

        .premium-table th {
            background-color: var(--teal-blue);
            color: var(--white);
            padding: 16px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
        }

        .premium-table th:first-child { border-radius: 8px 0 0 8px; }
        .premium-table th:last-child { border-radius: 0 8px 8px 0; }

        .premium-table td {
            background-color: #FDFDFD;
            padding: 18px;
            border-top: 1px solid #EFEFEF;
            border-bottom: 1px solid #EFEFEF;
            transition: var(--transition);
        }

        .premium-table tr:hover td {
            background-color: rgba(17, 95, 120, 0.03);
            border-color: var(--teal-blue);
        }

        .premium-table td:first-child { border-left: 1px solid #EFEFEF; border-radius: 8px 0 0 8px; }
        .premium-table td:last-child { border-right: 1px solid #EFEFEF; border-radius: 0 8px 8px 0; }

        /* --- PROPUESTAS Y LISTA TIPO TIMELINE --- */
        .solutions-container {
            margin-top: 50px;
        }

        .solutions-container h3 {
            color: var(--claret);
            font-size: 1.6rem;
            margin-bottom: 30px;
        }

        .timeline-list {
            list-style: none;
            position: relative;
            padding-left: 30px;
        }

        .timeline-list::before {
            content: '';
            position: absolute;
            left: 8px;
            top: 10px;
            bottom: 10px;
            width: 3px;
            background: linear-gradient(to bottom, var(--teal-blue), var(--olive-green));
        }

        .timeline-item {
            position: relative;
            margin-bottom: 30px;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -30px;
            top: 5px;
            width: 15px;
            height: 15px;
            border-radius: 50%;
            background-color: var(--white);
            border: 4px solid var(--olive-green);
            z-index: 2;
        }

        .timeline-item strong {
            color: var(--caramel);
            font-size: 1.1rem;
            display: block;
            margin-bottom: 5px;
        }

        /* --- CONCLUSIÓN IMPACTANTE --- */
        .epic-conclusion {
            background: linear-gradient(135deg, var(--caramel) 0%, #3a1802 100%);
            color: var(--white);
            padding: 60px;
            border-radius: 24px;
            text-align: center;
            box-shadow: 0 15px 40px rgba(93, 40, 6, 0.2);
            position: relative;
            overflow: hidden;
        }

        .epic-conclusion::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(218,148,19,0.1) 0%, transparent 70%);
            pointer-events: none;
        }

        .epic-conclusion h3 {
            font-family: 'Cinzel', serif;
            font-size: 2rem;
            color: var(--mustard);
            margin-bottom: 20px;
        }

        .epic-conclusion p {
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.8;
            opacity: 0.95;
        }

        /* --- FOOTER --- */
        footer {
            text-align: center;
            padding: 40px;
            color: var(--caramel);
            font-size: 0.95rem;
            font-weight: 600;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>

    <header>
        <h1>Tijuana, Baja California</h1>
        <p></p>
    </header>

    <div class="main-container">
        
        <h2 class="section-title">Evolución Urbana y Mosaico Cultural</h2>
        <section class="cultural-grid">
            
            <div class="interactive-card">
                <div class="card-img-wrapper">
                    <img src="https://picsum.photos/id/1016/600/400" alt="Frontera de Tijuana" class="card-img">
                </div>
                <div class="card-content">
                    <h3>La frontera más visitada del mundo</h3>
                    <p>Un símbolo geopolítico cargado de contrastes históricos. El Muro Fronterizo se reconfigura hoy como un lienzo artístico masivo, canalizando las narrativas de hibridación cultural y activismo social de ambas naciones.</p>
                </div>
            </div>

            <div class="interactive-card">
                <div class="card-img-wrapper">
                    <img src="https://i.pinimg.com/736x/d2/5b/23/d25b23df4419e058027cd03c86e5cd83.jpg" alt="Cerveza Artesanal" class="card-img">
                </div>
                <div class="card-content">
                    <h3>El oasis de la cerveza artesanal</h3>
                    <p>Sede de una revolución gastronómica sin precedentes. Con más de 30 macro y microproductores galardonados globalmente, Tijuana lidera la vanguardia de la industria cervecera artesanal en América Latina.</p>
                </div>
            </div>

            <div class="interactive-card">
                <div class="card-img-wrapper">
                    <img src="https://i.pinimg.com/736x/ef/4d/73/ef4d73dc87ce93a7ac1d7d3ca9737e9b.jpg" alt="Multiculturalidad de Tijuana" class="card-img">
                </div>
                <div class="card-content">
                    <h3>Multiculturalidad y Dinamismo</h3>
                    <p>Una metrópolis cuya infraestructura muta anualmente para dar refugio a corrientes migratorias globales. Espacio donde convergen museos de vanguardia, alta gastronomía y nodos de innovación internacional.</p>
                </div>
            </div>

        </section>

        <section class="water-dashboard">
            <h2>Gestión Sistémica de Recursos Hídricos (1991 - 2009)</h2>
            <p style="margin-bottom: 40px; font-size: 1.1rem; color: #555;">Un estudio crítico a través de Sistemas de Información Geográfica (SIG) expone que los modelos tradicionales lineales han invisibilizado las dimensiones sociales y espaciales del agua en la ciudad.</p>

            <div class="dashboard-layout">
                <div>
                    <table class="premium-table">
                        <thead>
                            <tr>
                                <th>Dimensión Analítica</th>
                                <th>Hallazgo del Diagnóstico</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Distribución Territorial</strong></td>
                                <td>Grave inequidad en el consumo y acceso según la zona urbana.</td>
                            </tr>
                            <tr>
                                <td><strong>Infraestructura Sanitaria</strong></td>
                                <td>Aprovechamiento casi nulo del alcantarillado tratado.</td>
                            </tr>
                            <tr>
                                <td><strong>Línea de Tiempo</strong></td>
                                <td>Urgencia de planes maestros de abasto para superar la brecha post-2020.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="interactive-card" style="margin: 0;">
                    <div class="card-img-wrapper" style="height: 280px;">
                        <img src="https://i.pinimg.com/736x/8f/63/f1/8f63f1e8b74488dff4037d3c8d52997b.jpg" alt="Infraestructura Hídrica" class="card-img">
                    </div>
                    <div class="card-content" style="background-color: var(--bg-cream);">
                        <p style="font-size: 0.95rem; font-style: italic; color: var(--teal-blue); font-weight: 600;">
                           Rehabilitación y modernización de infraestructura hidroagrícola en Tijuana, Baja California.
                        </p>
                    </div>
                </div>
            </div>

            <div class="solutions-container">
                <h3>Vectores de Solución y Sostenibilidad</h3>
                <ul class="timeline-list">
                    <li class="timeline-item">
                        <strong>1. Modernización Tecnológica de la Red</strong>
                        Sustitución drástica de tuberías obsoletas e integración de sensores inteligentes de flujo para la detección inmediata de fugas críticas.
                    </li>
                    <li class="timeline-item">
                        <strong>2. Diversificación y Autonomía Hídrica</strong>
                        Exploración activa de desalinización de agua marina y arquitectura de captación pluvial para mitigar de forma drástica la dependencia del Río Colorado.
                    </li>
                    <li class="timeline-item">
                        <strong>3. Activación de la Línea Morada</strong>
                        Reincorporar estratégicamente el agua tratada de la PTAR a la red de distribución para transicionar de actividades únicamente industriales al uso generalizado.
                    </li>
                </ul>
            </div>
        </section>

        <section class="epic-conclusion">
            <h3>Hacia un Modelo Urbano Sostenible</h3>
            <p>La encrucijada hídrica de Tijuana no es únicamente un reto de ingeniería, sino un imperativo social. La transformación de la ciudad requiere una alianza vinculante entre la academia, el estado y una ciudadanía dotada de pensamiento crítico para blindar el porvenir de la región.</p>
        </section>

    </div>

    <footer>
        <p>TIJUANA 2026</p>
    </footer>

</body>
</html>