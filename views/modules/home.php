<?php
// --- LÓGICA DE DATOS ---
// Verificamos si existe la conexión (heredada del Dashboard)
if(!isset($conn)) {
    echo "<div class='alert alert-danger'>Error: No hay conexión a la base de datos.</div>";
    exit();
}

// Variables por defecto para evitar errores si está vacío
$labels = [];
$data_sys = [];
$data_dia = [];
$last_sys = "--";
$last_dia = "--";

// Intentamos leer los datos
try {
    $vitals = $conn->query("SELECT * FROM vital_signs WHERE patient_id=$uid ORDER BY check_date ASC LIMIT 10");
    
    if($vitals && $vitals->num_rows > 0){
        while($v = $vitals->fetch_assoc()){
            // Formatear fecha para el gráfico (Ej: "Jan 28")
            $labels[] = date("M d", strtotime($v['check_date']));
            $data_sys[] = $v['systolic'];
            $data_dia[] = $v['diastolic'];
        }
        // Obtener el último valor real para mostrarlo en grande
        $last_sys = end($data_sys);
        $last_dia = end($data_dia);
    }
} catch (Exception $e) {
    // Si falla algo, no hacemos nada para no romper la página
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="page-title">Health Overview</h2>
        <p class="text-muted mb-0">Track your vital metrics in real-time.</p>
    </div>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#vitalModal">
        <i class="bi bi-plus-lg me-2"></i> Record BP
    </button>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-box h-100">
            <h6 class="fw-bold mb-4 text-secondary">Blood Pressure History</h6>
            
            <?php if(count($labels) > 0): ?>
                <canvas id="bpChart" height="100"></canvas>
            <?php else: ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-graph-up fs-1 d-block mb-2 opacity-25"></i>
                    <p>No vital signs recorded yet.<br>Click "Record BP" to add your first reading.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card-box h-100 text-center d-flex flex-column justify-content-center">
            <i class="bi bi-heart-pulse text-danger display-4 mb-3 animate__animated animate__pulse animate__infinite"></i>
            <h5 class="text-muted">Last Reading</h5>
            
            <h2 class="fw-bold display-5 mb-0 text-dark">
                <?php echo $last_sys; ?> <span class="text-muted fs-4">/</span> <?php echo $last_dia; ?>
            </h2>
            <span class="badge bg-light text-dark mt-2 border">mmHg</span>
            
            <?php if($last_sys != "--"): ?>
                <p class="small text-success mt-2 mb-0"><i class="bi bi-check-circle-fill"></i> Updated recently</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="modal fade" id="vitalModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold ms-2 mt-2">Record Vital Signs</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="../logic/vital_add.php" method="POST">
                <div class="modal-body p-4">
                    <div class="alert alert-light border small text-muted mb-3">
                        <i class="bi bi-info-circle me-1"></i> Enter your values from your blood pressure monitor.
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="small fw-bold text-secondary mb-1">Systolic (Top)</label>
                            <input type="number" name="sys" class="form-control form-control-lg" placeholder="120" required min="50" max="250">
                        </div>
                        <div class="col-6">
                            <label class="small fw-bold text-secondary mb-1">Diastolic (Bottom)</label>
                            <input type="number" name="dia" class="form-control form-control-lg" placeholder="80" required min="30" max="150">
                        </div>
                        <div class="col-12">
                            <label class="small fw-bold text-secondary mb-1">Heart Rate (BPM)</label>
                            <input type="number" name="hr" class="form-control form-control-lg" placeholder="72" required min="30" max="200">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-light text-muted" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-success px-4 fw-bold">Save Reading</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if(count($labels) > 0): ?>
<script>
    const ctx = document.getElementById('bpChart').getContext('2d');
    
    // Convertir datos de PHP a JS de forma segura
    const labels = <?php echo json_encode($labels); ?>;
    const sysData = <?php echo json_encode($data_sys); ?>;
    const diaData = <?php echo json_encode($data_dia); ?>;

    // Crear gradiente bonito para la línea
    const gradientSys = ctx.createLinearGradient(0, 0, 0, 400);
    gradientSys.addColorStop(0, 'rgba(13, 148, 136, 0.5)');
    gradientSys.addColorStop(1, 'rgba(13, 148, 136, 0.0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Systolic',
                    data: sysData,
                    borderColor: '#0d9488',
                    backgroundColor: gradientSys,
                    borderWidth: 3,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#0d9488',
                    pointRadius: 5,
                    fill: true,
                    tension: 0.4 // Curvas suaves
                },
                {
                    label: 'Diastolic',
                    data: diaData,
                    borderColor: '#6366f1',
                    borderWidth: 3,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#6366f1',
                    pointRadius: 5,
                    borderDash: [5, 5], // Línea punteada para la diastólica
                    tension: 0.4,
                    fill: false
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top', align: 'end' }
            },
            scales: {
                y: { grid: { color: '#f1f5f9' }, beginAtZero: false },
                x: { grid: { display: false } }
            }
        }
    });
</script>
<?php endif; ?>