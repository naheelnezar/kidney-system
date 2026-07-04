-- 1. إنشاء قاعدة البيانات (إذا لم تكن موجودة)
CREATE DATABASE IF NOT EXISTS kidney_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kidney_db;

-- 2. إنشاء جدول المشرفين (Admins) لتسجيل دخول مسؤول النظام
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- إدخال حساب أدمن افتراضي تجريبي (اسم المستخدم: admin | كلمة المرور: admin123)
INSERT INTO admins (username, password, full_name) 
VALUES ('admin', 'admin123', 'مسؤول النظام')
ON DUPLICATE KEY UPDATE username=username;


-- 3. إنشاء جدول المرضى (Patients) المحدث والمتوافق مع الواجهات وفترات الغسيل
CREATE TABLE IF NOT EXISTS patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    file_number VARCHAR(50) NOT NULL UNIQUE,                               -- رقم الملف التلقائي (مثال: P123456)
    full_name VARCHAR(255) NOT NULL,                                       -- الاسم الرباعي للمريض
    id_card VARCHAR(50) NOT NULL UNIQUE,                                   -- رقم الهوية الوطنية (9 أرقام)
    birth_date DATE NOT NULL,                                              -- تاريخ الميلاد
    phone VARCHAR(20) DEFAULT NULL,                                        -- رقم الهاتف
    gender ENUM('ذكر', 'أنثى') NOT NULL,                                   -- الجنس
    address TEXT DEFAULT NULL,                                             -- العنوان بالتفصيل
    treatment_type VARCHAR(100) DEFAULT 'غسيل دموي',                       -- نوع العلاج
    dialysis_period TEXT DEFAULT NULL,                                     -- فترة الغسيل (تم تعديلها لـ TEXT لدعم النصوص العربية والأقواس)
    dialysis_days TEXT DEFAULT NULL,                                       -- أيام الغسيل الأسبوعية (تم تعديلها لـ TEXT لدعم الفواصل)
    diagnosis_date DATE DEFAULT NULL,                                      -- تاريخ تشخيص المرض
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP                  -- تاريخ التسجيل في المنظومة
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 4. إنشاء جدول جلسات الغسيل والقياسات الطبية (الوزن والضغط) مربوط بجدول المرضى
CREATE TABLE IF NOT EXISTS dialysis_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,                                               -- معرف المريض الرقمي
    session_date DATE NOT NULL,                                            -- تاريخ الجلسة
    session_time TIME NOT NULL,                                            -- وقت الجلسة
    blood_pressure VARCHAR(20) NOT NULL,                                   -- قياس ضغط الدم (مثال: 120/80)
    weight_before DECIMAL(5,2) NOT NULL,                                   -- الوزن قبل الجلسة (كجم)
    weight_after DECIMAL(5,2) NOT NULL,                                    -- الوزن بعد الجلسة (كجم)
    fluid_removed DECIMAL(5,2) NOT NULL,                                   -- كمية السحب المستهدفة
    heparin_dose VARCHAR(50) NOT NULL,                                     -- جرعة الهيبارين
    notes TEXT DEFAULT NULL,                                               -- ملاحظات طبية إضافية
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE     -- عند حذف المريض تحذف جلساته تلقائياً لحماية النظام
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;