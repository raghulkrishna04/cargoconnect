<!-- Hero Section -->
<div class="hero-section" style="
    background: linear-gradient(rgba(155, 89, 182, 0.9), rgba(52, 152, 219, 0.9));
    color: white;
    padding: 60px 0;
    text-align: center;
">
    <div class="container">
        <h1 class="display-5 fw-bold mb-3">Create Your Account</h1>
        <p class="lead">Join India's largest freight marketplace</p>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Account Type Selection -->
            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">
                    <h5 class="text-primary mb-4">Select Account Type</h5>
                    <div class="row text-center">
                        <div class="col-md-4 mb-3">
                            <div class="account-type-card p-4 rounded" data-type="shipper">
                                <i class="fas fa-building fa-3x text-primary mb-3"></i>
                                <h5>Shipper</h5>
                                <p class="small text-muted">I want to ship goods</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="account-type-card p-4 rounded" data-type="transporter">
                                <i class="fas fa-truck fa-3x text-success mb-3"></i>
                                <h5>Transporter</h5>
                                <p class="small text-muted">I own transport vehicles</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="account-type-card p-4 rounded" data-type="driver">
                                <i class="fas fa-user-tie fa-3x text-warning mb-3"></i>
                                <h5>Driver</h5>
                                <p class="small text-muted">I drive transport vehicles</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Registration Form -->
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h4 class="text-primary mb-4">Registration Form</h4>
                    <form id="registrationForm">
                        <input type="hidden" id="accountType" name="account_type" value="shipper">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address *</label>
                                <input type="email" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number *</label>
                                <input type="tel" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Company Name</label>
                                <input type="text" class="form-control">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password *</label>
                                <input type="password" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirm Password *</label>
                                <input type="password" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" rows="2"></textarea>
                        </div>
                        
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" required>
                                <label class="form-check-label">
                                    I agree to the <a href="#" class="text-decoration-none">Terms & Conditions</a> and <a href="#" class="text-decoration-none">Privacy Policy</a>
                                </label>
                            </div>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-custom btn-lg">
                                <i class="fas fa-user-plus me-2"></i> Create Account
                            </button>
                        </div>
                        
                        <div class="text-center mt-3">
                            <p class="text-muted">
                                Already have an account? 
                                <a href="index.php?page=login" class="text-decoration-none">Login here</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Account type selection
document.querySelectorAll('.account-type-card').forEach(card => {
    card.addEventListener('click', function() {
        // Remove active class from all cards
        document.querySelectorAll('.account-type-card').forEach(c => {
            c.classList.remove('active');
        });
        
        // Add active class to clicked card
        this.classList.add('active');
        
        // Set the account type value
        const type = this.getAttribute('data-type');
        document.getElementById('accountType').value = type;
    });
});

// Form submission
document.getElementById('registrationForm').addEventListener('submit', function(e) {
    e.preventDefault();
    alert('Account created successfully! Redirecting to dashboard...');
    // In real application, you would submit to server
    window.location.href = 'index.php?page=dashboard';
});
</script>

<style>
.account-type-card {
    cursor: pointer;
    border: 2px solid transparent;
    transition: all 0.3s;
}

.account-type-card:hover {
    border-color: #3498db;
    background-color: rgba(52, 152, 219, 0.1);
}

.account-type-card.active {
    border-color: #3498db;
    background-color: rgba(52, 152, 219, 0.1);
}
</style>