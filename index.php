<?php include 'includes/header.php'; ?>

<header id="inicio" class="hero-video d-flex align-items-center text-white text-center">
    <video autoplay muted loop id="bg-video">
        <source src="img/video.mp4" type="video/mp4">
    </video>
    <div class="container animate__animated animate__fadeIn z-index-hero">
        <h1 class="display-2 fw-bold mb-3">Construyendo Caminos</h1>
        <p class="fs-4 mb-5 fw-light">Transformando vidas, construyendo oportunidades.</p>
        <a href="#nosotros" class="btn btn-outline-light btn-lg px-5 rounded-pill">Conócenos</a>
    </div>
</header>

<section id="nosotros" class="py-5">
    <div class="container py-5">
        <div class="row align-items-center g-5 mb-5">
            <div class="col-lg-6">
                <h2 class="display-5 fw-bold mt-2">Quiénes Somos</h2>
                <div class="divider my-3"></div>
                <p class="text-muted mt-4 lead">
                    Somos una fundación comprometida con el desarrollo social, promoviendo la inclusión y el bienestar a través de programas educativos, sociales y ambientales.
                </p>
                <div class="row mt-4">
                    <div class="col-md-6 mb-3">
                        <h4 class="h5 fw-bold text-dark">Misión</h4>
                        <p class="small text-muted">Contribuir al mejoramiento de la calidad de vida de las comunidades mediante acciones integrales.</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h4 class="h5 fw-bold text-dark">Visión</h4>
                        <p class="small text-muted">Ser una fundación líder reconocida por su impacto social y transparencia para el año 2030.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="img/banner2.jpeg" class="img-fluid rounded-4 shadow-lg animate__animated animate__fadeIn" alt="Nosotros">
            </div>
        </div>

       <div class="row text-center mt-5 pt-4 border-top">
    <div class="col-12 mb-4">
        <h2 class="display-6 fw-bold">Nuestros Valores</h2>
    </div>
    <?php 
    $valores = [
        ['titulo' => 'Inclusión', 'desc' => 'Valoramos la diversidad y el acceso para todos.', 'icon' => 'fa-solid fa-handshake', 'color' => '#0056b3'],
        ['titulo' => 'Solidaridad', 'desc' => 'Nos mueve el deseo de ayudar y apoyar a los demás.', 'icon' => 'fa-solid fa-hand-holding-heart', 'color' => '#e63946'],
        ['titulo' => 'Compromiso', 'desc' => 'Trabajamos con pasión por metas sostenibles.', 'icon' => 'fa-solid fa-check-to-slot', 'color' => '#43aa8b'],
        ['titulo' => 'Transparencia', 'desc' => 'Actuamos con honestidad en cada uno de nuestros procesos.', 'icon' => 'fa-solid fa-user-shield', 'color' => '#577590']
    ];
    foreach($valores as $v): ?>
    <div class="col-md-3 mb-4">
        <div class="p-3">
            <div class="mb-3">
                <i class="<?= $v['icon'] ?> display-4" style="color: <?= $v['color'] ?>;"></i>
            </div>
            <h5 class="fw-bold"><?= $v['titulo'] ?></h5>
            <p class="small text-muted"><?= $v['desc'] ?></p>
        </div>
    </div>
    <?php endforeach; ?>
</div>
</section>

<section id="programas" class="py-5 bg-light">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="display-6 fw-bold">Nuestros Programas</h2>
            <p class="text-muted">Iniciativas diseñadas para el crecimiento colectivo.</p>
        </div>
        <div class="row g-4">
            <?php 
            $progs = [
                ['titulo' => 'Educación y Formación', 'desc' => 'Becas y talleres para niños y jovenes.', 'img' => 'img/jovenes.png', 'color' => '#f9c74f'],
                ['titulo' => 'Apoyo Comunitario', 'desc' => 'Alimentos, salud y orientación a familias vulnerables.', 'img' => 'img/comunidad.jpeg', 'color' => '#90be6d'],
                ['titulo' => 'Proyectos Ambientales', 'desc' => 'Conservación del medio ambiente y Eco-educación.', 'img' => 'img/eco.png', 'color' => '#43aa8b'],
                ['titulo' => 'Desarrollo Social', 'desc' => 'Actividades para el desarrollo y bienestar de comunidades.', 'img' => 'img/banner1.jpeg', 'color' => '#577590']
            ];
            foreach($progs as $p): ?>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 card-hover overflow-hidden">
                    <img src="<?= $p['img'] ?>" class="card-img-top" alt="<?= $p['titulo'] ?>" style="height: 180px; object-fit: cover;">
                    <div class="card-body text-center p-4">
                        <div class="mb-2 mx-auto rounded-pill" style="width: 40px; height: 4px; background: <?= $p['color'] ?>;"></div>
                        <h5 class="fw-bold"><?= $p['titulo'] ?></h5>
                        <p class="small text-muted mb-0"><?= $p['desc'] ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

    <section id="contacto" class="py-5 bg-white">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="display-6 fw-bold">Contáctanos</h2>
                <div class="divider mx-auto my-3"></div>
                <p class="text-muted">Estamos aquí para escucharte. ¡Escríbenos!</p>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="p-5 rounded-4 shadow-sm bg-light">
                        <div class="row g-4">
                            
                        <div class="col-md-6 border-end">
                            <h4 class="fw-bold mb-4">Información de Contacto</h4>
                            
                            <div class="d-flex align-items-center mb-4">
                                <div class="me-3 text-primary" style="width: 40px; text-align: center;">
                                    <i class="fa-solid fa-location-dot fs-4"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">Ubicación</h6>
                                    <p class="text-muted small mb-0">Calle 113B # 64-68, Medellín, Colombia</p>
                                </div>
                            </div>

                            <div class="d-flex align-items-center mb-4">
                                <div class="me-3 text-primary" style="width: 40px; text-align: center;">
                                    <i class="fa-solid fa-envelope fs-4"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">Correo Electrónico</h6>
                                    <p class="text-muted small mb-0">contacto@fundacionallimar.org</p>
                                </div>
                            </div>

                            <div class="d-flex align-items-center mb-0">
                                <div class="me-3 text-primary" style="width: 40px; text-align: center;">
                                    <i class="fa-solid fa-phone fs-4"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">Teléfono</h6>
                                    <p class="text-muted small mb-0">+57 3045673816</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 ps-md-5">
                            <h4 class="fw-bold mb-4">Nuestras redes sociales</h4>
                            
                            <div class="d-flex align-items-center mb-4">
                                <div class="bg-white p-3 rounded-circle shadow-sm me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <img src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png" width="25" alt="Instagram">
                                </div>
                                <div>
                                    <p class="mb-0 small fw-bold text-muted">Instagram</p>
                                    <a href="https://instagram.com/allimarfundacion" target="_blank" class="text-decoration-none contact-link">@allimarfundacion</a>
                                </div>
                            </div>

                            <div class="d-flex align-items-center mb-0">
                                <div class="bg-white p-3 rounded-circle shadow-sm me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png" width="25" alt="WhatsApp">
                                </div>
                                <div>
                                    <p class="mb-0 small fw-bold text-muted">WhatsApp</p>
                                    <a href="https://wa.me/573107037220" target="_blank" class="text-decoration-none contact-link">+57 310 7037220</a>
                                </div>
                            </div>
                        </div>

                    </div> 
                </div> 
            </div>
        </div>
    </div>
</section>

<?php include 'includes/accessibility-tools.php'; ?>
<script src="js/accessibility.js"></script>
<?php include 'includes/footer.php'; ?>