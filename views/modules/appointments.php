<?php
// Validar conexión
if(!isset($conn)){ include '../../config/db.php'; }

// --- LÓGICA: AGENDAR CITA ---
if(isset($_POST['book'])){
    $doc = $_POST['doc']; 
    $date = $_POST['date']; 
    
    // Insertamos la cita
    $sql_appt = "INSERT INTO appointments (patient_id, doctor_id, appt_date) VALUES ($uid, $doc, '$date')";
    
    if($conn->query($sql_appt)){
        // Crear notificación automática
        $msg = "New appointment scheduled for " . date("M d", strtotime($date));
        $conn->query("INSERT INTO notifications (patient_id, message) VALUES ($uid, '$msg')");
        
        echo "<div class='alert alert-success alert-dismissible fade show shadow-sm border-0'>
                <i class='bi bi-check-circle-fill me-2'></i> Appointment confirmed successfully!
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
    } else {
        echo "<div class='alert alert-danger'>Error scheduling appointment.</div>";
    }
}

// --- LÓGICA: OBTENER CITAS ---
$appts = $conn->query("SELECT a.*, d.name, d.specialty, d.room 
                       FROM appointments a 
                       JOIN doctors d ON a.doctor_id = d.id 
                       WHERE a.patient_id=$uid 
                       ORDER BY a.appt_date DESC");
?>

<h2 class="page-title">My Appointments</h2>
<p class="text-muted mb-4">Manage your visits and history.</p>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-box h-100 bg-white border border-light">
            <h5 class="fw-bold mb-3 text-primary"><i class="bi bi-plus-circle me-2"></i>Book New Visit</h5>
            <form method="POST">
                <label class="small fw-bold text-muted mb-1">Select Doctor</label>
                <select name="doc" class="form-select mb-3" required>
                    <option value="" disabled selected>Choose a specialist...</option>
                    <?php 
                    $docs = $conn->query("SELECT * FROM doctors");
                    while($d = $docs->fetch_assoc()){ 
                        echo "<option value='".$d['id']."'>Dr. ".$d['name']." (".$d['specialty'].")</option>"; 
                    }
                    ?>
                </select>
                
                <label class="small fw-bold text-muted mb-1">Preferred Date</label>
                <input type="datetime-local" name="date" class="form-control mb-4" required>
                
                <button name="book" class="btn btn-success w-100 fw-bold py-2 shadow-sm">
                    CONFIRM BOOKING
                </button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card-box h-100">
            <h5 class="fw-bold mb-3">Scheduled Visits</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Doctor</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($appts->num_rows > 0): ?>
                            <?php while($row = $appts->fetch_assoc()): 
                                // Determinar color según estado
                                $status = $row['status'] ? $row['status'] : 'Scheduled';
                                $badge = match($status) {
                                    'Cancelled' => 'bg-danger bg-opacity-10 text-danger border border-danger',
                                    'Completed' => 'bg-secondary bg-opacity-10 text-secondary',
                                    default => 'bg-primary bg-opacity-10 text-primary border border-primary'
                                };
                            ?>
                            <tr>
                                <td class="fw-bold text-dark">
                                    <?php echo date("M d, Y", strtotime($row['appt_date'])); ?>
                                    <br>
                                    <small class="text-muted fw-normal"><?php echo date("h:i A", strtotime($row['appt_date'])); ?></small>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark">Dr. <?php echo $row['name']; ?></span>
                                    <br>
                                    <small class="text-muted"><?php echo $row['specialty']; ?></small>
                                </td>
                                <td>
                                    <span class="badge rounded-pill <?php echo $badge; ?> px-3 py-2">
                                        <?php echo $status; ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <?php if($status == 'Scheduled'): ?>
                                        <button class="btn btn-sm btn-outline-danger" 
                                                onclick="confirmAction('../logic/appt_cancel.php?id=<?php echo $row['id']; ?>', 'Cancel Appointment', 'Are you sure you want to cancel this visit? This action cannot be undone.', 'btn-danger')">
                                            Cancel
                                        </button>
                                    <?php elseif($status == 'Cancelled'): ?>
                                        <button class="btn btn-sm btn-outline-secondary"
                                                title="Delete from history"
                                                onclick="confirmAction('../logic/appt_delete.php?id=<?php echo $row['id']; ?>', 'Delete Record', 'Do you want to permanently remove this cancelled appointment from your history?', 'btn-dark')">
                                           <i class="bi bi-trash-fill"></i>
                                        </button>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="text-center p-4 text-muted">No appointments found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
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
                <p class="text-muted mb-4" id="modalMessage">Are you sure you want to proceed?</p>
                
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light px-4 rounded-pill fw-bold" data-bs-dismiss="modal">No, Keep it</button>
                    <a href="#" id="confirmBtn" class="btn btn-danger px-4 rounded-pill fw-bold shadow-sm">Yes, Proceed</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmAction(url, title, message, btnClass) {
        // 1. Asignar la URL de borrado al botón del modal
        const confirmBtn = document.getElementById('confirmBtn');
        confirmBtn.href = url;
        
        // 2. Cambiar color del botón según la acción (Rojo para cancelar, Oscuro para borrar)
        confirmBtn.className = `btn px-4 rounded-pill fw-bold shadow-sm ${btnClass}`;
        
        // 3. Poner los textos correctos
        document.getElementById('modalTitle').innerText = title;
        document.getElementById('modalMessage').innerText = message;
        
        // 4. Mostrar el modal
        const myModal = new bootstrap.Modal(document.getElementById('confirmModal'));
        myModal.show();
    }
</script>