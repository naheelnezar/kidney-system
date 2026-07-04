<?php 
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
include('includes/db.php'); 
$count_query = "SELECT COUNT(*) as total FROM patients";
$count_result = mysqli_query($conn, $count_query);
$count_data = mysqli_fetch_assoc($count_result);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body style="background-color: #f4f6f9;">
    <?php include('includes/sidebar.php'); ?>
    <div style="margin-right: 280px; padding: 30px;">
        <h2 class="mb-4">مرحباً بك، <?php echo $_SESSION['name']; ?> 👋</h2>
        <div class="row">
            <div class="col-md-4">
                <div class="card text-center bg-white shadow-sm p-4 border-0" style="border-radius: 10px;">
                    <h5 class="text-muted">إجمالي المرضى المسجلين</h5>
                    <h1 class="text-primary font-weight-bold" style="font-size: 48px;"><?php echo $count_data['total']; ?></h1>
                </div>
            </div>
        </div>
    </div>
</body>
</html>