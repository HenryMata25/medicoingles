<?php
if(isset($_POST['update_profile'])){
    $ph = $_POST['phone']; $addr = $_POST['address']; $bd = $_POST['birth']; $bt = $_POST['blood'];
    $conn->query("UPDATE patients SET phone='$ph', address='$addr', birth_date='$bd', blood_type='$bt' WHERE id=$uid");
    echo "<div class='alert alert-success'>Profile updated successfully.</div>";
}
$me = $conn->query("SELECT * FROM patients WHERE id=$uid")->fetch_assoc();
?>
<h2 class="page-title">Personal Information</h2>
<p class="text-muted">Keep your contact details up to date.</p>

<div class="card-box">
    <form method="POST">
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold small">Full Name</label>
                <input type="text" class="form-control bg-light" value="<?php echo $me['first_name'].' '.$me['last_name']; ?>" readonly>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold small">Email Address</label>
                <input type="text" class="form-control bg-light" value="<?php echo $me['email']; ?>" readonly>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label fw-bold small">Date of Birth</label>
                <input type="date" name="birth" class="form-control" value="<?php echo $me['birth_date']; ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small">Phone Number</label>
                <input type="text" name="phone" class="form-control" value="<?php echo $me['phone']; ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small">Blood Type</label>
                <select name="blood" class="form-select">
                    <option value="<?php echo $me['blood_type']; ?>" selected><?php echo $me['blood_type'] ? $me['blood_type'] : 'Select...'; ?></option>
                    <option value="O+">O+</option><option value="A+">A+</option><option value="B+">B+</option><option value="AB+">AB+</option>
                </select>
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label fw-bold small">Home Address</label>
            <textarea name="address" class="form-control" rows="2"><?php echo $me['address']; ?></textarea>
        </div>
        <button name="update_profile" class="btn btn-success fw-bold"><i class="bi bi-save"></i> Save Changes</button>
    </form>
</div>