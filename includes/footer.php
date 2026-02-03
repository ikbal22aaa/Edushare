    <!-- Footer -->
    <footer class="footer">
        <div class="container py-5">
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 class="fw-bold mb-3 text-white">
                        <i class="fas fa-graduation-cap me-2 text-gradient"></i>
                        EduShare
                    </h5>
                    <p class="text-muted mb-4">
                        Plateforme collaborative de partage de ressources éducatives pour la communauté universitaire algérienne.
                    </p>
                    <div class="social-links d-flex gap-3">
                        <a href="#" class="btn btn-sm btn-outline-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" class="btn btn-sm btn-outline-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="btn btn-sm btn-outline-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fab fa-linkedin"></i>
                        </a>
                        <a href="#" class="btn btn-sm btn-outline-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
                
                <div class="col-md-2 mb-4 mb-md-0">
                    <h6 class="fw-bold mb-3 text-white">Navigation</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="<?php echo BASE_URL; ?>index.php" class="d-inline-flex align-items-center">
                                <i class="fas fa-chevron-right me-2" style="font-size: 0.7rem;"></i>
                                Accueil
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo BASE_URL; ?>ressources.php" class="d-inline-flex align-items-center">
                                <i class="fas fa-chevron-right me-2" style="font-size: 0.7rem;"></i>
                                Ressources
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo BASE_URL; ?>about.php" class="d-inline-flex align-items-center">
                                <i class="fas fa-chevron-right me-2" style="font-size: 0.7rem;"></i>
                                À propos
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo BASE_URL; ?>contact.php" class="d-inline-flex align-items-center">
                                <i class="fas fa-chevron-right me-2" style="font-size: 0.7rem;"></i>
                                Contact
                            </a>
                        </li>
                    </ul>
                </div>
                
                <div class="col-md-3 mb-4 mb-md-0">
                    <h6 class="fw-bold mb-3 text-white">Catégories</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="#" class="d-inline-flex align-items-center">
                                <i class="fas fa-chevron-right me-2" style="font-size: 0.7rem;"></i>
                                Sciences Exactes
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="#" class="d-inline-flex align-items-center">
                                <i class="fas fa-chevron-right me-2" style="font-size: 0.7rem;"></i>
                                Informatique
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="#" class="d-inline-flex align-items-center">
                                <i class="fas fa-chevron-right me-2" style="font-size: 0.7rem;"></i>
                                Sciences Humaines
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="#" class="d-inline-flex align-items-center">
                                <i class="fas fa-chevron-right me-2" style="font-size: 0.7rem;"></i>
                                Langues
                            </a>
                        </li>
                    </ul>
                </div>
                
                <div class="col-md-3">
                    <h6 class="fw-bold mb-3 text-white">Contact</h6>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-map-marker-alt mt-1 me-3 text-primary"></i>
                                <div>
                                    <div>Université Djillali Liabès</div>
                                    <div>Sidi Bel Abbès, Algérie</div>
                                </div>
                            </div>
                        </li>
                        <li class="mb-2">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-envelope me-3 text-primary"></i>
                                <a href="mailto:contact@edushare.dz">contact@edushare.dz</a>
                            </div>
                        </li>
                        <li class="mb-2">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-phone me-3 text-primary"></i>
                                <span>+213 XX XX XX XX</span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            
            <hr class="my-4 opacity-25">
            
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <p class="mb-0">
                        <i class="far fa-copyright me-1"></i>
                        <?php echo date('Y'); ?> EduShare. Tous droits réservés.
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0">
                        <i class="fas fa-code me-2 text-primary"></i>
                        Développé avec <i class="fas fa-heart text-danger mx-1"></i> par NEHARI Mohamed & NAIMI Ikbal Salah Eddine
                    </p>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Back to Top Button -->
    <button class="back-to-top" title="Retour en haut">
        <i class="fas fa-arrow-up"></i>
    </button>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    
    <!-- Custom JS -->
    <script src="<?php echo ASSETS_URL; ?>js/main.js"></script>
    
</body>
</html>

