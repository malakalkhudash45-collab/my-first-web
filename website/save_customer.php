<?php
include "config.php";
session_start();

if (isset($_POST['signin'])) {
    // 1. استلام البيانات وتنظيفها
    $event_id = $_POST['event_id']; 
    $cname    = trim($_POST['cname']);
    $phone    = trim($_POST['phone']);
    $email    = trim($_POST['email']);

    // --- بداية الـ PHP Validation لبيانات العميل ---

    // أ) التحقق من أن رقم الحفلة موجود (لحل مشكلة Foreign Key 1452)
    if (empty($event_id)) {
        die("<script>alert('خطأ: لم يتم تحديد رقم الحفلة! يرجى العودة للرئيسية.'); window.location.href='index.php';</script>");
    }

    // ب) التحقق من الاسم (لا يقل عن 3 أحرف)
    if (empty($cname) || strlen($cname) < 3) {
        die("<script>alert('خطأ: يرجى إدخال اسم كامل صحيح!'); window.history.back();</script>");
    }

    // ج) التحقق من رقم الهاتف (يحتوي على أرقام فقط وطول مناسب)
    if (empty($phone) || !is_numeric($phone) || strlen($phone) < 9) {
        die("<script>alert('خطأ: يرجى إدخال رقم هاتف صحيح!'); window.history.back();</script>");
    }

    // د) التحقق من الإيميل (إذا تم إدخاله)
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("<script>alert('خطأ: صيغة البريد الإلكتروني غير صحيحة!'); window.history.back();</script>");
    }

    // --- نهاية الـ PHP Validation ---

    // 2. إذا نجح التحقق، نبدأ عملية الحفظ في جدول customer
    try {
        $sql = "INSERT INTO customer (cname, phone, email) VALUES (:cname, :phone, :email)";
        $stmt = $conn->prepare($sql);
        
        $data = [
            ':cname' => $cname,
            ':phone' => $phone,
            ':email' => $email
        ];

        if ($stmt->execute($data)) {
            // جلب ID العميل الذي تم إنشاؤه الآن لتخزينه في الجلسة
            $last_id = $conn->lastInsertId();
            
            $_SESSION['customer_id'] = $last_id;
            $_SESSION['event_id']    = $event_id;

            // الانتقال لصفحة الحجز
            header("Location: booking.php");
            exit();
        }
    } catch (PDOException $e) {
        echo "خطأ في التسجيل: " . $e->getMessage();
    }
}
?>