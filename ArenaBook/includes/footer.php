<?php
/**
 * =============================================================
 * ArenaBook - Footer Component
 * =============================================================
 * File    : includes/footer.php
 * Desc    : Komponen bagian bawah (footer) dan penutup HTML
 * =============================================================
 */
?>
    <!-- Footer Section -->
    <footer class="bg-dark text-white pt-5 pb-4 mt-auto">
        <div class="container text-center text-md-start">
            <div class="row text-center text-md-start">
                
                <!-- About Us -->
                <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-3">
                    <h5 class="text-uppercase mb-4 fw-bold text-success">
                        <i class="fas fa-futbol me-2"></i>ArenaBook
                    </h5>
                    <p class="text-secondary">
                        ArenaBook adalah platform booking lapangan olahraga yang membantu masyarakat Kabupaten Gowa dan Kota Makassar menemukan serta memesan lapangan futsal dengan mudah, cepat, dan terpercaya.
                    </p>
                </div>

                <!-- Quick Links -->
                <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mt-3">
                    <h5 class="text-uppercase mb-4 fw-bold">Menu</h5>
                    <p><a href="<?= BASE_URL ?>/index.php" class="text-secondary text-decoration-none hover-success">Home</a></p>
                    <p><a href="<?= BASE_URL ?>/arena.php" class="text-secondary text-decoration-none hover-success">Daftar Arena</a></p>
                    <p><a href="<?= BASE_URL ?>/auth/login.php" class="text-secondary text-decoration-none hover-success">Login</a></p>
                    <p><a href="<?= BASE_URL ?>/auth/register.php" class="text-secondary text-decoration-none hover-success">Register</a></p>
                </div>

                <!-- Contact -->
                <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mt-3">
                    <h5 class="text-uppercase mb-4 fw-bold">Kontak Kami</h5>
                    <p class="text-secondary"><i class="fas fa-home me-3"></i> Kabupaten Gowa, Sulawesi Selatan</p>
                    <p class="text-secondary"><i class="fas fa-envelope me-3"></i> admin@arenabook.my.id</p>
                    <p class="text-secondary"><i class="fas fa-phone me-3"></i> +62 812 3456 7890</p>
                </div>
            </div>
            
            <hr class="mb-4 border-secondary">
            
            <!-- Copyright & Social -->
            <div class="row align-items-center">
                <div class="col-md-7 col-lg-8">
                    <p class="text-secondary mb-0">
                        Copyright © <?= date('Y') ?> All rights reserved by:
                        <a href="<?= BASE_URL ?>/index.php" class="text-decoration-none text-success fw-bold">ArenaBook</a>
                    </p>
                </div>
                <div class="col-md-5 col-lg-4">
                    <div class="text-center text-md-end mt-3 mt-md-0">
                        <ul class="list-unstyled list-inline mb-0">
                            <li class="list-inline-item">
                                <a href="#" class="btn-floating btn-sm text-secondary hover-success" style="font-size: 20px;"><i class="fab fa-facebook"></i></a>
                            </li>
                            <li class="list-inline-item">
                                <a href="#" class="btn-floating btn-sm text-secondary hover-success" style="font-size: 20px;"><i class="fab fa-twitter"></i></a>
                            </li>
                            <li class="list-inline-item">
                                <a href="#" class="btn-floating btn-sm text-secondary hover-success" style="font-size: 20px;"><i class="fab fa-instagram"></i></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- CSS untuk Hover Effects (Bisa dipindah ke file CSS terpisah nantinya) -->
    <style>
        .hover-success:hover {
            color: #198754 !important; /* Bootstrap success color */
            transition: color 0.3s ease-in-out;
        }
    </style>

    <!-- Bootstrap 5 JS Bundle (Termasuk Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    
</body>
</html>
