<?php
include "config.php";
session_start();

if (isset($_POST['confirm'])) {
    // 1. استلام البيانات وتنظيفها من أي مسافات زائدة
    $party_id    = $_POST['event_id'];
    $customer_id = $_POST['customer_id'];
    $event_date  = $_POST['event_date'];
    $event_time  = $_POST['event_time'];
    $guests      = (int)$_POST['guests'];
    $notes       = htmlspecialchars($_POST['notes']); // حماية من أكواد HTML الخبيثة

    // --- بداية الـ PHP Validation ---

    // أ) التحقق من أن الحقول المطلوبة ليست فارغة
    if (empty($event_date) || empty($event_time) || empty($guests)) {
        die("<script>alert('خطأ: يرجى ملء جميع الحقول الإجبارية!'); window.history.back();</script>");
    }

    // ب) التحقق من التاريخ (لا يكون قديماً ولا يتجاوز 5 سنوات)
    $today = date("Y-m-d");
    $maxDate = date("Y-m-d", strtotime("+5 years"));

    if ($event_date < $today) {
        die("<script>alert('خطأ: لا يمكن اختيار تاريخ قديم!'); window.history.back();</script>");
    }
    if ($event_date > $maxDate) {
        die("<script>alert('خطأ: لا يمكن الحجز لتاريخ يتجاوز 5 سنوات!'); window.history.back();</script>");
    }

    // ج) التحقق من الوقت (منع ما بعد 12 ليلاً)
    $hour = (int)date("H", strtotime($event_time));
    if ($hour >= 0 && $hour < 6) {
        die("<script>alert('خطأ: الحجوزات غير متاحة بعد الساعة 12 ليلاً!'); window.history.back();</script>");
    }

    // د) التحقق من عدد الضيوف
    if ($guests <= 0) {
        die("<script>alert('خطأ: يجب أن يكون عدد الضيوف 1 على الأقل!'); window.history.back();</script>");
    }

    // --- نهاية الـ PHP Validation ---

    // 2. إذا نجح التحقق، نبدأ عملية الإدخال في قاعدة البيانات
    $sql = "INSERT INTO booking (customer_id, event_id, event_date, event_time, guests, notes) 
            VALUES (:customer_id, :event_id, :event_date, :event_time, :guests, :notes)";
    
    try {
        $stmt = $conn->prepare($sql);
        $data = [
            ':customer_id' => $customer_id,
            ':event_id'    => $party_id,
            ':event_date'  => $event_date,
            ':event_time'  => $event_time,
            ':guests'      => $guests,
            ':notes'       => $notes
        ];

        if ($stmt->execute($data)) {
            echo "<script>alert('تم الحجز بنجاح!'); window.location.href='index.php';</script>";
            session_destroy(); // إنهاء الجلسة بعد النجاح
        }
    } catch (PDOException $e) {
        // إذا حدث خطأ Foreign Key (مثل 1452) سيظهر هنا بشكل أرتب
        echo "خطأ في قاعدة البيانات: " . $e->getMessage();
    }
}
?>