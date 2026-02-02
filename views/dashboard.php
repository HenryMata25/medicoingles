<?php
// --- CONFIGURACIÓN DE ERRORES (DEBUG) ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include '../config/db.php'; 

// 1. Seguridad
if(!isset($_SESSION['uid'])){ header("Location: login.php"); exit(); }
$uid = $_SESSION['uid'];
$name = $_SESSION['name'];

// 2. Enrutamiento
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// 3. Contar Notificaciones NO LEÍDAS (Para el puntito rojo)
$notif_query = $conn->query("SELECT COUNT(*) as c FROM notifications WHERE patient_id=$uid AND is_read=0");
$notif_count = ($notif_query) ? $notif_query->fetch_assoc()['c'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MyHealth - <?php echo ucfirst($page); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <link href="css/modern.css" rel="stylesheet">

    <?php if($page == 'home'): ?><script src="https://cdn.jsdelivr.net/npm/chart.js"></script><?php endif; ?>
</head>
<body>

    <div class="sidebar position-fixed">
        <div class="sidebar-brand d-flex align-items-center">
            <div class="bg-white rounded-circle p-1 me-2 d-flex align-items-center justify-content-center" style="width:32px;height:32px;">
                <i class="bi bi-heart-pulse-fill text-primary" style="font-size:1.2rem;"></i>
            </div>
            <span>MyHealth</span>
        </div>
        
        <div class="mt-2 flex-grow-1 overflow-auto px-2">
            <small class="text-uppercase text-white-50 ms-3 fw-bold mt-3 d-block" style="font-size:0.7rem; letter-spacing:1px;">Dashboard</small>
            <a href="?page=home" class="nav-link <?php echo $page=='home'?'active':''; ?>"><i class="bi bi-grid"></i> Overview</a>
            <a href="?page=profile" class="nav-link <?php echo $page=='profile'?'active':''; ?>"><i class="bi bi-person-circle"></i> My Profile</a>
            
            <small class="text-uppercase text-white-50 ms-3 fw-bold mt-4 d-block" style="font-size:0.7rem; letter-spacing:1px;">Medical Records</small>
            <a href="?page=appointments" class="nav-link <?php echo $page=='appointments'?'active':''; ?>"><i class="bi bi-calendar4-week"></i> Appointments</a>
            <a href="?page=diagnoses" class="nav-link <?php echo $page=='diagnoses'?'active':''; ?>"><i class="bi bi-clipboard2-pulse"></i> Diagnoses</a>
            <a href="?page=prescriptions" class="nav-link <?php echo $page=='prescriptions'?'active':''; ?>"><i class="bi bi-capsule-pill"></i> Prescriptions</a>
            <a href="?page=vaccines" class="nav-link <?php echo $page=='vaccines'?'active':''; ?>"><i class="bi bi-shield-check"></i> Immunizations</a>
        </div>
        
        <div class="p-3">
            <div class="card bg-white bg-opacity-10 border-0 p-3 text-white">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-white text-dark fw-bold d-flex align-items-center justify-content-center" style="width:40px; height:40px;">
                        <?php echo strtoupper(substr($name,0,1)); ?>
                    </div>
                    <div class="ms-3 lh-1">
                        <div class="fw-bold small"><?php echo $name; ?></div>
                        <small class="text-white-50" style="font-size:0.7rem;">Verified Patient</small>
                    </div>
                </div>
                <a href="../logic/logout.php" class="btn btn-sm btn-danger w-100 mt-3 rounded-pill fw-bold" style="font-size:0.8rem;">Log Out</a>
            </div>
        </div>
    </div>

    <div class="main-content" style="margin-left: 290px; padding-top: 30px;">
        
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h3 class="fw-bold text-dark mb-0">Welcome back, <?php echo explode(" ", $name)[0]; ?>! 👋</h3>
                <p class="text-muted small">Here is your daily health summary.</p>
            </div>
            
            <div class="dropdown">
                <button class="btn btn-light bg-white shadow-sm rounded-pill px-4 py-2 border" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bell me-2"></i> Alerts 
                    <?php if($notif_count > 0): ?>
                        <span class="badge bg-danger rounded-circle ms-1"><?php echo $notif_count; ?></span>
                    <?php endif; ?>
                </button>
                
                <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="width:320px;">
                    <li>
                        <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                            <h6 class="dropdown-header p-0 m-0">Notifications</h6>
                            <?php if($notif_count > 0): ?>
                                <a href="../logic/notif_read.php?all=1" class="text-decoration-none small text-primary fw-bold">Mark all read</a>
                            <?php endif; ?>
                        </div>
                    </li>
                    
                    <?php
                    // Consultar notificaciones: Primero las no leídas, luego por fecha
                    $notifs = $conn->query("SELECT * FROM notifications WHERE patient_id=$uid ORDER BY is_read ASC, created_at DESC LIMIT 5");
                    
                    if($notifs && $notifs->num_rows > 0){
                        while($n = $notifs->fetch_assoc()){
                            // Estilo: Si no está leída, fondo azul claro e ícono lleno
                            $bg_class = $n['is_read'] == 0 ? 'bg-primary bg-opacity-10' : '';
                            $icon = $n['is_read'] == 0 ? 'bi-circle-fill text-primary' : 'bi-check-circle text-muted';
                            $text_color = $n['is_read'] == 0 ? 'text-dark fw-semibold' : 'text-muted';
                            
                            echo "<li>
                                    <a class='dropdown-item small text-wrap py-2 border-bottom $bg_class' href='../logic/notif_read.php?id=".$n['id']."'>
                                        <div class='d-flex align-items-start'>
                                            <i class='bi $icon mt-1 me-2' style='font-size:0.6rem'></i>
                                            <div>
                                                <span class='$text_color'>".$n['message']."</span>
                                                <br><span class='text-muted' style='font-size:0.7rem'>".date("M d, h:i A", strtotime($n['created_at']))."</span>
                                            </div>
                                        </div>
                                    </a>
                                  </li>";
                        }
                    } else {
                        echo "<li><div class='dropdown-item text-muted text-center py-4 small'>No notifications yet</div></li>";
                    }
                    ?>
                    <li>
                        <a class="dropdown-item text-center small text-primary py-2 fw-bold" href="?page=notifications">
                            View All History <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <?php
        $file = "modules/" . $page . ".php";
        if (file_exists($file)) {
            include $file;
        } else {
            echo "<div class='alert alert-warning'>Module not found: <strong>$page</strong>. Check views/modules/</div>";
        }
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>