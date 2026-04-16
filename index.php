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
                <h3 class="fw-bold">Nuestros Valores</h3>
            </div>
            <?php 
            $valores = [
                ['titulo' => 'Inclusión', 'desc' => 'Valoramos la diversidad y el acceso para todos.', 'icon' => '🤝'],
                ['titulo' => 'Solidaridad', 'desc' => 'Nos mueve el deseo de ayudar y apoyar a los demás.', 'icon' => '❤️'],
                ['titulo' => 'Compromiso', 'desc' => 'Trabajamos con pasión por metas sostenibles.', 'icon' => '✅'],
                ['titulo' => 'Transparencia', 'desc' => 'Actuamos con honestidad en cada uno de nuestros procesos.', 'icon' => '🛡️']
            ];
            foreach($valores as $v): ?>
            <div class="col-md-3 mb-4">
                <div class="p-3">
                    <div class="fs-1 mb-2"><?= $v['icon'] ?></div>
                    <h5 class="fw-bold"><?= $v['titulo'] ?></h5>
                    <p class="small text-muted"><?= $v['desc'] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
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

<?php include 'includes/footer.php'; ?>