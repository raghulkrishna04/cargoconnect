<!-- Hero Section -->
<div class="hero-section" style="
    background: linear-gradient(rgba(231, 76, 60, 0.9), rgba(243, 156, 18, 0.9));
    color: white;
    padding: 60px 0;
    text-align: center;
">
    <div class="container">
        <h1 class="display-5 fw-bold mb-3">Welcome Back</h1>
        <p class="lead">Login to your Cargo Connect account</p>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body p-5">
                    <h3 class="text-center mb-4">Login to Your Account</h3>
                    
                    <!-- Login Form -->
                    <form id="loginForm">
                        <div class="mb-4">
                            <label class="form-label">Email Address *</label>
                            <input type="email" class="form-control" placeholder="Enter your email" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">Password *</label>
                            <input type="password" class="form-control" placeholder="Enter your password" required>
                            <div class="text-end mt-2">
                                <a href="#" class="text-decoration-none small">Forgot Password?</a>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox">
                                <label class="form-check-label">Remember me</label>
                            </div>
                        </div>
                        
                        <div class="d-grid mb-4">
                            <button type="submit" class="btn btn-custom btn-lg">
                                <i class="fas fa-sign-in-alt me-2"></i> Login
                            </button>
                        </div>
                        
                        <div class="text-center mb-4">
                            <p class="text-muted">Or login with</p>
                            <div class="d-flex justify-content-center gap-3">
                                <button type="button" class="btn btn-outline-primary">
                                    <i class="fab fa-google"></i> Google
                                </button>
                                <button type="button" class="btn btn-outline-dark">
                                    <i class="fab fa-microsoft"></i> Microsoft
                                </button>
                            </div>
                        </div>
                        
                        <div class="text-center">
                            <p class="text-muted mb-0">
                                Don't have an account? 
                                <a href="index.php?page=register" class="text-decoration-none fw-bold">Sign up here</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Demo Credentials -->
            <div class="card shadow-sm mt-4">
                <div class="card-body">
                    <h6 class="text-primary"><i class="fas fa-info-circle me-2"></i> Demo Credentials</h6>
                    <p class="small text-muted mb-2">Use these for testing:</p>
                    <p class="small mb-1"><strong>Email:</strong> demo@cargoconnect.com</p>
                    <p class="small mb-0"><strong>Password:</strong> demo123</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const email = this.querySelector('input[type="email"]').value;
    const password = this.querySelector('input[type="password"]').value;
    
    // Demo login logic
    if ((email === 'demo@cargoconnect.com' && password === 'demo123') || 
        (email && password.length >= 3)) {
        
        // In real app, you would make AJAX request to server
        // For demo, we'll simulate login
        alert('Login successful! Redirecting to dashboard...');
        window.location.href = 'index.php?page=dashboard';
    } else {
        alert('Invalid credentials. Try: demo@cargoconnect.com / demo123');
    }
});
</script>

<style>
.form-control:focus {
    border-color: #3498db;
    box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
}
</style>