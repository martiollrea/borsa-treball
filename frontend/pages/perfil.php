<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Protecció de ruta: només usuaris autenticats (alumnes)
if (!isset($_SESSION['username'])) {
    header("Location: forms/login.php");
    exit();
}

// Assegurem que existeixi el token CSRF a la sessió
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Dades simulades del perfil (més endavant vindran de la BD o $_SESSION)
$perfil = $_SESSION['perfil_alumne'] ?? [
    'nom'           => $_SESSION['username'],
    'cognoms'       => 'Ramírez Torres',
    'email'         => 'marc.ramtor@insalfonscostafreda.cat',
    'telefon'       => '612345678',
    'poblacio'      => 'Tàrrega',
    'cicle'         => 'CFGS Desenvolupament d\'Aplicacions Multiplataforma (DAM)',
    'disponible'    => true,
    'sobre_mi'      => 'Estudiant de segon curs de DAM amb passió pel desenvolupament web (PHP, HTML5, CSS3) i bases de dades. Buscant una oportunitat per créixer professionalment.',
    'linkedin'      => 'https://linkedin.com/in/marc-alumne',
    'github'        => 'https://github.com/marc-dev',
    'cv_nom'        => 'CV_Marc_2026.pdf',
    'cv_data'       => '15/12/2026',
    'formacio'      => [
        [
            'titol'  => 'CFGS Desenvolupament d\'Aplicacions Multiplataforma',
            'centre' => 'Institut Alfons Costafreda (Tàrrega)',
            'anys'   => '2025 - Actualitat'
        ]
    ],
    'experiencia'   => [
        [
            'carrec'  => 'Desenvolupador Web en Pràctiques (FCT)',
            'empresa' => 'Tech Solutions S.L.',
            'anys'    => '2025 (400h)',
            'tasques' => 'Maquetació d\'interfícies responsive i suport en manteniment d\'aplicacions PHP.'
        ]
    ],
    'skills'        => ['PHP', 'HTML5 & CSS3', 'MySQL', 'JavaScript', 'Git'],
    'idiomes'       => [
        ['idioma' => 'Català', 'nivell' => 'Nadiu'],
        ['idioma' => 'Castellà', 'nivell' => 'Nadiu'],
        ['idioma' => 'Anglès', 'nivell' => 'B2']
    ]
];

$missatgeExit = $_GET['saved'] ?? null;
?>
<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El meu Perfil i CV - Borsa Treball</title>
    <link rel="stylesheet" href="../styles/style.css">
</head>

