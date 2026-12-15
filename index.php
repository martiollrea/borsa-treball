<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Si l'usuari ja té sessió iniciada, el redirigim al seu panell dins de frontend/
if (isset($_SESSION['username'])) {
    header("Location: frontend/index.php");
    exit();
}

$registerUrl = "frontend/pages/forms/register.php";
$loginUrl = "frontend/pages/forms/login.php";
?>
<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borsa de Treball - Institut Costafreda</title>
    <link rel="stylesheet" href="frontend/styles/style.css">
</head>

<body>
    <!-- ENCAPÇALAT PÚBLIC -->
    <div class="header-index">
        <a style="text-decoration: none; display: flex; align-items: center; gap: 12px;" href="index.php">
            <img height="50px" width="50px" src="frontend/assets/logoCostafreda.png" alt="Logo" />
            <h1 style="margin: 0;">Borsa Treball</h1>
        </a>
        <div class="botons-inici">
            <a class="button primary" href="<?php echo $registerUrl; ?>">Registrar</a>
            <a class="button secondary" href="<?php echo $loginUrl; ?>">Iniciar Sessió</a>
        </div>
    </div>

    <!-- 1. SECCIÓ HERO (Amb Cercador que redirigeix al registre) -->
    <section class="hero-section">
        <div class="hero-content">
            <h1>Connectem el talent del centre amb el món laboral</h1>
            <p>Troba la teva primera oportunitat professional o el candidat ideal per a la teva empresa.</p>

            <!-- Formulari de Cerca (permet escriure/seleccionar i en cercar envia a registrar-se) -->
            <form class="search-box" action="<?php echo $registerUrl; ?>" method="get">
                <input type="text" name="query" placeholder="Especialitat, perfil o paraula clau (ex: PHP, DAW...)"
                    class="search-input">
                <select name="categoria" class="search-select">
                    <option value="">Tots els cicles</option>
                    <option value="informatica">Informàtica i Comunicacions</option>
                    <option value="administracio">Administració i Gestió</option>
                    <option value="sanitat">Sanitat</option>
                    <option value="manteniment">Manteniment i Electricitat</option>
                </select>
                <button type="submit" class="button primary btn-search">Cercar feina</button>
            </form>

            <!-- Botons d'accés ràpid -->
            <div class="hero-actions">
                <a href="<?php echo $registerUrl; ?>?tipus=alumne" class="button secondary button-sm">🔍 Veure totes les ofertes</a>
                <a href="<?php echo $registerUrl; ?>?tipus=empresa" class="button secondary button-sm">💼 Publicar una oferta</a>
            </div>
        </div>
    </section>

    <!-- 2. COMPTADOR D'ESTADÍSTIQUES -->
    <section class="stats-strip">
        <div class="container stats-grid">
            <div class="stat-item">
                <span class="stat-number">+50</span>
                <span class="stat-label">Ofertes actives</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">+30</span>
                <span class="stat-label">Empreses col·laboradores</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">85%</span>
                <span class="stat-label">D'inserció laboral</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">CFGS / CFGM</span>
                <span class="stat-label">Tots els cicles formatius</span>
            </div>
        </div>
    </section>

    <!-- 3. SECCIÓ D'OFERTES DESTACADES (VISTA PRÈVIA AMB DIFUMINAT INFERIOR) -->
    <main class="container content-section" id="ofertes">
        <div class="section-header">
            <div>
                <h2>Ofertes de Treball Destacades</h2>
                <p class="section-subtitle">Últimes oportunitats publicades per les nostres empreses col·laboradores</p>
            </div>
            <span class="total-ofertes">Registra't per veure-les totes</span>
        </div>

        <!-- Filtres ràpids (seleccionables visualment, amb botó per aplicar/redirigir al registre) -->
        <div class="filter-pills">
            <button type="button" class="pill active" onclick="seleccionarFiltre(this)">Totes</button>
            <button type="button" class="pill" onclick="seleccionarFiltre(this)">Informàtica</button>
            <button type="button" class="pill" onclick="seleccionarFiltre(this)">Administració</button>
            <button type="button" class="pill" onclick="seleccionarFiltre(this)">Pràctiques</button>
            <button type="button" class="pill" onclick="seleccionarFiltre(this)">Jornada Completa</button>
        </div>

        <!-- CONTENIDOR TEASER: 3 Targetes bloquejades + Degradat + Botó Mostrar més -->
        <div class="ofertes-teaser-wrapper">
            <div class="grid-ofertes ofertes-locked">

                <!-- OFERTA 1 -->
                <article class="card-oferta">
                    <div class="card-content-simple">
                        <div class="card-company-header">
                            <h3 class="titol-oferta">Desenvolupador Web Front-End</h3>
                        </div>
                        <div class="requisits-generals">
                            <span class="tag tag-blue">Grau DAW / DAM</span>
                            <span class="tag tag-default">HTML5 & CSS3</span>
                            <span class="tag tag-default">PHP</span>
                        </div>
                        <p class="detall-oferta">
                            Cerquem un desenvolupador web amb coneixements moderns per unir-se al nostre equip tècnic i treballar en projectes reals.
                        </p>
                    </div>
                    <div class="card-footer">
                        <span class="data-oferta">📅 Publicat recentment</span>
                        <span class="button primary button-sm">Veure detall →</span>
                    </div>
                </article>

                <!-- OFERTA 2 -->
                <article class="card-oferta">
                    <div class="card-content-simple">
                        <div class="card-company-header">
                            <h3 class="titol-oferta">Administratiu / va Comptable</h3>
                        </div>
                        <div class="requisits-generals">
                            <span class="tag tag-blue">CFGS Administració</span>
                            <span class="tag tag-default">Domini Excel</span>
                        </div>
                        <p class="detall-oferta">
                            Gestionar la comptabilitat diària, facturació, atenció a clients i proveïdors en empresa consolidada de la comarca.
                        </p>
                    </div>
                    <div class="card-footer">
                        <span class="data-oferta">📅 Publicat recentment</span>
                        <span class="button primary button-sm">Veure detall →</span>
                    </div>
                </article>

                <!-- OFERTA 3 -->
                <article class="card-oferta">
                    <div class="card-content-simple">
                        <div class="card-company-header">
                            <h3 class="titol-oferta">Tècnic/a de Xarxes i Sistemes</h3>
                        </div>
                        <div class="requisits-generals">
                            <span class="tag tag-blue">CFGS ASIR</span>
                            <span class="tag tag-default">Linux</span>
                            <span class="tag tag-default">Cisco</span>
                        </div>
                        <p class="detall-oferta">
                            Manteniment d'infraestructures de xarxa, administració de servidors i suport tècnic de primer i segon nivell.
                        </p>
                    </div>
                    <div class="card-footer">
                        <span class="data-oferta">📅 Publicat recentment</span>
                        <span class="button primary button-sm">Veure detall →</span>
                    </div>
                </article>

            </div>

            <!-- CAPA DEGRADADA I BOTÓ MOSTRAR MÉS -->
            <div class="ofertes-fade-overlay">
                <a href="<?php echo $registerUrl; ?>" class="button primary button-lg btn-mostrar-mes">
                    🔒 Mostrar més ofertes
                </a>
                <span class="teaser-hint">Crea el teu compte gratuït per accedir a totes les vacants</span>
            </div>
        </div>
    </main>

    <!-- 4. ACCIONS DINÀMIQUES -->
    <section class="dual-section">
        <div class="container dual-grid">
            <div class="dual-card student-card">
                <div class="dual-icon">🎓</div>
                <h3>Ets Alumne o Exalumne?</h3>
                <p>Crea el teu perfil, puja el teu currículum i inscriu-te directament a les ofertes adaptades als teus estudis.</p>
                <a href="<?php echo $registerUrl; ?>?tipus=alumne" class="button primary">Crear el meu perfil</a>
            </div>

            <div class="dual-card company-card">
                <div class="dual-icon">🏢</div>
                <h3>Ets una Empresa?</h3>
                <p>Publica les teves vacants de forma immediata i troba el talent tècnic qualificat format al nostre centre.</p>
                <a href="<?php echo $registerUrl; ?>?tipus=empresa" class="button secondary">Registrar la meva empresa</a>
            </div>
        </div>
    </section>

    <!-- 5. FAMÍLIES PROFESSIONALS -->
    <section class="container content-section">
        <div class="section-header">
            <h2>Explora per Família Professional</h2>
        </div>

        <div class="categories-grid">
            <a href="<?php echo $registerUrl; ?>?categoria=informatica" class="category-card">
                <span class="category-icon">💻</span>
                <h4>Informàtica i Comunicacions</h4>
                <span class="category-count">18 ofertes</span>
            </a>

            <a href="<?php echo $registerUrl; ?>?categoria=administracio" class="category-card">
                <span class="category-icon">📊</span>
                <h4>Administració i Gestió</h4>
                <span class="category-count">12 ofertes</span>
            </a>

            <a href="<?php echo $registerUrl; ?>?categoria=electricitat" class="category-card">
                <span class="category-icon">⚡</span>
                <h4>Electricitat i Electrònica</h4>
                <span class="category-count">8 ofertes</span>
            </a>

            <a href="<?php echo $registerUrl; ?>?categoria=sanitat" class="category-card">
                <span class="category-icon">🩺</span>
                <h4>Sanitat</h4>
                <span class="category-count">5 ofertes</span>
            </a>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="site-footer">
        <div class="container footer-grid">
            <div class="footer-col">
                <div class="footer-brand">
                    <img height="40px" width="40px" src="frontend/assets/logoCostafreda.png" alt="Logo" />
                    <h3>Borsa Treball</h3>
                </div>
                <p>Plataforma oficial d'ocupació de l'Institut Costafreda. Connectem el talent de les nostres aules amb el teixit empresarial.</p>
            </div>

            <div class="footer-col">
                <h4>Navegació</h4>
                <ul>
                    <li><a href="index.php">Inici</a></li>
                    <li><a href="<?php echo $registerUrl; ?>">Ofertes de feina</a></li>
                    <li><a href="<?php echo $registerUrl; ?>">Registre d'usuaris</a></li>
                    <li><a href="<?php echo $loginUrl; ?>">Iniciar Sessió</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Contacte i Legal</h4>
                <ul>
                    <li>📍 Institut Costafreda</li>
                    <li>📧 borsa@insalfonscostafreda.cat</li>
                    <li><a href="#">Política de Privacitat</a></li>
                    <li><a href="#">Avís Legal</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <p>&copy; 2026 Borsa de Treball Institut Costafreda. Tots els drets reservats.</p>
            </div>
        </div>
    </footer>

    <!-- Petit script perquè els filtres de píndola es puguin marcar visualment -->
    <script>
        function seleccionarFiltre(boto) {
            document.querySelectorAll('.filter-pills .pill').forEach(p => p.classList.remove('active'));
            boto.classList.add('active');
        }
    </script>

</body>
</html>