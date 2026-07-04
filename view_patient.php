<?php
session_start();
include('includes/db.php');

if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) { die("خطأ: لم يتم تحديد معرف المريض."); }
$patient_id = intval($_GET['id']);

// حماية الحساب: المريض لا يرى إلا ملفه الشخصي فقط
if ($_SESSION['role'] === 'patient' && $_SESSION['user_id'] != $patient_id) {
    die("عذراً، لا تملك الصلاحية لعرض هذه البيانات.");
}

// 1. جلب بيانات المريض المحدثة
$patient_query = "SELECT * FROM patients WHERE id = $patient_id";
$patient_result = mysqli_query($conn, $patient_query);
$patient = mysqli_fetch_assoc($patient_result);

if (!$patient) { die("المريض غير مسجل في النظام."); }

// -- 2. جلب جدول تفاصيل جلسات الغسيل الخاصة بهذا المريض
$sessions_query = "SELECT * FROM dialysis_sessions WHERE patient_id = $patient_id ORDER BY session_date DESC, session_time DESC";
$sessions_result = mysqli_query($conn, $sessions_query);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>الملف الطبي: <?php echo $patient['full_name']; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .info-card { background: #fff; border-radius: 12px; padding: 25px; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .table-card { background: #fff; border-radius: 12px; padding: 20px; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.05); margin-top: 25px; }
    </style>
</head>
<body>

    <?php if ($_SESSION['role'] === 'admin') { include('includes/sidebar.php'); } ?>

    <div style="<?php echo ($_SESSION['role'] === 'admin') ? 'margin-right: 280px;' : ''; ?> padding: 30px;">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold" style="color: #0d2353;">الملف الطبي الشخصي للمريض</h3>
            <a href="login.php?logout=true" class="btn btn-danger px-3">تسجيل الخروج 🚪</a>
        </div>

        <div class="info-card mb-4">
            <div class="row g-3">
                <div class="col-md-4"><strong>الاسم الكامل:</strong> <?php echo $patient['full_name']; ?></div>
                <div class="col-md-4"><strong>رقم الملف:</strong> <span class="text-primary fw-bold"><?php echo $patient['file_number']; ?></span></div>
                <div class="col-md-4"><strong>رقم الهوية:</strong> <?php echo $patient['id_card']; ?></div>
                <hr>
                <div class="col-md-4"><strong>تاريخ الميلاد:</strong> <?php echo $patient['birth_date']; ?></div>
                <div class="col-md-4"><strong>نوع العلاج:</strong> <?php echo $patient['treatment_type']; ?></div>
                <div class="col-md-4"><strong>رقم الهاتف:</strong> <?php echo $patient['phone']; ?></div>
                <hr>
                <div class="col-md-6"><strong>فترة الغسيل المحددة:</strong> <span class="badge bg-primary p-2"><?php echo $patient['dialysis_period']; ?></span></div>
                <div class="col-md-6"><strong>أيام الغسيل الأسبوعية:</strong> <span class="badge bg-secondary p-2"><?php echo $patient['dialysis_days']; ?></span></div>
            </div>
        </div>

        <div class="table-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold" style="color: #0d2353; font-size: 18px;">سجل تفاصيل جلسات الغسيل الكلوي</h4>
                <?php if ($_SESSION['role'] === 'admin') { ?>
                    <a href="add_session.php?patient_id=<?php echo $patient['id']; ?>" class="btn btn-sm btn-success">+ تسجيل تفاصيل جلسة جديدة</a>
                <?php } ?>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>التاريخ</th>
                            <th>الوقت</th>
                            <th>ضغط الدم</th>
                            <th>الوزن قبل (كجم)</th>
                            <th>الوزن بعد (كجم)</th>
                            <th>كمية السحب</th>
                            <th>نسبة الهيبارين</th>
                            <th>ملاحظات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($sessions_result) > 0) { 
                            while($session = mysqli_fetch_assoc($sessions_result)) { ?>
                            <tr>
                                <td><?php echo $session['session_date']; ?></td>
                                <td><?php echo $session['session_time']; ?></td>
                                <td class="fw-bold text-danger"><?php echo $session['blood_pressure']; ?></td>
                                <td><?php echo $session['weight_before']; ?></td>
                                <td><?php echo $session['weight_after']; ?></td>
                                <td class="text-primary fw-bold"><?php echo $session['fluid_removed']; ?></td>
                                <td><?php echo $session['heparin_dose']; ?></td>
                                <td class="text-muted small"><?php echo !empty($session['notes']) ? $session['notes'] : '-'; ?></td>
                            </tr>
                            <?php } 
                        } else { ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted p-4">لا توجد جلسات مسجلة لهذا المريض بعد.</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</body>
</html>