<?php
include "config.php";

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    
  
    $sql = "DELETE FROM events WHERE event_id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':id' => $id]);
}


header("Location: show_events.php");
exit(); // ضروري جداً لمنع أي كود آخر من التنفيذ
?>