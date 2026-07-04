<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
include('includes/db.php');

$message = "";
$patient_id = isset($_GET['patient_id']) ? intval($_GET['patient_id']) : 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $patient_id     = intval($_POST['patient_id']);
    $session_date   = $_POST['session_date'];
    $session_time   = $_POST['session_time'];
    $blood_pressure = trim(mysqli_real_escape_string($conn, $_POST['blood_pressure']));
    $weight_before  = floatval($_POST['weight_before']);
    $weight_after   = floatval($_POST['weight_after']);
    $fluid_removed  = floatval($_POST['fluid_removed']);
    $heparin_dose   = trim(mysqli_real_escape_string($conn, $_POST['heparin_dose']));
    $notes          = trim(mysqli_real_escape_string($conn, $_POST['notes']));

    $sql = "INSERT INTO dialysis_sessions (patient_id, session_date, session_time, blood_pressure, weight_before, weight_after, fluid_removed, heparin_dose, notes) 
            VALUES ($patient_id, '$session_date', '$session_time', '$blood_pressure', $weight_before, $weight_after, $fluid_removed, '$heparin_dose', '$notes')";

    if (mysqli_query($conn, $sql)) {
        header("Location: view_patient.php?id=" . $patient_id);
        exit();
    } else {
        $message = "<div class='alert alert-danger'>❌ خطأ أثناء حفظ الجلسة: " . mysqli_error($conn) . "</div>";
    }
}

$patient_query = "SELECT full_name FROM patients WHERE id = $patient_id";
$patient_result = mysqli_query($conn, $patient_query);
$patient_data = mysqli_fetch_assoc($patient_result);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة تفاصيل جلسة غسيل</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body style="background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif;">
    <?php include('includes/sidebar.php'); ?>
    <div style="margin-right: 280px; padding: 30px;">
        <h3 class="fw-bold mb-4" style="color: #0d2353;">تسجيل تفاصيل حيوية لجلسة غسيل</h3>
        <h5 class="text-muted mb-3">المريض: <?php echo $patient_data['full_name']; ?></h5>
        <?php echo $message; ?>
        
        <div class="card p-4 border-0 shadow-sm bg-white" style="border-radius: 10px;">
            <form method="POST" action="">
                <input type="hidden" name="patient_id" value="<?php echo $patient_id; ?>">
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">تاريخ الجلسة</label><input type="date" name="session_date" class="form-control" required value="<?php echo date('Y-m-d'); ?>"></div>
                    <div class="col-md-6"><label class="form-label">وقت الجلسة</label><input type="time" name="session_time" class="form-control" required value="<?php echo date('H:i'); ?>"></div>
                    <div class="col-md-4"><label class="form-label">ضغط الدم (مثال: 120/80)</label><input type="text" name="blood_pressure" class="form-control" required placeholder="120/80"></div>
                    <div class="col-md-4"><label class="form-label">جرعة/نسبة الهيبارين</label><input type="text" name="heparin_dose" class="form-control" required placeholder="مثال: 5000 IU أو 1.5ml"></div>
                    <div class="col-md-4"><label class="form-label">كمية السحب (Fluid Removed)</label><input type="number" step="0.01" name="fluid_removed" class="form-control" required placeholder="مثال: 3.0"></div>
                    <div class="col-md-6"><label class="form-label">الوزن قبل الجلسة (كجم)</label><input type="number" step="0.1" name="weight_before" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label">الوزن بعد الجلسة (كجم)</label><input type="number" step="0.1" name="weight_after" class="form-control" required></div>
                    <div class="col-12"><label class="form-label">ملاحظات طبية عن الحالة</label><textarea name="notes" class="form-control" rows="3"></textarea></div>
                    <div class="col-12 text-end mt-4">
                        <button type="submit" class="btn btn-success px-4" style="background-color: #198754; border: none;">حفظ الجلسة الطبية</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>