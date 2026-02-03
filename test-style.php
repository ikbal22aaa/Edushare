<?php
require_once 'config/config.php';

echo "<!DOCTYPE html>";
echo "<html lang='fr'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
echo "<title>Test Style - EduShare</title>";

// Debug info
echo "<!-- Debug Info -->";
echo "<!-- BASE_URL: " . BASE_URL . " -->";
echo "<!-- ASSETS_URL: " . ASSETS_URL . " -->";
echo "<!-- CSS Path: " . ASSETS_URL . "css/style.css -->";

// Google Fonts
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Custom CSS -->
<link rel="stylesheet" href="<?php echo ASSETS_URL; ?>css/style.css">

<style>
    .debug-info {
        background: #f8f9fa;
        border: 2px solid #dee2e6;
        border-radius: 8px;
        padding: 1rem;
        margin: 1rem 0;
        font-family: monospace;
    }
</style>
</head>
<body>

<div class="container py-5">
    <h1 class="text-gradient mb-4">🎨 Style Test Page</h1>
    
    <div class="debug-info">
        <h5>Debug Information:</h5>
        <p><strong>BASE_URL:</strong> <?php echo BASE_URL; ?></p>
        <p><strong>ASSETS_URL:</strong> <?php echo ASSETS_URL; ?></p>
        <p><strong>CSS Path:</strong> <?php echo ASSETS_URL; ?>css/style.css</p>
        <p><strong>Expected CSS File:</strong> <?php echo file_exists('assets/css/style.css') ? '✅ EXISTS' : '❌ NOT FOUND'; ?></p>
    </div>

    <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i>
        If you see beautiful gradients and styles below, the CSS is working!
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card stat-card primary hover-shadow glow-on-hover">
                <div class="card-body text-center">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h5>Gradient Card</h5>
                    <p>If this has a colored left border and lifts on hover, CSS is working!</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card hover-shadow fade-in">
                <div class="card-body text-center">
                    <i class="fas fa-paint-brush fa-3x mb-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
                    <h5>Animated Card</h5>
                    <p>Should have fade-in animation</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <button class="btn btn-primary btn-lg w-100 ripple shine-effect">
                <i class="fas fa-rocket me-2"></i>
                Test Button
            </button>
            <p class="text-center mt-2 small text-muted">Should have ripple and shine effects</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h3 class="text-gradient mb-3">Gradient Text</h3>
            <p>If the title above has a purple gradient, the styles are loaded!</p>
            
            <div class="d-flex gap-3 mt-3">
                <button class="btn btn-primary ripple">Primary</button>
                <button class="btn btn-outline-primary">Outline</button>
                <span class="badge bg-primary">Badge</span>
                <span class="badge bg-success">Success</span>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="index.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Home
        </a>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<!-- Custom JS -->
<script src="<?php echo ASSETS_URL; ?>js/main.js"></script>

</body>
</html>






