<?php 
session_start();

// حماية الصفحة: إذا لم يكن المستخدم أدمن، يتم توجيهه لصفحة تسجيل الدخول
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// تضمين ملف الاتصال بقاعدة البيانات
include('includes/db.php'); 

$errors = [];
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // استقبال وتنظيف البيانات القادمة من النموذج (Form)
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

    // التحقق من الحقول الإلزامية والمدخلات
    if (empty($full_name) || mb_strlen($full_name, "UTF-8") < 10) {
        $errors[] = "يجب أن يكون الاسم رباعياً ولا يقل عن 10 أحرف.";
    }
    if (empty($id_card) || !preg_match('/^[0-9]{9}$/', $id_card)) {
        $errors[] = "رقم الهوية مطلوب ويجب أن يتكون من 9 أرقام فقط.";
    }
    if (empty($birth_date)) {
        $errors[] = "تاريخ الميلاد مطلوب.";
    }
    if (empty($dialysis_period)) {
        $errors[] = "يرجى تحديد فترة الغسيل للمريض.";
    }
    if (empty($dialysis_days)) {
        $errors[] = "يرجى تحديد أيام الغسيل للمريض.";
    }

    // إذا لم تكن هناك أخطاء، نقوم بالإدخال في قاعدة البيانات
    if (empty($errors)) {
        // توليد رقم ملف عشوائي فريد يبدأ بحرف P
        $file_number = "P" . rand(100000, 999999);

        // تجهيز استعلام الإدخال المتوافق مع جدول المرضى الأصلي
        $sql = "INSERT INTO patients (file_number, full_name, id_card, birth_date, phone, gender, address, treatment_type, dialysis_period, dialysis_days, diagnosis_date) 
                VALUES ('$file_number', '$full_name', '$id_card', '$birth_date', '$phone', '$gender', '$address', '$treatment_type', '$dialysis_period', '$dialysis_days', " . (empty($diagnosis_date) ? "NULL" : "'$diagnosis_date'") . ")";

        if (mysqli_query($conn, $sql)) {
            $message = "<div class='alert alert-success m-3'>✅ تم حفظ المريض بنجاح! رقم الملف التلقائي: <strong>$file_number</strong></div>";
            // تفريغ الحقول بعد النجاح
            $full_name = $id_card = $birth_date = $phone = $address = $diagnosis_date = $treatment_type = $dialysis_period = $dialysis_days = "";
        } else {
            // التحقق من تكرار المفاتيح الفريدة مثل رقم الهوية
            if (mysqli_errno($conn) == 1062) {
                $message = "<div class='alert alert-danger m-3'>❌ خطأ: رقم الهوية مسجل مسبقاً لمريض آخر في النظام!</div>";
            } else {
                $message = "<div class='alert alert-danger m-3'>❌ خطأ أثناء الحفظ في قاعدة البيانات: " . mysqli_error($conn) . "</div>";
            }
        }
    } else {
        // عرض أخطاء التحقق
        $message = "<div class='alert alert-danger m-3'><ul class='mb-0'>";
        foreach ($errors as $error) {
            $message .= "<li>$error</li>";
        }
        $message .= "</ul></div>";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة مريض جديد</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body style="background-color: #f4f6f9;">

    <?php include('includes/sidebar.php'); ?>

    <div style="margin-right: 280px; padding: 30px;">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>إضافة مريض فشل كلوي جديد</h2>
            <a href="patients_list.php" class="btn btn-secondary btn-sm" style="background-color: #0d2353; border: none;">العودة للقائمة</a>
        </div>

        <?php echo $message; ?>

        <div class="card border-0 shadow-sm p-4" style="border-radius: 10px; background-color: #ffffff;">
            <form action="add_patient.php" method="POST">
                
                <h5 class="text-primary border-bottom pb-2 mb-3">📋 البيانات الشخصية للمريض</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label text-secondary">الاسم رباعي *</label>
                        <input type="text" name="full_name" class="form-control" placeholder="أدخل اسم المريض الكامل رباعياً" value="<?php echo isset($full_name) ? htmlspecialchars($full_name) : ''; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-secondary">رقم الهوية (9 أرقام) *</label>
                        <input type="text" name="id_card" class="form-control" placeholder="أدخل رقم الهوية المكون من 9 أرقام" value="<?php echo isset($id_card) ? htmlspecialchars($id_card) : ''; ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-secondary">تاريخ الميلاد *</label>
                        <input type="date" name="birth_date" class="form-control" value="<?php echo isset($birth_date) ? htmlspecialchars($birth_date) : ''; ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-secondary">رقم الهاتف</label>
                        <input type="text" name="phone" class="form-control" placeholder="05xxxxxxxx" value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-secondary">الجنس *</label>
                        <select name="gender" class="form-select" required>
                            <option value="ذكر" <?php echo (isset($gender) && $gender == 'ذكر') ? 'selected' : ''; ?>>ذكر</option>
                            <option value="أنثى" <?php echo (isset($gender) && $gender == 'أنثى') ? 'selected' : ''; ?>>أنثى</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-secondary">العنوان الحالي بالتفصيل</label>
                        <input type="text" name="address" class="form-control" placeholder="المحافظة - المدينة - الحي - بالقرب من معلم معروف" value="<?php echo isset($address) ? htmlspecialchars($address) : ''; ?>">
                    </div>
                </div>

                <h5 class="text-primary border-bottom pb-2 mb-3">🩺 البيانات العلاجية وجدول الجلسات</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label text-secondary">تاريخ تشخيص المرض</label>
                        <input type="date" name="diagnosis_date" class="form-control" value="<?php echo isset($diagnosis_date) ? htmlspecialchars($diagnosis_date) : ''; ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-secondary">نوع العلاج الحالي</label>
                        <select name="treatment_type" class="form-select">
                            <option value="غسيل دموي" <?php echo (isset($treatment_type) && $treatment_type == 'غسيل دموي') ? 'selected' : ''; ?>>غسيل دموي (Hemodialysis)</option>
                            <option value="غسيل بريتوني" <?php echo (isset($treatment_type) && $treatment_type == 'غسيل بريتوني') ? 'selected' : ''; ?>>غسيل بريتوني (Peritoneal)</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-secondary">فترة الغسيل المحددة *</label>
                        <select name="dialysis_period" class="form-select" required>
                            <option value="" disabled <?php echo !isset($dialysis_period) || empty($dialysis_period) ? 'selected' : ''; ?>>اختر الفترة</option>
                            <option value="فترة أولى (صباحي)" <?php echo (isset($dialysis_period) && $dialysis_period == 'فترة أولى (صباحي)') ? 'selected' : ''; ?>>فترة أولى (صباحي)</option>
                            <option value="فترة ثانية (ظهر)" <?php echo (isset($dialysis_period) && $dialysis_period == 'فترة ثانية (ظهر)') ? 'selected' : ''; ?>>فترة ثانية (ظهر)</option>
                            <option value="فترة ثالثة (مسائي)" <?php echo (isset($dialysis_period) && $dialysis_period == 'فترة ثالثة (مسائي)') ? 'selected' : ''; ?>>فترة ثالثة (مسائي)</option>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label text-secondary">أيام الغسيل الأسبوعية *</label>
                        <select name="dialysis_days" class="form-select" required>
                            <option value="" disabled <?php echo !isset($dialysis_days) || empty($dialysis_days) ? 'selected' : ''; ?>>اختر جدول الأيام</option>
                            <option value="السبت - الاثنين - الأربعاء" <?php echo (isset($dialysis_days) && $dialysis_days == 'السبت - الاثنين - الأربعاء') ? 'selected' : ''; ?>>السبت - الاثنين - الأربعاء</option>
                            <option value="الأحد - الثلاثاء - الخميس" <?php echo (isset($dialysis_days) && $dialysis_days == 'الأحد - الثلاثاء - الخميس') ? 'selected' : ''; ?>>الأحد - الثلاثاء - الخميس</option>
                            <option value="يومين في الأسبوع (حسب التنسيق)" <?php echo (isset($dialysis_days) && $dialysis_days == 'يومين في الأسبوع (حسب التنسيق)') ? 'selected' : ''; ?>>يومين في الأسبوع (حسب التنسيق)</option>
                        </select>
                    </div>
                </div>

                <div class="col-12 text-end mt-4 pt-3" style="border-top: 1px solid #efefef;">
                    <button type="submit" class="btn btn-success px-4" style="background-color: #198754; border: none; margin-left: 10px;">حفظ البيانات</button>
                    <a href="patients_list.php" class="btn btn-secondary px-4" style="background-color: #6c757d; border: none;">إلغاء</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>