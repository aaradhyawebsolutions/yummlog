<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            
            <!-- About YummLog -->
            <div class="col-md-4">
                <h3 class="text-white">YummLog</h3>
                <p>Where mortals leave their feelings.</p>
                <div class="social">
                    <a href="https://www.instagram.com/yummlog_wall" aria-label="Instagram" target="_blank" rel="noopener"><i class="bi bi-instagram"></i></a>
                    <a href="https://www.facebook.com/profile.php?id=61597726597681" aria-label="Facebook" target="_blank" rel="noopener"><i class="bi bi-facebook"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-md-4">
                <h3 class="text-white h5">Quick links</h3>
                <ul class="list-unstyled">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ url('/#wall') }}">Wall</a></li>
                    <li><a href="{{ route('register') }}">Register</a></li>
                    <li><a href="{{ route('login') }}">Login</a></li>
                    <li><a href="{{ route('terms') }}">Terms and Conditions</a></li>
                    <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                </ul>
            </div>

            <!-- Contact Details -->
            <div class="col-md-4">
                <h3 class="text-white h5">Contact</h3>
                <ul class="list-unstyled">
                    <li><i class="bi bi-envelope"></i><a href="mailto:contact@yummlog.com"> contact@yummlog.com</a></li>
                    <li><i class="bi bi-geo-alt"></i> Mumbai, India</li>
                </ul>
            </div>
        </div>
        
        <hr>
        <p class="text-center small m-0">&copy; {{ date('Y') }} YummLog. All rights reserved.</p>
    </div>
</footer>