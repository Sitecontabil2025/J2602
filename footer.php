<footer class="mt-auto">
    <div class="container">
        <div class="row g-5">
            <!-- About -->
            <div class="col-lg">
                <img src="<?php echo link_site('assets/images/logo.png'); ?>" alt="<?php echo $escritorio; ?>" class="mb-4" style="height: 75px;">
                <p><?php echo $descricação; ?></p>
                <div class="d-flex gap-3 mt-3">
                    <?php if (!empty($facebook)): ?>
                        <a href="<?php echo $facebook; ?>" target="_blank" class="social-icon si-facebook"><i class="bi bi-facebook"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($instagram)): ?>
                        <a href="<?php echo $instagram; ?>" target="_blank" class="social-icon si-instagram"><i class="bi bi-instagram"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($linkedin)): ?>
                        <a href="<?php echo $linkedin; ?>" target="_blank" class="social-icon si-linkedin"><i class="bi bi-linkedin"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($twitter)): ?>
                        <a href="<?php echo $twitter; ?>" target="_blank" class="social-icon si-x"><i class="bi bi-twitter-x"></i></a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Links -->
            <div class="col-lg-auto">
                <h5>Institucional</h5>
                <ul class="list-unstyled">
                    <li><a href="<?php echo link_site(); ?>"><i class="bi bi-chevron-right small"></i> Home</a></li>
                    <li><a href="<?php echo link_site('institucional'); ?>"><i class="bi bi-chevron-right small"></i> Sobre Nós</a></li>
                    <li><a href="<?php echo link_site('areas-de-atuacao'); ?>"><i class="bi bi-chevron-right small"></i> Especialidades</a></li>
                    <li><a href="<?php echo link_site('links-uteis'); ?>"><i class="bi bi-chevron-right small"></i> Links Úteis</a></li>
                    <li><a href="<?php echo link_site('politica-de-cookies'); ?>"><i class="bi bi-chevron-right small"></i> Política de Cookies</a></li>
                    <li><a href="<?php echo link_site('contato'); ?>"><i class="bi bi-chevron-right small"></i> Fale Conosco</a></li>
                </ul>
            </div>

            <!-- Services -->
            <div class="col-lg-auto">
                <h5>Áreas de Atuação</h5>
                <ul class="list-unstyled">
                    <li><a href="<?php echo link_site('area-civil'); ?>"><i class="bi bi-chevron-right small"></i> Direito Civil</a></li>
                    <li><a href="<?php echo link_site('area-trabalhista'); ?>"><i class="bi bi-chevron-right small"></i> Direito Trabalhista</a></li>
                    <li><a href="<?php echo link_site('area-empresarial'); ?>"><i class="bi bi-chevron-right small"></i> Direito Empresarial</a></li>
                    <li><a href="<?php echo link_site('area-tributaria'); ?>"><i class="bi bi-chevron-right small"></i> Direito Tributário</a></li>
                    <li><a href="<?php echo link_site('area-familia'); ?>"><i class="bi bi-chevron-right small"></i> Direito de Família</a></li>
                </ul>
            </div>

            <!-- Utility Links -->
            <div class="col-lg-auto">
                <h5>Links Utilitários</h5>
                <ul class="list-unstyled">
                    <li><a href="https://www.jurisite.com.br/jurisprudencias" target="_blank"><i class="bi bi-search small text-primary"></i> Jurisprudências</a></li>
                    <li><a href="https://www.jurisite.com.br/advogados-em-foco" target="_blank"><i class="bi bi-person-badge small text-primary"></i> Advogados</a></li>
                    <li><a href="https://www.jurisite.com.br/sumulas" target="_blank"><i class="bi bi-file-text small text-primary"></i> Súmulas</a></li>
                    <li><a href="https://www.jurisite.com.br/videos" target="_blank"><i class="bi bi-play-circle small text-primary"></i> Vídeos</a></li>
                    <li><a href="https://www.jurisite.com.br/dicionario-juridico" target="_blank"><i class="bi bi-book small text-primary"></i> Dicionário</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-auto">
                <h5>Contato</h5>
                <ul class="list-unstyled">
                    <li class="mb-2 d-flex align-items-start">
                        <i class="bi bi-geo-alt-fill text-primary me-2 mt-1"></i>
                        <a href="<?php echo $mapa_link; ?>" target="_blank">
                            <span><?php echo $endereco; ?> <br> <?php echo $bairro; ?> - <?php echo $cidade; ?></span>
                        </a>
                    </li>
                    <li class="mb-2 d-flex align-items-center">
                        <i class="bi bi-telephone-fill text-primary me-2"></i>
                        <a href="<?php echo phone_link($telefone); ?>"><?php echo $telefone; ?></a>
                    </li>
                    <?php if (!empty($whatsapp)): ?>
                        <li class="mb-2 d-flex align-items-center">
                            <i class="bi bi-whatsapp text-primary me-2"></i>
                            <a href="<?php echo whatsapp_link(); ?>" target="_blank"><?php echo $whatsapp; ?></a>
                        </li>
                    <?php endif; ?>
                    <li class="mb-2 d-flex align-items-center">
                        <i class="bi bi-envelope-fill text-primary me-2"></i>
                        <a href="mailto:<?php echo $email; ?>"><?php echo $email; ?></a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Copyright -->
    <div class="footer-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">&copy; <?php echo ano_copy(2026); ?> <?php echo $escritorio; ?>. Todos os direitos reservados.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0">
                        <a href="<?php echo link_site('politica-de-cookies'); ?>" class="text-decoration-none me-3">Política de Cookies</a> |
                        Desenvolvido por <a href="https://jurisite.com.br/modelos" target="_blank" class="fw-bold">Jurisite</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Floating WhatsApp -->
<a href="<?php echo whatsapp_link(); ?>" target="_blank" class="h3 rounded-circle d-flex justify-content-center align-items-center position-fixed" style=" bottom: 30px; right: 30px; background-color: #25d366; color: #fff; width: 60px; height: 60px; box-shadow: 2px 2px 10px rgba(0, 0, 0, .2);">
    <i class="bi bi-whatsapp"></i>
</a>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Cookie Banner -->
<div id="cookie-banner" class="cookie-banner shadow-lg p-4" style="display: none;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-9 mb-3 mb-lg-0">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 d-none d-md-block me-3">
                        <i class="bi bi-shield-lock-fill fs-1 text-primary"></i>
                    </div>
                    <div>
                        <h6 class="mb-1 fw-bold">Privacidade e Cookies</h6>
                        <p class="mb-0 small">Utilizamos cookies e tecnologias semelhantes para melhorar sua experiência em nosso site, em conformidade com a LGPD. Ação continuar navegando, você concorda com nossa <a href="<?php echo link_site('politica-de-cookies'); ?>" class="text-primary fw-bold">Política de Cookies</a>.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 text-lg-end">
                <button id="accept-cookies" class="btn btn-primary px-4 py-2 w-100">Aceitar Cookies</button>
            </div>
        </div>
    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (!localStorage.getItem('cookies-accepted')) {
            document.getElementById('cookie-banner').style.display = 'block';
        }

        document.getElementById('accept-cookies').addEventListener('click', function() {
            localStorage.setItem('cookies-accepted', 'true');
            document.getElementById('cookie-banner').style.opacity = '0';
            setTimeout(function() {
                document.getElementById('cookie-banner').style.display = 'none';
            }, 300);
        });
    });
</script>

</body>
</html>
