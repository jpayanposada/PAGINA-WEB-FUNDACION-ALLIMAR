<?php include 'includes/header.php'; ?>
<?php include 'includes/accessibility-tools.php'; ?>

<main class="pt-5 mt-4">
<section class="py-5 bg-light">
    <div class="container py-5">
<div class="text-center mb-5 animate__animated animate__fadeIn">
                <h2 class="display-6 fw-bold">Hablemos</h2>
                <div class="divider mx-auto my-3" style="width: 60px; height: 3px; background-color: var(--primary-color);"></div>
                <p class="text-muted lead">Estamos aquí para escucharte y trabajar juntos por la comunidad.</p><br><br>
        <div class="row justify-content-center g-5">
            <div class="col-md-4">
                <h2 class="fw-bold mb-4">Nuestras redes sociales</h2>
                <p class="text-muted"></p>
                
                <div class="mt-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-white p-3 rounded-circle shadow-sm me-3">
                            <img src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png" width="25" alt="Instagram">
                        </div>
                        <div>
                            <p class="mb-0 small fw-bold text-muted">Instagram</p>
                            <a href="https://instagram.com/allimarfundacion" target="_blank" class="text-decoration-none contact-link">@allimarfundacion</a>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-white p-3 rounded-circle shadow-sm me-3">
                            <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png" width="25" alt="WhatsApp">
                        </div>
                        <div>
                            <p class="mb-0 small fw-bold text-muted">WhatsApp</p>
                            <a href="https://wa.me/573107037220" target="_blank" class="text-decoration-none contact-link">+57 310 7037220</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card border-0 shadow-lg p-5 rounded-4 animate__animated animate__fadeInRight">
                    <form action="controller/contactoController.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Nombre</label>
                            <input type="text" name="nombre" class="form-control border-0 bg-light p-3" placeholder="Tu nombre..." required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Correo</label>
                            <input type="email" name="email" class="form-control border-0 bg-light p-3" placeholder="email@ejemplo.com" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted">Mensaje</label>
                            <textarea name="mensaje" class="form-control border-0 bg-light p-3" rows="4" placeholder="¿En qué podemos colaborar?"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-pill shadow">Enviar Mensaje</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
</main>

<script src="js/accessibility.js"></script>
<?php include 'includes/footer.php'; ?>