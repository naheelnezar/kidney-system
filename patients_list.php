<?php 
session_start();

// حماية الصفحة: التأكد من أن المستخدم مسجل دخول كـ أدمن
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// تضمين ملف الاتصال بقاعدة البيانات
include('includes/db.php'); 

// جلب جميع المرضى مرتبين من الأحدث للأقدم
$query = "SELECT * FROM patients ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>قائمة المرضى</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body style="background-color: #f4f6f9;">

    <?php include('includes/sidebar.php'); ?>

    <div style="margin-right: 280px; padding: 30px;">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>قائمة المرضى</h2>
            <a href="add_patient.php" class="btn btn-primary" style="background-color: #0d2353; border: none;">+ إضافة مريض جديد</a>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius: 10px; overflow: hidden;">
            <table class=\"table table-hover align-middle mb-0 bg-white\">
                <thead class="table-light">
                    <tr>
                        <th class="p-3">#</th>
                        <th>رقم الملف</th>
                        <th>اسم المريض</th>
                        <th>رقم الهوية</th>
                        <th>الجنس</th>
                        <th>فترة الغسيل</th> <th>أيام الغسيل</th>   <th>الإجراءات التحكمية</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $count = 1;
                    if(mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td class="p-3"><?php echo $count++; ?></td>
                            <td class="fw-bold text-secondary"><?php echo $row['file_number']; ?></td>
                            <td><?php echo $row['full_name']; ?></td>
                            <td><?php echo $row['id_card']; ?></td>
                            <td><?php echo $row['gender']; ?></td>
                            <td><span class="badge bg-info text-dark"><?php echo $row['dialysis_period']; ?></span></td>
                            <td class="small text-muted"><?php echo $row['dialysis_days']; ?></td>
                            <td>
                                <a href="view_patient.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary py-1 px-3">عرض الملف</a>
                                
                                <?php if ($_SESSION['role'] === 'admin'): ?>
                                    <a href="edit_patient.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning py-1 px-2 mx-1">تعديل</a>
                                    <a href="delete_patient.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger py-1 px-2" onclick="return confirm('هل أنت متأكد من حذف هذا المريض وكافة قياساته الطبية نهائياً؟')">حذف</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php } 
                    } else { ?>
                        <tr>
                            <td colspan="8" class="text-center p-4 text-muted">لا يوجد مرضى مسجلين في النظام حالياً.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>