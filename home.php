<?php
session_start();
include 'includes/header.php';
?>

<div class="row align-items-center pt-5 mb-5 text-center justify-content-center" style="min-height: 60vh;">
    <div class="col-lg-8 mb-5 mb-lg-0">
        <div class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2 rounded-pill mb-4 d-inline-block fw-bold" style="font-size: 0.85rem; letter-spacing: 1px; text-transform: uppercase;">
            <i class="ph-bold ph-buildings me-2"></i> Horizon Retail PLC
        </div>
        <h1 class="display-3 fw-bold mb-4" style="color: var(--text-main); letter-spacing: -1.5px; line-height: 1.1;">
            Smart Inventory Center of<br class="d-none d-md-block"><span style="background: linear-gradient(135deg, var(--primary-color), #ec4899); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent;">HORIZON RETAIL</span>
        </h1>
        <p class="lead text-muted mb-5 mx-auto" style="font-size: 1.25rem; line-height: 1.7; max-width: 600px;">
            Welcome to the unified management portal. Access real-time inventory, track national distribution, and manage orders through our high-availability cloud architecture.
        </p>
        
        <div class="d-flex flex-wrap gap-3 justify-content-center">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="/SmartInventory/index.php" class="btn-premium px-5 py-3 fs-6 d-inline-flex align-items-center gap-2 m-0 shadow-lg" style="border-radius: 12px;">
                    <i class="ph-bold ph-squares-four fs-5"></i> Open Dashboard
                </a>
            <?php else: ?>
                <a href="/SmartInventory/auth/login.php" class="btn-premium px-5 py-3 fs-6 d-inline-flex align-items-center gap-2 m-0 shadow-lg" style="border-radius: 12px;">
                    <i class="ph-bold ph-sign-in fs-5"></i> Sign In to System
                </a>
            <?php endif; ?>
            <a href="#features" class="btn text-muted fw-bold px-5 py-3 d-inline-flex align-items-center gap-2" style="background-color: transparent; border: 2px solid var(--border-color); border-radius: 12px; transition: all 0.2s;" onmouseover="this.style.borderColor='var(--text-muted)'; this.style.color='var(--text-main)'" onmouseout="this.style.borderColor='var(--border-color)'; this.style.color=''">
                <i class="ph-bold ph-compass fs-5"></i> Explore Features
            </a>
        </div>
        
        <div class="mt-5 pt-5 border-top d-flex justify-content-center gap-5">
            <div>
                <h3 class="fw-bold text-dark m-0">99.9%</h3>
                <span class="text-muted" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px;">Uptime</span>
            </div>
            <div>
                <h3 class="fw-bold text-dark m-0">Zero</h3>
                <span class="text-muted" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px;">Data Loss</span>
            </div>
            <div>
                <h3 class="fw-bold text-dark m-0">Live</h3>
                <span class="text-muted" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px;">Insights</span>
            </div>
        </div>
    </div>
</div>

<div class="row pt-5 mt-5 border-top" id="features">
    <div class="col-12 text-center mb-5">
        <h2 class="fw-bold mb-3" style="letter-spacing: -0.5px;">Core Operational Management</h2>
        <p class="text-muted mx-auto" style="max-width: 600px; font-size: 1.1rem;">A complete toolset designed specifically for Horizon Retail supply chain. Our system ensures data integrity and synchronization.</p>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="premium-card p-4 h-100 text-center border-0 bg-white" style="transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'">
            <div class="d-inline-flex bg-primary bg-opacity-10 text-primary p-4 rounded-circle mb-4">
                <i class="ph-fill ph-package fs-1"></i>
            </div>
            <h4 class="fw-bold mb-3">Product Catalog</h4>
            <p class="text-muted" style="line-height: 1.6;">Manage your entire stock database with intuitive controls, low stock warnings, and instant sorting parameters.</p>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="premium-card p-4 h-100 text-center border-0 bg-white" style="transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'">
            <div class="d-inline-flex text-white p-4 rounded-circle mb-4 shadow" style="background: linear-gradient(135deg, #10B981, #059669);">
                <i class="ph-fill ph-receipt fs-1"></i>
            </div>
            <h4 class="fw-bold mb-3">Automated Orders</h4>
            <p class="text-muted" style="line-height: 1.6;">Process customer orders rapidly. Watch stock deduct automatically and block orders preventing massive stockouts.</p>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="premium-card p-4 h-100 text-center border-0 bg-white" style="transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'">
            <div class="d-inline-flex text-white p-4 rounded-circle mb-4 shadow" style="background: linear-gradient(135deg, #0f172a, #334155);">
                <i class="ph-fill ph-chart-bar fs-1"></i>
            </div>
            <h4 class="fw-bold mb-3">Python Analytics</h4>
            <p class="text-muted" style="line-height: 1.6;">Generate professional accounting reports powered by robust Python backend parsing securely displayed on demand.</p>
        </div>
    </div>
</div>

<div class="row pt-5 pb-4 mt-4 border-top">
    <div class="col-12">
        <div class="premium-card bg-dark text-white p-5 border-0 text-center" style="border-radius: 24px; background: linear-gradient(135deg, #0f172a, #1e293b);">
            <h2 class="fw-bold mb-3">Access the Horizon Operations Portal</h2>
            <p class="text-muted mb-4 mx-auto" style="max-width: 600px; font-size: 1.1rem; color: #cbd5e1 !important;">Transitioning our legacy Colombo head office infrastructure to high-availability cloud architecture for seamless inventory and order management across Sri Lanka.</p>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="/SmartInventory/index.php" class="btn-premium px-5 py-3 fs-5 d-inline-flex align-items-center gap-2 m-0 bg-white shadow-lg" style="color: var(--primary-color); border-radius: 12px; background: white !important;">
                    <i class="ph-bold ph-squares-four"></i> Open Dashboard
                </a>
            <?php else: ?>
                <a href="/SmartInventory/auth/login.php" class="btn-premium px-5 py-3 fs-5 d-inline-flex align-items-center gap-2 m-0 bg-white shadow-lg" style="color: var(--primary-color); border-radius: 12px; background: white !important;">
                    <i class="ph-bold ph-sign-in"></i> Sign In to System
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-15px); }
    100% { transform: translateY(0px); }
}
/* Quick override for the button inside the dark banner */
.btn-premium.bg-white:hover {
    background-color: #f8fafc !important;
    color: var(--primary-hover) !important;
}
</style>

<?php include 'includes/footer.php'; ?>
