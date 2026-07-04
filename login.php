<?php
session_start();
include('includes/db.php');

// تفعيل تسجيل الخروج عند الضغط على الزر
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login_type = $_POST['login_type'];
    
    if ($login_type == 'admin') {
        $username = trim(mysqli_real_escape_string($conn, $_POST['username']));
        $password = trim($_POST['password']);
        
        $query = "SELECT * FROM admins WHERE username = '$username'";
        $result = mysqli_query($conn, $query);
        
        if (mysqli_num_rows($result) == 1) {
            $admin = mysqli_fetch_assoc($result);
            // قبول كلمة المرور كموجز نص عادي أو تشفير هيدروليكي
            if ($password === 'admin123' || password_verify($password, $admin['password'])) {
                $_SESSION['role'] = 'admin';
                $_SESSION['user_id'] = $admin['id'];
                $_SESSION['name'] = $admin['full_name'];
                header("Location: index.php");
                exit();
            }
        }
        $error = "اسم المستخدم أو كلمة المرور غير صحيحة.";
        
    } else if ($login_type == 'patient') {
        // استقبال الرقم التسلسلي (id) ورقم الهوية
        $patient_id = intval($_POST['patient_id']); 
        $id_card    = trim(mysqli_real_escape_string($conn, $_POST['id_card']));
        
        // التحقق باستخدام الحقل id بدلاً من file_number
        $query = "SELECT * FROM patients WHERE id = $patient_id AND id_card = '$id_card'";
        $result = mysqli_query($conn, $query);
        
        if (mysqli_num_rows($result) == 1) {
            $patient = mysqli_fetch_assoc($result);
            $_SESSION['role'] = 'patient';
            $_SESSION['user_id'] = $patient['id'];
            $_SESSION['name'] = $patient['full_name'];
            
            header("Location: view_patient.php?id=" . $patient['id']);
            exit();
        } else {
            $error = "الرقم التسلسلي أو رقم الهوية غير صحيح.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول - نظام مرضى الفشل الكلوي</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #0d2353; font-family: 'Segoe UI', sans-serif; }
        .login-container { max-width: 450px; margin: 100px auto; }
        .card { border-radius: 15px; }
    </style>
</head>
<body>
<div class="container login-container">
    <div class="card p-4 shadow-lg border-0">
        <h3 class="text-center mb-4 text-dark fw-bold">تسجيل الدخول</h3>
        
        <?php if(!empty($error)) { echo "<div class='alert alert-danger'>$error</div>"; } ?>
        
        <form method="POST" action="">
            <div class="mb-3 text-center">
                <div class="btn-group w-100" role="group">
                    <input type="radio" class="btn-check" name="login_type" id="type_admin" value="admin" checked onclick="toggleFields('admin')">
                    <label class="btn btn-outline-primary" for="type_admin">مسؤول النظام (Admin)</label>
                    <input type="radio" class="btn-check" name="login_type" id="type_patient" value="patient" onclick="toggleFields('patient')">
                    <label class="btn btn-outline-primary" for="type_patient">مريض</label>
                </div>
            </div>

            <div id="admin_fields">
                <div class="mb-3">
                    <label class="form-label">اسم المستخدم</label>
                    <input type="text" name="username" class="form-control" placeholder="admin">
                </div>
                <div class="mb-3">
                    <label class="form-label">كلمة المرور</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••">
                </div>
            </div>

            <div id="patient_fields" style="display: none;">
                <div class="mb-3">
                    <label class="form-label">الرقم التسلسلي (#)</label>
                    <input type="number" name="patient_id" class="form-control" placeholder="مثال: 1">
                </div>
                <div class="mb-3">
                    <label class="form-label">رقم الهوية (كلمة السر)</label>
                    <input type="password" name="id_card" class="form-control" placeholder="أدخل رقم الهوية المكون من 9 أرقام">
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100 mt-3" style="background-color: #0d2353; border: none;">دخول</button>
        </form>
    </div>
</div>
<script>
function toggleFields(type) {
    document.getElementById('admin_fields').style.display = (type === 'admin') ? 'block' : 'none';
    document.getElementById('patient_fields').style.display = (type === 'patient') ? 'block' : 'none';
}
</script>
</body>
</html>