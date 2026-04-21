<?php include 'includes/header.php'; ?>
<?php include 'includes/accessibility-tools.php'; ?>

<main class="pt-5 mt-4">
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
</main>

<script src="js/accessibility.js"></script>
<?php include 'includes/footer.php'; ?>