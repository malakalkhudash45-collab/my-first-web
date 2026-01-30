<?php include'header.php';?>
 
<?php
// 1. جلب البيانات الحالية بناءً على المعرف ID المرسل في الرابط
$id = $_GET['id'];
$sql = 'SELECT * FROM events WHERE event_id = :id';
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if(isset($_POST['update'])) {
        $ename = $_POST['ename'];
        $price = $_POST['price'];
        $event_image = $_POST['h_event_image']; // الصورة القديمة كافتراض

        // إذا اختار المستخدم صورة جديدة
        if($_FILES['event_image']['name'] != ""){
            $pathfrom = $_FILES['event_image']['tmp_name'];
            $event_image = $_FILES['event_image']['name'];
            $pathto = 'images/' . $event_image;
            move_uploaded_file($pathfrom, $pathto);
        }

        $sql2 = 'UPDATE events SET ename=:ename, price=:price, event_image=:event_image WHERE event_id=:id';
        $stmt2 = $conn->prepare($sql2);
        $stmt2->execute([
            ':ename' => $ename,
            ':price' => $price,
            ':event_image' => $event_image,
            ':id' => $id
        ]);
        
        // التوجه لصفحة العرض بعد النجاح
        echo "<script>window.location.href='show_events.php';</script>";
    }
}
?>

<div class="container-fluid mt-3">
    <div class="d-flex mt-2"> <span class="fs-4"> Edit Event </span> </div>
    <hr />

    <div class="row mt-0">
        <div class="col-lg-10">
            <div class="card text-muted">
                <div class="card-header">Edit Event Details</div>
                <div class="card-body">
                    <form action="" method="post" enctype="multipart/form-data">
                        <div class="mb-3 mt-3">
                            <label>Event Name:</label>
                            <input type="text" class="form-control" name="ename" 
                                   value="<?php echo $row['ename']; ?>"> 
                        </div>

                        <div class="mb-3">
                            <label>Price:</label>
                            <input type="number" class="form-control" name="price" 
                                   value="<?php echo $row['price']; ?>">
                        </div>

                        <div class="d-flex align-items-center mb-3">
                            <div class="mb-3 flex-grow-1 me-3">
                                <label>Event Image:</label>
                                <input type="file" class="form-control" name="event_image">
                                <input type="hidden" name="h_event_image" value="<?php echo $row['event_image']; ?>">
                            </div>
                            <div class="flex-shrink-0">
                                <img class="img-fluid rounded border" src="images/<?php echo $row['event_image']; ?>" width="100px" />
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" name="update">Update Data</button>
                        <a href="show_events.php" class="btn btn-light border">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</main>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>