<body>

    <!-- ENCAPÇALAT COMPARTIT -->
    <?php require_once '../assets/shared/header.php'; ?>

    <div class="container-detail">
        <a href="../index.php" class="back-link">← Tornar a l'inici</a>

        <?php if ($missatgeExit): ?>
            <div class="alert-success">
                ✅ Els canvis del teu perfil s'han desat correctament.
            </div>
        <?php endif; ?>

        <!-- LAYOUT DE 2 COLUMNES -->
        <div class="profile-layout">

            <!-- ==============================================================
                 COLUMNA ESQUERRA: SIDEBAR RESUM DEL PERFIL
                 ============================================================== -->
            <aside class="profile-sidebar">
                <div class="profile-summary-card">
                    <div class="profile-avatar-large">
                        <?php echo strtoupper(substr($perfil['nom'], 0, 1)); ?>
                    </div>

                    <h2 class="profile-name">
                        <?php echo htmlspecialchars($perfil['nom'] . ' ' . $perfil['cognoms']); ?>
                    </h2>
                    <p class="profile-role"><?php echo htmlspecialchars($perfil['cicle']); ?></p>
                    <p class="profile-location">📍 <?php echo htmlspecialchars($perfil['poblacio']); ?></p>

                    <!-- Estat de disponibilitat -->
                    <div class="availability-box">
                        <?php if ($perfil['disponible']): ?>
                            <span class="badge-status" style="margin-bottom: 0;">🟢 Disponible per treballar</span>
                        <?php else: ?>
                            <span class="tag tag-default">⚪ No disponible</span>
                        <?php endif; ?>
                    </div>

                    <hr class="sidebar-divider">

                    <!-- Barra de completitud -->
                    <div class="completion-wrapper">
                        <div class="completion-header">
                            <span>Completitud del CV</span>
                            <strong>85%</strong>
                        </div>
                        <div class="progress-bar-bg">
                            <div class="progress-bar-fill" style="width: 85%;"></div>
                        </div>
                    </div>

                    <hr class="sidebar-divider">

                    <div class="actions-wrapper">
                        <a href="#bloc-cv" class="button primary full-width button-sm">📄 Gestionar CV en PDF</a>
                        <a href="candidatures.php" class="button secondary full-width button-sm">🎯 Les meves candidatures</a>
                    </div>
                </div>
            </aside>

            <!-- ==============================================================
                 COLUMNA DRETA: BLOCS EDITABLES (MODE LECTURA / EDICIÓ)
                 ============================================================== -->
            <main class="profile-main">

                <!-- 1. BLOC DADES PERSONALS I SOBRE MI -->
                <section class="profile-card" id="bloc-personals">
                    <div class="profile-card-header">
                        <h3>👤 Dades Personals i Presentació</h3>
                        <button type="button" class="btn-edit-toggle" onclick="toggleEditMode('bloc-personals')">
                            ✏️ Editar
                        </button>
                    </div>

                    <!-- MODE LECTURA -->
                    <div class="view-mode">
                        <p class="description-text" style="margin-bottom: 1.25rem;">
                            <?php echo nl2br(htmlspecialchars($perfil['sobre_mi'])); ?>
                        </p>

                        <div class="info-grid-2">
                            <div class="summary-item">
                                <span class="summary-label">Correu electrònic</span>
                                <span class="summary-value"><?php echo htmlspecialchars($perfil['email']); ?></span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Telèfon</span>
                                <span class="summary-value"><?php echo htmlspecialchars($perfil['telefon']); ?></span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Població</span>
                                <span class="summary-value"><?php echo htmlspecialchars($perfil['poblacio']); ?></span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Disponibilitat</span>
                                <span class="summary-value"><?php echo $perfil['disponible'] ? 'Incorporació immediata / Actiu' : 'No disponible'; ?></span>
                            </div>
                        </div>

                        <div class="social-links-row">
                            <?php if (!empty($perfil['linkedin'])): ?>
                                <a href="<?php echo htmlspecialchars($perfil['linkedin']); ?>" target="_blank" class="hero-tag" style="text-decoration:none;">🔗 LinkedIn</a>
                            <?php endif; ?>
                            <?php if (!empty($perfil['github'])): ?>
                                <a href="<?php echo htmlspecialchars($perfil['github']); ?>" target="_blank" class="hero-tag" style="text-decoration:none;">💻 GitHub / Portafoli</a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- MODE EDICIÓ -->
                    <form class="edit-mode custom-form" action="../../backend/updatePerfil.php" method="post" style="display: none;">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                        <input type="hidden" name="seccio" value="personals">

                        <div class="form-row">
                            <div class="form-group">
                                <label>Nom</label>
                                <input type="text" name="nom" class="form-control" value="<?php echo htmlspecialchars($perfil['nom']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Cognoms</label>
                                <input type="text" name="cognoms" class="form-control" value="<?php echo htmlspecialchars($perfil['cognoms']); ?>" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Telèfon</label>
                                <input type="text" name="telefon" class="form-control" value="<?php echo htmlspecialchars($perfil['telefon']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Població</label>
                                <input type="text" name="poblacio" class="form-control" value="<?php echo htmlspecialchars($perfil['poblacio']); ?>" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Sobre mi (Resum professional)</label>
                            <textarea name="sobre_mi" class="form-control" rows="3"><?php echo htmlspecialchars($perfil['sobre_mi']); ?></textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Enllaç LinkedIn</label>
                                <input type="url" name="linkedin" class="form-control" value="<?php echo htmlspecialchars($perfil['linkedin']); ?>">
                            </div>
                            <div class="form-group">
                                <label>Enllaç GitHub / Portafoli</label>
                                <input type="url" name="github" class="form-control" value="<?php echo htmlspecialchars($perfil['github']); ?>">
                            </div>
                        </div>

                        <div class="form-check">
                            <input type="checkbox" id="disponible" name="disponible" value="1" <?php echo $perfil['disponible'] ? 'checked' : ''; ?>>
                            <label for="disponible">Estic buscant feina activament</label>
                        </div>

                        <div class="edit-actions">
                            <button type="button" class="button secondary button-sm" onclick="toggleEditMode('bloc-personals')">Cancel·lar</button>
                            <button type="submit" class="button primary button-sm">Desar canvis</button>
                        </div>
                    </form>
                </section>

                <!-- 2. BLOC GESTIÓ DEL CURRÍCULUM EN PDF -->
                <section class="profile-card" id="bloc-cv">
                    <div class="profile-card-header">
                        <h3>📄 Currículum Vitae (PDF)</h3>
                        <button type="button" class="btn-edit-toggle" onclick="toggleEditMode('bloc-cv')">
                            ✏️ Actualitzar PDF
                        </button>
                    </div>

                    <!-- MODE LECTURA -->
                    <div class="view-mode">
                        <?php if (!empty($perfil['cv_nom'])): ?>
                            <div class="cv-file-box">
                                <div class="cv-file-info">
                                    <span class="cv-icon">📑</span>
                                    <div>
                                        <strong><?php echo htmlspecialchars($perfil['cv_nom']); ?></strong>
                                        <span class="help-text" style="display:block;">Actualitzat el <?php echo htmlspecialchars($perfil['cv_data']); ?></span>
                                    </div>
                                </div>
                                <a href="#" class="button secondary button-sm">⬇️ Descarregar</a>
                            </div>
                        <?php else: ?>
                            <p class="help-text">Encara no has pujat cap currículum en format PDF.</p>
                        <?php endif; ?>
                    </div>

                    <!-- MODE EDICIÓ -->
                    <form class="edit-mode custom-form" action="../../backend/updatePerfil.php" method="post" enctype="multipart/form-data" style="display: none;">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                        <input type="hidden" name="seccio" value="cv">

                        <div class="form-group">
                            <label for="cv_file">Selecciona el teu CV (Només format PDF, màx. 5MB)</label>
                            <input type="file" id="cv_file" name="cv_file" accept=".pdf" class="form-control" required>
                        </div>

                        <div class="edit-actions">
                            <button type="button" class="button secondary button-sm" onclick="toggleEditMode('bloc-cv')">Cancel·lar</button>
                            <button type="submit" class="button primary button-sm">Pujar CV</button>
                        </div>
                    </form>
                </section>

                <!-- 3. BLOC FORMACIÓ ACADÈMICA -->
                <section class="profile-card" id="bloc-formacio">
                    <div class="profile-card-header">
                        <h3>🎓 Formació Acadèmica</h3>
                        <button type="button" class="btn-edit-toggle" onclick="toggleEditMode('bloc-formacio')">
                            ✏️ Editar / Afegir
                        </button>
                    </div>

                    <!-- MODE LECTURA -->
                    <div class="view-mode">
                        <div class="timeline-list">
                            <?php foreach ($perfil['formacio'] as $estudi): ?>
                                <div class="timeline-item">
                                    <h4><?php echo htmlspecialchars($estudi['titol']); ?></h4>
                                    <span class="empresa-oferta" style="margin-top:0;"><?php echo htmlspecialchars($estudi['centre']); ?></span>
                                    <span class="data-oferta">📅 <?php echo htmlspecialchars($estudi['anys']); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- MODE EDICIÓ -->
                    <form class="edit-mode custom-form" action="../../backend/updatePerfil.php" method="post" style="display: none;">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                        <input type="hidden" name="seccio" value="formacio">

                        <div class="form-group">
                            <label>Títol / Cicle Formatiu</label>
                            <input type="text" name="titol" class="form-control" value="<?php echo htmlspecialchars($perfil['formacio'][0]['titol'] ?? ''); ?>" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Centre Educatiu</label>
                                <input type="text" name="centre" class="form-control" value="<?php echo htmlspecialchars($perfil['formacio'][0]['centre'] ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Període (Anys)</label>
                                <input type="text" name="anys" class="form-control" value="<?php echo htmlspecialchars($perfil['formacio'][0]['anys'] ?? ''); ?>" placeholder="Ex: 2024 - 2026" required>
                            </div>
                        </div>

                        <div class="edit-actions">
                            <button type="button" class="button secondary button-sm" onclick="toggleEditMode('bloc-formacio')">Cancel·lar</button>
                            <button type="submit" class="button primary button-sm">Desar formació</button>
                        </div>
                    </form>
                </section>

                <!-- 4. BLOC EXPERIÈNCIA LABORAL I PRÀCTIQUES -->
                <section class="profile-card" id="bloc-experiencia">
                    <div class="profile-card-header">
                        <h3>💼 Experiència Laboral i Pràctiques (FCT)</h3>
                        <button type="button" class="btn-edit-toggle" onclick="toggleEditMode('bloc-experiencia')">
                            ✏️ Editar / Afegir
                        </button>
                    </div>

                    <!-- MODE LECTURA -->
                    <div class="view-mode">
                        <div class="timeline-list">
                            <?php foreach ($perfil['experiencia'] as $exp): ?>
                                <div class="timeline-item">
                                    <h4><?php echo htmlspecialchars($exp['carrec']); ?></h4>
                                    <span class="empresa-oferta" style="margin-top:0;"><?php echo htmlspecialchars($exp['empresa']); ?></span>
                                    <span class="data-oferta">📅 <?php echo htmlspecialchars($exp['anys']); ?></span>
                                    <p class="description-text" style="font-size: 0.92rem; margin-top: 0.4rem;">
                                        <?php echo htmlspecialchars($exp['tasques']); ?>
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- MODE EDICIÓ -->
                    <form class="edit-mode custom-form" action="../../backend/updatePerfil.php" method="post" style="display: none;">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                        <input type="hidden" name="seccio" value="experiencia">

                        <div class="form-row">
                            <div class="form-group">
                                <label>Càrrec o lloc ocupat</label>
                                <input type="text" name="carrec" class="form-control" value="<?php echo htmlspecialchars($perfil['experiencia'][0]['carrec'] ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Empresa</label>
                                <input type="text" name="empresa" class="form-control" value="<?php echo htmlspecialchars($perfil['experiencia'][0]['empresa'] ?? ''); ?>" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Durada / Període</label>
                            <input type="text" name="anys" class="form-control" value="<?php echo htmlspecialchars($perfil['experiencia'][0]['anys'] ?? ''); ?>" placeholder="Ex: 2025 (400h FCT)">
                        </div>

                        <div class="form-group">
                            <label>Tasques realitzades</label>
                            <textarea name="tasques" class="form-control" rows="3"><?php echo htmlspecialchars($perfil['experiencia'][0]['tasques'] ?? ''); ?></textarea>
                        </div>

                        <div class="edit-actions">
                            <button type="button" class="button secondary button-sm" onclick="toggleEditMode('bloc-experiencia')">Cancel·lar</button>
                            <button type="submit" class="button primary button-sm">Desar experiència</button>
                        </div>
                    </form>
                </section>

                <!-- 5. BLOC HABILITATS TÈCNIQUES (SKILLS) I IDIOMES -->
                <section class="profile-card" id="bloc-skills">
                    <div class="profile-card-header">
                        <h3>⚡ Competències Tècniques i Idiomes</h3>
                        <button type="button" class="btn-edit-toggle" onclick="toggleEditMode('bloc-skills')">
                            ✏️ Editar
                        </button>
                    </div>

                    <!-- MODE LECTURA -->
                    <div class="view-mode">
                        <span class="summary-label" style="display:block; margin-bottom:0.6rem;">Tecnologies i habilitats</span>
                        <div class="skills-grid" style="margin-bottom: 1.5rem;">
                            <?php foreach ($perfil['skills'] as $skill): ?>
                                <span class="skill-badge"><?php echo htmlspecialchars($skill); ?></span>
                            <?php endforeach; ?>
                        </div>

                        <span class="summary-label" style="display:block; margin-bottom:0.6rem;">Idiomes</span>
                        <div class="skills-grid">
                            <?php foreach ($perfil['idiomes'] as $idioma): ?>
                                <span class="tag tag-default">
                                    🗣️ <?php echo htmlspecialchars($idioma['idioma']); ?> (<?php echo htmlspecialchars($idioma['nivell']); ?>)
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- MODE EDICIÓ -->
                    <form class="edit-mode custom-form" action="../../backend/updatePerfil.php" method="post" style="display: none;">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                        <input type="hidden" name="seccio" value="skills">

                        <div class="form-group">
                            <label>Habilitats tècniques (separades per comes)</label>
                            <input type="text" name="skills" class="form-control" value="<?php echo htmlspecialchars(implode(', ', $perfil['skills'])); ?>" placeholder="Ex: PHP, HTML5, CSS3, MySQL, Git">
                            <span class="help-text">Escriu cada tecnologia separada per una coma.</span>
                        </div>

                        <div class="edit-actions">
                            <button type="button" class="button secondary button-sm" onclick="toggleEditMode('bloc-skills')">Cancel·lar</button>
                            <button type="submit" class="button primary button-sm">Desar competències</button>
                        </div>
                    </form>
                </section>

            </main>
        </div>
    </div>

    <!-- PEU DE PÀGINA COMPARTIT -->
    <?php require_once '../assets/shared/footer.php'; ?>

    <!-- SCRIPT PER ALTERNAR ENTRE MODE LECTURA I MODE EDICIÓ -->
    <script>
        function toggleEditMode(sectionId) {
            const section = document.getElementById(sectionId);
            const viewMode = section.querySelector('.view-mode');
            const editMode = section.querySelector('.edit-mode');
            const toggleBtn = section.querySelector('.btn-edit-toggle');

            const isEditing = editMode.style.display !== 'none';

            if (isEditing) {
                editMode.style.display = 'none';
                viewMode.style.display = 'block';
                toggleBtn.style.visibility = 'visible';
            } else {
                viewMode.style.display = 'none';
                editMode.style.display = 'flex';
                toggleBtn.style.visibility = 'hidden';
            }
        }
    </script>

</body>
</html>