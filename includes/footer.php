<!-- ================================ -->
<!-- FOOTER -->
<!-- ================================ -->
<footer class="bg-dark text-white-50 pt-5 pb-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #7c3aed 100%) !important;">
    <div class="container">
        <div class="row g-4 pb-4 border-bottom border-white-10">
            
            <!-- Brand -->
            <div class="col-md-3">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span style="font-size:2rem;">🎴</span>
                    <h5 class="text-white fw-bold mb-0 font-playfair"><?= SITE_NAME ?></h5>
                </div>
                <p class="small opacity-75">
                    Tunarahisisha uundaji wa kadi za matukio kwa kutumia teknolojia ya kisasa na sanaa ya ubunifu.
                </p>
                <div class="d-flex gap-2 mt-3">
                    <a href="#" class="text-white-50 hover:text-white transition" style="font-size:1.2rem;">
                        <i class="fab fa-facebook"></i>
                    </a>
                    <a href="#" class="text-white-50 hover:text-white transition" style="font-size:1.2rem;">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="text-white-50 hover:text-white transition" style="font-size:1.2rem;">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="text-white-50 hover:text-white transition" style="font-size:1.2rem;">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>
            
            <!-- Services -->
            <div class="col-6 col-md-2">
                <h6 class="text-white fw-bold mb-3">Huduma</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-underline">Kadi za Harusi</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-underline">Kadi za Graduation</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-underline">Birthday Invitations</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-underline">Corporate Events</a></li>
                </ul>
            </div>
            
            <!-- Company -->
            <div class="col-6 col-md-2">
                <h6 class="text-white fw-bold mb-3">Kampuni</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-underline">Kuhusu Sisi</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-underline">Timu Yetu</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-underline">Blog</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-underline">Wasiliana Nasi</a></li>
                </ul>
            </div>
            
            <!-- Support -->
            <div class="col-6 col-md-2">
                <h6 class="text-white fw-bold mb-3">Msaada</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-underline">Maswali ya Kawaida</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-underline">Sera ya Faragha</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-underline">Masharti ya Matumizi</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-underline">Mwongozo</a></li>
                </ul>
            </div>
            
            <!-- Contact -->
            <div class="col-md-3">
                <h6 class="text-white fw-bold mb-3">Wasiliana Nasi</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2">
                        <i class="fas fa-envelope me-2 opacity-75"></i>
                        <a href="mailto:info@smartcardtz.com" class="text-white-50 text-decoration-none">info@smartcardtz.com</a>
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-phone me-2 opacity-75"></i>
                        <span>+255 700 000 000</span>
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-map-marker-alt me-2 opacity-75"></i>
                        <span>Dar es Salaam, Tanzania</span>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Bottom Bar -->
        <div class="row pt-3 align-items-center">
            <div class="col-md-6 text-center text-md-start small opacity-75">
                &copy; <?= date('Y') ?> <?= SITE_NAME ?>. Haki zote zimehifadhiwa.
            </div>
            <div class="col-md-6 text-center text-md-end small opacity-75">
                <span class="me-3">Toleo 2.0</span>
                <span>Imetengenezwa kwa ❤️ Tanzania</span>
            </div>
        </div>
    </div>
</footer>

<!-- ================================ -->
<!-- SCRIPTS -->
<!-- ================================ -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>

<!-- Small custom styles for footer hover -->
<style>
    .hover-underline:hover {
        text-decoration: underline !important;
        color: #fff !important;
    }
    .hover-white:hover {
        color: #fff !important;
    }
    .border-white-10 {
        border-color: rgba(255, 255, 255, 0.1) !important;
    }
    .transition {
        transition: all 0.3s ease;
    }
</style>

</body>
</html>