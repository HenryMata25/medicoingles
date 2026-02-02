<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MediCare EHR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root { --teal: #00a896; --navy: #022c22; }
        body { font-family: 'Inter', sans-serif; height: 100vh; overflow: hidden; }
        
        /* IMAGEN LATERAL (Login) */
        .bg-image-login {
            background: url('https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1000&q=80') center/cover no-repeat;
            position: relative;
        }
        /* Capa oscura sobre la imagen para que el texto resalte */
        .bg-overlay {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(to bottom, rgba(2, 44, 34, 0.8), rgba(0, 168, 150, 0.6));
        }
        
        .login-section { display: flex; align-items: center; justify-content: center; background: white; }
        .login-box { width: 100%; max-width: 420px; padding: 40px; }
        .logo-text { font-size: 1.8rem; font-weight: 700; color: var(--navy); }
        .btn-teal { background: var(--teal); color: white; border: none; padding: 12px; font-weight: 600; transition: 0.3s; }
        .btn-teal:hover { background: var(--navy); color: white; }
    </style>
</head>
<body>
    <div class="container-fluid h-100 p-0">
        <div class="row g-0 h-100">
            <div class="col-lg-7 d-none d-lg-block bg-image-login">
                <div class="bg-overlay"></div>
                <div class="position-relative h-100 d-flex flex-column justify-content-center p-5 text-white" style="z-index: 2;">
                    <h1 class="display-4 fw-bold"><i class="bi bi-heart-pulse-fill me-2"></i>MediCare EHR.</h1>
                    <p class="lead">Advanced Electronic Health Records System.</p>
                </div>
            </div>

            <div class="col-lg-5 login-section animate__animated animate__fadeInRight">
                <div class="login-box">
                    <div class="d-lg-none mb-4 text-center">
                        <h2 class="logo-text text-teal"><i class="bi bi-heart-pulse-fill"></i> MediCare</h2>
                    </div>

                    <h3 class="fw-bold mb-2" style="color: var(--navy);">Welcome Back</h3>
                    <p class="text-muted mb-4">Secure portal access for patients.</p>

                    <?php if(isset($_GET['success'])): ?>
                        <div class="alert alert-success small p-2 text-center"><i class="bi bi-check-circle me-1"></i> <?php echo $_GET['success']; ?></div>
                    <?php endif; ?>
                    <?php if(isset($_GET['error'])): ?>
                        <div class="alert alert-danger small p-2 text-center"><i class="bi bi-exclamation-circle me-1"></i> <?php echo $_GET['error']; ?></div>
                    <?php endif; ?>

                    <form action="../logic/auth_login.php" method="POST">
                        <div class="mb-3 input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                            <input type="email" name="email" class="form-control bg-light border-start-0 ps-0" placeholder="Email Address" required style="padding: 12px;">
                        </div>
                        <div class="mb-4 input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                            <input type="password" name="pass" class="form-control bg-light border-start-0 ps-0" placeholder="Password" required style="padding: 12px;">
                        </div>
                        <button class="btn btn-teal w-100 rounded-pill">SECURE LOGIN <i class="bi bi-arrow-right-short"></i></button>
                    </form>
                    <div class="text-center mt-4">
                        <p class="small text-muted">Don't have an account? <a href="register.php" class="text-decoration-none fw-bold" style="color: var(--teal);">Register New Patient</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>