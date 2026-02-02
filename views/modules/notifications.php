<?php
// Validar conexión
if(!isset($conn)){ include '../../config/db.php'; }

// Obtener todas las notificaciones
$all_notifs = $conn->query("SELECT * FROM notifications WHERE patient_id=$uid ORDER BY created_at DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="page-title">Notification Center</h2>
        <p class="text-muted mb-0">View and manage your alert history.</p>
    </div>
    
    <?php if($all_notifs->num_rows > 0): ?>
        <button class="btn btn-outline-danger shadow-sm" 
                onclick="confirmAction('../logic/notif_delete.php?clear_all=true', 'Clear All History', 'Are you sure you want to delete ALL notifications? This cannot be undone.', 'btn-danger')">
            <i class="bi bi-trash3-fill me-2"></i> Clear All
        </button>
    <?php endif; ?>
</div>

<div class="card-box">
    <?php if($all_notifs->num_rows > 0): ?>
        <div class="list-group list-group-flush">
            <?php while($n = $all_notifs->fetch_assoc()): 
                // Estilo diferente si es nueva o vieja
                $bg = $n['is_read'] == 0 ? 'bg-primary bg-opacity-10' : '';
                $icon = $n['is_read'] == 0 ? 'bi-circle-fill text-primary' : 'bi-check2-all text-muted';
            ?>
            <div class="list-group-item d-flex justify-content-between align-items-center p-3 border-bottom <?php echo $bg; ?>" style="border-radius: 12px; margin-bottom: 8px;">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="bi <?php echo $icon; ?>"></i>
                    </div>
                    <div>
                        <p class="mb-1 fw-semibold text-dark"><?php echo $n['message']; ?></p>
                        <small class="text-muted">
                            <i class="bi bi-clock me-1"></i> <?php echo date("M d, Y - h:i A", strtotime($n['created_at'])); ?>
                        </small>
                    </div>
                </div>
                
                <button class="btn btn-sm btn-light text-danger rounded-circle" 
                        title="Delete notification"
                        style="width: 35px; height: 35px;"
                        onclick="confirmAction('../logic/notif_delete.php?id=<?php echo $n['id']; ?>', 'Delete Alert', 'Remove this notification permanently?', 'btn-danger')">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                <i class="bi bi-bell-slash text-muted fs-1"></i>
            </div>
            <h5 class="fw-bold text-muted">No notifications</h5>
            <p class="text-muted small">You are all caught up!</p>
        </div>
    <?php endif; ?>
</div>

<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-body p-4 text-center">
                <div class="mb-3">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                        <i class="bi bi-exclamation-lg fs-1"></i>
                    </div>
                </div>
                <h4 class="fw-bold mb-2" id="modalTitle">Confirm Action</h4>
                <p class="text-muted mb-4" id="modalMessage">Are you sure?</p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light px-4 rounded-pill fw-bold" data-bs-dismiss="modal">Cancel</button>
                    <a href="#" id="confirmBtn" class="btn btn-danger px-4 rounded-pill fw-bold shadow-sm">Yes, Delete</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmAction(url, title, message, btnClass) {
        const confirmBtn = document.getElementById('confirmBtn');
        confirmBtn.href = url;
        confirmBtn.className = `btn px-4 rounded-pill fw-bold shadow-sm ${btnClass}`;
        document.getElementById('modalTitle').innerText = title;
        document.getElementById('modalMessage').innerText = message;
        const myModal = new bootstrap.Modal(document.getElementById('confirmModal'));
        myModal.show();
    }
</script>