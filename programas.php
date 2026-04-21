<?php include 'includes/header.php'; ?>
<?php include 'includes/accessibility-tools.php'; ?> 

<main class="pt-5 mt-4">
    <section class="py-5 bg-white">
        <div class="container py-5">
            <div class="text-center mb-5 animate__animated animate__fadeIn">
                <h2 class="display-6 fw-bold">Nuestros Programas</h2>
                <div class="divider mx-auto my-3" style="width: 60px; height: 3px; background-color: var(--primary-color);"></div>
                <p class="text-muted lead">Iniciativas diseñadas para el crecimiento colectivo y el bienestar social.</p>
            </div>

            <div class="row g-4">
                <?php 
                $progs = [
                    [
                        'titulo' => 'Educación y Formación', 
                        'desc' => 'Becas y talleres para niños y jóvenes enfocados en el futuro.', 
                        'img' => 'img/jovenes.png', 
                        'color' => '#f9c74f'
                    ],
                    [
                        'titulo' => 'Apoyo Comunitario', 
                        'desc' => 'Alimentos, salud y orientación integral a familias vulnerables.', 
                        'img' => 'img/comunidad.jpeg', 
                        'color' => '#90be6d'
                    ],
                    [
                        'titulo' => 'Proyectos Ambientales', 
                        'desc' => 'Conservación del medio ambiente y programas de Eco-educación.', 
                        'img' => 'img/eco.png', 
                        'color' => '#43aa8b'
                    ],
                    [
                        'titulo' => 'Desarrollo Social', 
                        'desc' => 'Actividades estratégicas para el desarrollo y bienestar de comunidades.', 
                        'img' => 'img/banner1.jpeg', 
                        'color' => '#577590'
                    ]
                ];
                
                foreach($progs as $p): ?>
                <div class="col-md-3 animate__animated animate__fadeInUp">
                    <div class="card border-0 shadow-sm h-100 card-hover overflow-hidden rounded-4">
                        <div class="overflow-hidden">
                            <img src="<?= $p['img'] ?>" class="card-img-top" alt="<?= $p['titulo'] ?>" style="height: 200px; object-fit: cover; transition: transform 0.5s;">
                        </div>
                        <div class="card-body text-center p-4">
                            <div class="mb-3 mx-auto rounded-pill" style="width: 50px; height: 5px; background: <?= $p['color'] ?>;"></div>
                            <h5 class="fw-bold mb-3"><?= $p['titulo'] ?></h5>
                            <p class="small text-muted mb-0"><?= $p['desc'] ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<script src="js/accessibility.js"></script>
<?php include 'includes/footer.php'; ?>