<?php
$vacs = $conn->query("SELECT * FROM vaccines WHERE patient_id=$uid ORDER BY applied_date DESC");
?>
<h2 class="page-title">Immunization Record</h2>
<p class="text-muted">Official vaccination history.</p>

<div class="card-box">
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="bg-light">
                <tr>
                    <th>Vaccine Name</th>
                    <th>Dose</th>
                    <th>Date Applied</th>
                    <th>Batch No.</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if($vacs->num_rows > 0): ?>
                    <?php while($v = $vacs->fetch_assoc()): ?>
                    <tr>
                        <td class="fw-bold text-success"><i class="bi bi-shield-check me-2"></i><?php echo $v['vaccine_name']; ?></td>
                        <td class="text-center"><?php echo $v['dose_number']; ?></td>
                        <td><?php echo date("M d, Y", strtotime($v['applied_date'])); ?></td>
                        <td class="font-monospace text-muted"><?php echo $v['batch_number']; ?></td>
                        <td><span class="badge bg-success">Applied</span></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center p-4">No records found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>