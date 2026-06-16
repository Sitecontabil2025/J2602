<?php
require_once 'dados.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- SEO Meta Tags -->
    <title><?php echo $titulo_pagina . ' | ' . $escritorio; ?></title>
    <meta name="description" content="<?php echo $descricação_pagina; ?>">
    <meta name="keywords" content="<?php echo $keywords; ?>">
    <meta name="author" content="<?php echo $escritorio; ?>">
    <link rel="canonical" href="<?php echo url_atual(); ?>">
    
    <!-- Open Graph / Facebook / LinkedIn / WhatsApp -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo url_atual(); ?>">
    <meta property="og:title" content="<?php echo $titulo_pagina . ' | ' . $escritorio; ?>">
    <meta property="og:description" content="<?php echo $descricação_pagina; ?>">
    <meta property="og:image" content="<?php echo link_site('assets/images/imagem01.jpg'); ?>">

    <!-- Twitter Cards -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?php echo url_atual(); ?>">
    <meta property="twitter:title" content="<?php echo $titulo_pagina . ' | ' . $escritorio; ?>">
    <meta property="twitter:description" content="<?php echo $descricação_pagina; ?>">
    <meta property="twitter:image" content="<?php echo link_site('assets/images/imagem01.jpg'); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Custom/Compiled CSS -->
    <link rel="stylesheet" href="<?php echo link_site('assets/css/style.css'); ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo link_site('assets/images/icone.png'); ?>">

    <!-- Dynamic Color Injection -->
    <style>
        :root {
            --primary-color: <?php echo $cor; ?>;
        }
    </style>
</head>
<body>

<header>
    <!-- Top Bar -->
    <div class="top-bar d-none d-lg-block">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <span class="me-4"><i class="bi bi-telephone-fill me-2"></i> <?php echo $telefone; ?></span>
                    <span><i class="bi bi-clock-fill me-2"></i> 24/7 Suporte Jurídico</span>
                </div>
                <div class="col-md-6 text-end">
                    <a href="<?php echo whatsapp_link('Quero agendar uma consulta.'); ?>" target="_blank" class="me-4"><i class="bi bi-calendar-check me-2"></i> AGENDE UMA CONSULTA</a>
                    <a href="<?php echo link_site('contato'); ?>"><i class="bi bi-geo-alt-fill me-2"></i> LOCALIZAÇÃO</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="<?php echo link_site(); ?>">
                <img src="<?php echo link_site('assets/images/logo.png'); ?>" alt="<?php echo $escritorio; ?>">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo is_home() ? 'active' : ''; ?>" href="<?php echo link_site(); ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], 'institucional') !== false ? 'active' : ''; ?>" href="<?php echo link_site('institucional'); ?>">Sobre Nós</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], 'areas-de-atuacao') !== false || strpos($_SERVER['REQUEST_URI'], 'area-') !== false) ? 'active' : ''; ?>" href="<?php echo link_site('areas-de-atuacao'); ?>">Especialidades</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#news">Notícias</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], 'contato') !== false ? 'active' : ''; ?>" href="<?php echo link_site('contato'); ?>">Contato</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>

