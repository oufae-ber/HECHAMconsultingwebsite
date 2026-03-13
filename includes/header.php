<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>HECHAM CONSULTING - Bâtir votre Succès grâce à l'Agilité des Talents IT</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Votre partenaire de Conseil et de Portage Salarial à Bruxelles. Nous connectons la performance technique à la croissance humaine.">
    
    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- CSS Personnalisé -->
    <link rel="stylesheet" href="../assets/css/bootstrap-custom.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../assets/images/favicon.ico">
</head>
<body>

<!-- Écran de chargement -->
<div class="loading-screen" id="loadingScreen">
    <div class="loader"></div>
</div>

<?php
// Détecter la page active
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!-- SUPPRIMER LE CONTAINER POUR 100% LARGEUR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white header-fixed">
    <!-- Logo plus grand et mieux positionné -->
    <div class="d-flex align-items-center logo-container">
        <a class="navbar-brand" href="../index/index.php">
            <img src="../assets/images/logo.png" alt="HECHAM Consulting" class="logo-main">
        </a>
    </div>

    <!-- Bouton mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" 
            aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navigation -->
    <div class="collapse navbar-collapse justify-content-end" id="mainNav">
        <ul class="navbar-nav align-items-lg-center text-center nav-menu">
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'index.php' || strpos($_SERVER['REQUEST_URI'], 'index/') !== false) ? 'active' : ''; ?>" 
                   href="../index/index.php">
                    <i class="bi bi-house-door me-1"></i>Accueil
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'portagesalarial.php') ? 'active' : ''; ?>" 
                   href="../pages/portagesalarial.php">
                    <i class="bi bi-briefcase me-1"></i>Portage Salarial
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'consulting.php') ? 'active' : ''; ?>" 
                   href="../pages/consulting.php">
                    <i class="bi bi-search me-1"></i>Consulting & Sourcing
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'carriers.php') ? 'active' : ''; ?>" 
                   href="../pages/carriers.php">
                    <i class="bi bi-graph-up me-1"></i>Carrières ESN
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'talents.php') ? 'active' : ''; ?>" 
                   href="../pages/talents.php">
                    <i class="bi bi-people me-1"></i>Nos Profils IT
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'apropos.php') ? 'active' : ''; ?>" 
                   href="../pages/apropos.php">
                    <i class="bi bi-info-circle me-1"></i>À Propos & Le Groupe
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?> contact-btn" 
                   href="../pages/contact.php">
                    <i class="bi bi-chat-dots me-1"></i>Contact
                </a>
            </li>
        </ul>
    </div>
</nav>

<div class="wrapper">