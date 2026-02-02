<?php
$rx = $conn->query("SELECT r.*, d.name as doc_name FROM medical_records r JOIN doctors d ON r.doctor_id = d.id WHERE r.patient_id=$uid AND r.prescription IS NOT NULL ORDER BY r.visit_date DESC");
?>
<h2 class="page-title">My Prescriptions</h2>
<div class="row">
    <?php while($r = $rx->fetch_assoc()): ?>
    <div class="col-md-6">
        <div class="card-box border-start border-4 border-info">
            <div class="d-flex justify-content-between mb-2">
                <span class="badge bg-info text-dark">Rx #<?php echo $r['id']; ?></span>
                <small class="text-muted"><?php echo date("M d, Y", strtotime($r['visit_date'])); ?></small>
            </div>
            <h5 class="fw-bold text-dark"><i class="bi bi-capsule me-2"></i><?php echo $r['prescription']; ?></h5>
            <p class="small text-muted mb-0">Prescribed by: <?php echo $r['doc_name']; ?></p>
            <hr>
            <div class="d-flex justify-content-end">
                <button class="btn btn-sm btn-outline-primary">View Dispense Details</button>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>