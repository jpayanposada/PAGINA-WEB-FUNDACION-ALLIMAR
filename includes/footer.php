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


</body>
</html>