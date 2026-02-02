<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - MediCare EHR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root { --teal: #00a896; --navy: #022c22; }
        body { font-family: 'Inter', sans-serif; height: 100vh; overflow: hidden; background: #fff; }
        
        /* IMAGEN LATERAL (Registro - Imagen diferente) */
        .bg-image-reg {
            background: url('https://images.unsplash.com/photo-1631815589968-fdb09a223b1e?auto=format&fit=crop&w=1000&q=80') center/cover no-repeat;
            position: relative;
        }
        .bg-overlay {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(to bottom, rgba(2, 44, 34, 0.85), rgba(0, 168, 150, 0.5));
        }
        .reg-section { display: flex; align-items: center; justify-content: center; background: white; }
        .reg-box { width: 100%; max-width: 450px; padding: 40px; }
        .btn-teal { background: var(--teal); color: white; border: none; padding: 12px; font-weight: 600; transition: 0.3s; }
        .btn-teal:hover { background: var(--navy); color: white; }
        .form-control { padding: 12px; background: #f8f9fa; }
    </style>
</head>
<body>
    <div class="container-fluid h-100 p-0">
        <div class="row g-0 h-100">
             <div class="col-lg-6 d-none d-lg-block bg-image-reg">
                <div class="bg-overlay"></div>
                <div class="position-relative h-100 d-flex flex-column justify-content-center p-5 text-white" style="z-index: 2;">
                    <h2 class="display-5 fw-bold mb-3">Join Our Network.</h2>
                    <p class="lead text-white-50">Experience the future of patient-centered care management.</p>
                </div>
            </div>

            <div class="col-lg-6 reg-section">
                <div class="reg-box">
                    <div class="mb-4">
                        <h3 class="fw-bold" style="color: var(--navy);">Create Patient Account</h3>
                        <p class="text-muted">Fill in your details to get started.</p>
                    </div>
            
                    <?php if(isset($_GET['error'])): ?>
                        <div class="alert alert-danger small p-2 text-center"><i class="bi bi-exclamation-circle me-1"></i> <?php echo $_GET['error']; ?></div>
                    <?php endif; ?>

                    <form action="../logic/auth_register.php" method="POST">
                        <div class="row g-2 mb-3">
                            <div class="col"><input type="text" name="fname" class="form-control" placeholder="First Name" required></div>
                            <div class="col"><input type="text" name="lname" class="form-control" placeholder="Last Name" required></div>
                        </div>
                        <div class="mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                        </div>
                        <div class="mb-4">
                            <input type="password" name="pass" class="form-control" placeholder="Password (Min. 6 chars)" required>
                        </div>
                        <button class="btn btn-teal w-100 rounded-pill">REGISTER ACCOUNT <i class="bi bi-arrow-right-short"></i></button>
                    </form>
                    <div class="text-center mt-4">
                        <p class="small text-muted">Already have an account? <a href="login.php" class="text-decoration-none fw-bold" style="color: var(--teal);">Login here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>