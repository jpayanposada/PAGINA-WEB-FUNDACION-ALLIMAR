<footer class="text-white">
     <div class="footer-bottom">
                <div class="container text-center"> 
            <p class="mb-0" style="color: #ADB3B9;">
                Made By <a class="eagle-link-footer" href="https://agenciaeaglesoftware.com/" target="_blank">Eagle Software</a> 
                &copy; Copyright <?php echo date("Y"); ?> for 
                <span class="text-white"><b>FUNDACIÓN ALLIMAR</b></span>
            </p>
        </div>
    </div>
</footer>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    let lastScrollTop = 0;
    const nav = document.getElementById('mainNav');

    window.addEventListener("scroll", function() {
        let scrollTop = window.pageYOffset || document.documentElement.scrollTop;

        if (scrollTop > 50) {
            nav.classList.add("navbar-scrolled");
            nav.classList.remove("navbar-transparent");
        } else {
            nav.classList.add("navbar-transparent");
            nav.classList.remove("navbar-scrolled");
        }

        if (scrollTop > lastScrollTop && scrollTop > 100) {
            nav.classList.add("nav-hidden");
        } else {
            nav.classList.remove("nav-hidden");
        }
        
        lastScrollTop = scrollTop <= 0 ? 0 : scrollTop; 
    }, false);
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.querySelector('.accessibility-toggle');
    const menu = document.querySelector('.accessibility-menu');

    // 1. Función para abrir y cerrar el menú
    toggleBtn.addEventListener('click', function() {
        // Si el menú está oculto, lo mostramos; si no, lo ocultamos
        if (menu.style.display === 'block') {
            menu.style.display = 'none';
        } else {
            menu.style.display = 'block';
        }
    });

    // 2. Lógica para el botón de Dislexia (que es el que te pidió el jefe)
    const dyslexicBtn = document.getElementById('toggleDyslexicFont');
    dyslexicBtn.addEventListener('click', function() {
        document.body.classList.toggle('dyslexia-mode');
        
        // Guardamos la preferencia para que no se borre al recargar
        if (document.body.classList.contains('dyslexia-mode')) {
            localStorage.setItem('dyslexia', 'on');
        } else {
            localStorage.setItem('dyslexia', 'off');
        }
    });

    // 3. Lógica para el botón de Contraste
    const contrastBtn = document.getElementById('toggleContrast');
    contrastBtn.addEventListener('click', function() {
        document.body.classList.toggle('high-contrast');
    });

    // 4. Lógica para el tamaño de letra
    let fontSize = 100;
    document.getElementById('increaseFontSize').addEventListener('click', function() {
        fontSize += 10;
        document.body.style.fontSize = fontSize + '%';
    });

    document.getElementById('decreaseFontSize').addEventListener('click', function() {
        fontSize -= 10;
        document.body.style.fontSize = fontSize + '%';
    });
});
</script>

</body>
</html>