<?php
$recs = $conn->query("SELECT r.*, d.name as doc_name FROM medical_records r JOIN doctors d ON r.doctor_id = d.id WHERE r.patient_id=$uid AND r.diagnosis IS NOT NULL ORDER BY r.visit_date DESC");
?>
<h2 class="page-title">Diagnostic History</h2>
<div class="card-box">
    <table class="table table-striped align-middle">
        <thead class="table-dark"><tr><th>Date</th><th>Diagnosis</th><th>Attended By</th><th>Medical Notes</th></tr></thead>
        <tbody>
            <?php while($r = $recs->fetch_assoc()): ?>
            <tr>
                <td><?php echo date("M d, Y", strtotime($r['visit_date'])); ?></td>
                <td class="fw-bold text-danger"><?php echo $r['diagnosis']; ?></td>
                <td><?php echo $r['doc_name']; ?></td>
                <td class="small text-muted fst-italic"><?php echo $r['notes']; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>