<?php 
session_start();

// حماية الصفحة: التأكد من أن المستخدم أدمن
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// تضمين ملف الاتصال بقاعدة البيانات
include('includes/db.php'); 

$errors = [];
$message = "";

// 1. جلب بيانات المريض الحالية لعرضها داخل الحقول قبل التعديل
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "SELECT * FROM patients WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $patient = mysqli_fetch_assoc($result);
    
    if (!$patient) {
        die("المريض غير موجود في النظام.");
    }
} else if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: patients_list.php");
    exit();
}

// 2. معالجة البيانات وتحديثها عند الضغط على زر التعديل (Post)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id              = intval($_POST['id']);
    $full_name       = trim(mysqli_real_escape_string($conn, $_POST['full_name']));
    $id_card         = trim(mysqli_real_escape_string($conn, $_POST['id_card']));
    $birth_date      = trim($_POST['birth_date']);
    $phone           = trim(mysqli_real_escape_string($conn, $_POST['phone']));
    $gender          = trim($_POST['gender']);
    $address         = trim(mysqli_real_escape_string($conn, $_POST['address']));
    $diagnosis_date  = trim($_POST['diagnosis_date']);
    $treatment_type  = trim($_POST['treatment_type']);
    $dialysis_period = trim($_POST['dialysis_period']);
    $dialysis_days   = trim($_POST['dialysis_days']);

    // التحقق من الحقول الإلزامية
    if (empty($full_name) || mb_strlen($full_name, "UTF-8") < 10) {
        $errors[] = "يجب أن يكون الاسم رباعياً ولا يقل عن 10 أحرف.";
    }
    if (empty($id_card) || !preg_match('/^[0-9]{9}$/', $id_card)) {
        $errors[] = "رقم الهوية مطلوب ويجب أن يتكون من 9 أرقام فقط.";
    }
    if (empty($birth_date)) {
        $errors[] = "تاريخ الميلاد مطلوب.";
    }

    if (empty($errors)) {
        // تحديث البيانات في الجدول بدون التعارض مع مرحلة المرض القديمة
        $sql = "UPDATE patients SET 
                full_name = '$full_name', 
                id_card = '$id_card', 
                birth_date = '$birth_date', 
                phone = '$phone', 
                gender = '$gender', 
                address = '$address', 
                treatment_type = '$treatment_type', 
                dialysis_period = '$dialysis_period', 
                dialysis_days = '$dialysis_days', 
                diagnosis_date = " . (empty($diagnosis_date) ? "NULL" : "'$diagnosis_date'") . " 
                WHERE id = $id";

        if (mysqli_query($conn, $sql)) {
            $message = "<div class='alert alert-success m-3'>✅ تم تحديث بيانات المريض بنجاح!</div>";
            // إعادة جلب البيانات المحدثة للعرض
            $query = "SELECT * FROM patients WHERE id = $id";
            $result = mysqli_query($conn, $query);
            $patient = mysqli_fetch_assoc($result);
        } else {
            if (mysqli_errno($conn) == 1062) {
                $message = "<div class='alert alert-danger m-3'>❌ خطأ: رقم الهوية هذا مسجل بالفعل لمريض آخر!</div>";
            } else {
                $message = "<div class='alert alert-danger m-3'>❌ خطأ أثناء التحديث: " . mysqli_error($conn) . "</div>";
            }
        }
    } else {
        $message = "<div class='alert alert-danger m-3'><ul class='mb-0'>";
        foreach ($errors as $error) { $message .= "<li>$error</li>"; }
        $message .= "</ul></div>";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل بيانات المريض</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body style="background-color: #f4f6f9;">

    <?php include('includes/sidebar.php'); ?>

    <div style="margin-right: 280px; padding: 30px;">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>تعديل ملف المريض: <?php echo htmlspecialchars($patient['full_name']); ?></h2>
            <a href="patients_list.php" class="btn btn-secondary btn-sm" style="background-color: #0d2353; border: none;">العودة للقائمة</a>
        </div>

        <?php echo $message; ?>

        <div class="card border-0 shadow-sm p-4" style="border-radius: 10px; background-color: #ffffff;">
            <form action="edit_patient.php?id=<?php echo $patient['id']; ?>" method="POST">
                
                <input type="hidden" name="id" value="<?php echo $patient['id']; ?>">
                
                <h5 class="text-primary border-bottom pb-2 mb-3">📋 البيانات الشخصية</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label text-secondary">الاسم رباعي *</label>
                        <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($patient['full_name']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-secondary">رقم الهوية *</label>
                        <input type="text" name="id_card" class="form-control" value="<?php echo htmlspecialchars($patient['id_card']); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-secondary">تاريخ الميلاد *</label>
                        <input type="date" name="birth_date" class="form-control" value="<?php echo $patient['birth_date']; ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-secondary">رقم الهاتف</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($patient['phone']); ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-secondary">الجنس *</label>
                        <select name="gender" class="form-select" required>
                            <option value="ذكر" <?php echo ($patient['gender'] == 'ذكر') ? 'selected' : ''; ?>>ذكر</option>
                            <option value="أنثى" <?php echo ($patient['gender'] == 'أنثى') ? 'selected' : ''; ?>>أنثى</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-secondary">العنوان بالتفصيل</label>
                        <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($patient['address']); ?>">
                    </div>
                </div>

                <h5 class="text-primary border-bottom pb-2 mb-3">🩺 الخطة الطبية ومواعيد الغسيل</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label text-secondary">تاريخ تشخيص المرض</label>
                        <input type="date" name="diagnosis_date" class="form-control" value="<?php echo $patient['diagnosis_date']; ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-secondary">نوع العلاج الحالي</label>
                        <select name="treatment_type" class="form-select">
                            <option value="غسيل دموي" <?php echo ($patient['treatment_type'] == 'غسيل دموي') ? 'selected' : ''; ?>>غسيل دموي</option>
                            <option value="غسيل بريتوني" <?php echo ($patient['treatment_type'] == 'غسيل بريتوني') ? 'selected' : ''; ?>>غسيل بريتوني</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-secondary">فترة الغسيل المحددة *</label>
                        <select name="dialysis_period" class="form-select" required>
                            <option value="فترة أولى (صباحي)" <?php echo ($patient['dialysis_period'] == 'فترة أولى (صباحي)') ? 'selected' : ''; ?>>فترة أولى (صباحي)</option>
                            <option value="فترة ثانية (ظهر)" <?php echo ($patient['dialysis_period'] == 'فترة ثانية (ظهر)') ? 'selected' : ''; ?>>فترة ثانية (ظهر)</option>
                            <option value="فترة ثالثة (مسائي)" <?php echo ($patient['dialysis_period'] == 'فترة ثالثة (مسائي)') ? 'selected' : ''; ?>>فترة ثالثة (مسائي)</option>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label text-secondary">أيام الغسيل الأسبوعية *</label>
                        <select name="dialysis_days" class="form-select" required>
                            <option value="السبت - الاثنين - الأربعاء" <?php echo ($patient['dialysis_days'] == 'السبت - الاثنين - الأربعاء') ? 'selected' : ''; ?>>السبت - الاثنين - الأربعاء</option>
                            <option value="الأحد - الثلاثاء - الخميس" <?php echo ($patient['dialysis_days'] == 'الأحد - الثلاثاء - الخميس') ? 'selected' : ''; ?>>الأحد - الثلاثاء - الخميس</option>
                            <option value="يومين في الأسبوع (حسب التنسيق)" <?php echo ($patient['dialysis_days'] == 'يومين في الأسبوع (حسب التنسيق)') ? 'selected' : ''; ?>>يومين في الأسبوع (حسب التنسيق)</option>
                        </select>
                    </div>
                </div>

                <div class="col-12 text-end mt-4 pt-3" style="border-top: 1px solid #efefef;">
                    <button type="submit" class="btn btn-warning px-4 text-dark fw-bold" style="margin-left: 10px;">تحديث وتعديل</button>
                    <a href="patients_list.php" class="btn btn-secondary px-4">إلغاء</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>