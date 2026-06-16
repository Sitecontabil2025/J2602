<?php
$titulo_pagina = "Advocacia Especializada";
$descricação_pagina = "Escritório de advocacia com atendimento humanizado e soluções jurídicas eficazes em Direito Civil, Trabalhista, Empresarial e muito mais.";
require_once 'header.php';
?>

<!-- Hero Section -->
<section class="hero-section" style="background-image: url('<?php echo link_site('assets/images/imagem01.jpg'); ?>');">
    <div class="container">
        <div class="hero-content">
            <span>Soluções Jurídicas com Excelência</span>
            <h1>Defendemos seus direitos com compromisso e excelência</h1>
            <a href="<?php echo whatsapp_link('Quero agendar uma consulta.'); ?>" target="_blank" class="btn btn-outline-light btn-lg px-5">AGENDAR CONSULTA</a>
        </div>
    </div>
</section>

<!-- Floating Boxes -->
<section class="floating-boxes">
    <div class="container">
        <div class="row g-0">
            <div class="col-lg-3 col-md-6">
                <div class="box-item">
                    <i class="bi bi-briefcase"></i>
                    <h4>DIREITO CIVIL</h4>
                    <p>Assessoria completa em contratos e responsabilidade civil.</p>
                    <a href="<?php echo link_site('area-civil'); ?>" class="btn-round"><i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="box-item">
                    <i class="bi bi-person-workspace"></i>
                    <h4>TRABALHISTA</h4>
                    <p>Defesa dos seus direitos no ambiente de trabalho.</p>
                    <a href="<?php echo link_site('area-trabalhista'); ?>" class="btn-round"><i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="box-item">
                    <i class="bi bi-building"></i>
                    <h4>EMPRESARIAL</h4>
                    <p>Consultoria estratégica para o crescimento da sua empresa.</p>
                    <a href="<?php echo link_site('area-empresarial'); ?>" class="btn-round"><i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="box-item">
                    <i class="bi bi-bank"></i>
                    <h4>TRIBUTÁRIO</h4>
                    <p>Gestão e planejamento fiscal com segurança jurídica.</p>
                    <a href="<?php echo link_site('area-tributaria'); ?>" class="btn-round"><i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="why-choose-us section-padding">
    <div class="container">
        <div class="section-title">
            <h2 class="display-5">Por Que Nos Escolher?</h2>
        </div>
        
        <ul class="nav nav-tabs" id="chooseTab" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#knowledge">
                    <span class="dot"></span>
                    <span>Conhecimento</span>
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#excellence">
                    <span class="dot"></span>
                    <span>Excelência</span>
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#results">
                    <span class="dot"></span>
                    <span>Resultados</span>
                </button>
            </li>
        </ul>
        
        <div class="tab-content text-center mt-5">
            <div class="tab-pane fade show active" id="knowledge">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <p class="lead">Nossa equipe possui profundo conhecimento técnico e prático em diversas Áreas do Direito, garantindo uma análise minuciosa de cada caso.</p>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="excellence">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <p class="lead">Buscamos a excelência em cada atendimento, priorizando a Ética, a transparência e a agilidade na resolução de conflitos.</p>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="results">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <p class="lead">Focamos na entrega de resultados sólidos e eficazes, protegendo os interesses de nossos clientes com estratégias personalizadas.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="about-modern section-padding bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="image-stack">
                    <img src="<?php echo link_site('assets/images/imagem08.png'); ?>" alt="Escritório" class="img-1">
                    <img src="<?php echo link_site('assets/images/imagem09.png'); ?>" alt="Atendimento" class="img-2">
                </div>
            </div>
            <div class="col-lg-6 ps-lg-5">
                <h4 class="text-secondary text-uppercase mb-3">Sobre o Escritório</h4>
                <h2 class="display-6 mb-4">Tradição e Modernidade no Atendimento Jurídico</h2>
                <p><?php echo $descricação; ?></p>
                <p>Nosso compromisso é com a transparência, a agilidade e a busca incessante pelos melhores resultados para nossos clientes, sejam eles pessoas físicas ou jurídicas.</p>
            </div>
        </div>
    </div>
</section>

<!-- Services Grid -->
<section class="grid-section section-padding">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="grid-item">
                    <div class="thumb">
                        <img src="<?php echo link_site('assets/images/imagem03.jpg'); ?>" altÁreas de Atuação" class="img-fluid w-100">
                    </div>
                    <h4>QUEM SOMOS</h4>
                    <p>O Escritório Jurídico é um dos grupos líderes em serviços jurídicos globais, continuando a expandir seus horizontes através de soluções inovadoras.</p>
                    <a href="<?php echo link_site('institucional'); ?>" class="read-more">Saiba Mais <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="grid-item">
                    <div class="thumb">
                        <img src="<?php echo link_site('assets/images/imagem04.jpg'); ?>" alt="Logística Jurídica" class="img-fluid w-100">
                    </div>
                    <h4>ATUAÇÃO REDEFINIDA</h4>
                    <p>Redefinimos a Prática jurídica com foco na agilidade digital e no atendimento humano, garantindo segurança em cada processo.</p>
                    <a href="<?php echo link_site('areas-de-atuacao'); ?>" class="read-more">Ver Áreas <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Dark Services -->
<section class="dark-services section-padding">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-6">
                <h2 class="display-6 text-white">Serviços Incomparáveis. <br> Excelência Garantida.</h2>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="service-box">
                    <i class="bi bi-shield-check"></i>
                    <h4>SEGURANÇA JURÍDICA</h4>
                    <p>Garantimos total sigilo e proteção açãos interesses de nossos clientes em todas as instâncias judiciais e extrajudiciais.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="service-box">
                    <i class="bi bi-clock-history"></i>
                    <h4>AGILIDADE PROCESSUAL</h4>
                    <p>Processos otimizados e comunicação fluida para garantir respostas rápidas e eficazes em cada etapa do seu caso.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="service-box">
                    <i class="bi bi-people"></i>
                    <h4>ATENDIMENTO HUMANO</h4>
                    <p>Tratamos cada caso como único, com empatia e dedicação total às necessidades específicas de cada cliente.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- News Section -->
<section id="news" class="section-padding">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <h4 class="text-secondary text-uppercase mb-2">Informativo</h4>
                <h2 class="display-6">Notícias Jurídicas</h2>
            </div>
            <a href="https://jurisite.com.br/noticias_juridicas/" target="_blank" class="btn btn-link text-primary text-decoration-none fw-bold">Ver Tudo <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-4">
            <?php
            $materias = get_materias();
            if ($materias):
                foreach ($materias as $materia):
            ?>
            <div class="col-md-4">
                <div class="grid-item">
                    <p class="text-muted small mb-2"><?php echo date('d/m/Y', strtotime($materia->pubdate)); ?></p>
                    <h5 class="h6 mb-3"><?php echo $materia->title; ?></h5>
                    <p class="small text-muted"><?php echo limitar_texto($materia->description, 100); ?></p>
                    <a href="<?php echo $materia->link; ?>" target="_blank" class="read-more">Leia Mais <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
            <?php
                endforeach;
            else:
                echo '<p class="text-center">Nenhuma notícia encontrada no momento.</p>';
            endif;
            ?>
        </div>
    </div>
</section>

<?php require_once 'footer.php'; ?>

