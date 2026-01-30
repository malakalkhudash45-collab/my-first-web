<?php include'header.php';?>
<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if(isset($_POST['save'])) {
        try {
            $ename = trim($_POST['ename']);
            $price = trim($_POST['price']);
            $event_image = $_FILES['event_image']['name'];
            $pathfrom = $_FILES['event_image']['tmp_name'];
            $pathto = 'images/'.$event_image;

            if(move_uploaded_file($pathfrom, $pathto)) {
                $sql = "INSERT INTO events (ename, price, event_image) VALUES (:ename, :price, :event_image)"; 
                $preper_sql = $conn->prepare($sql);
                $data = [':ename' => $ename, ':price' => $price, ':event_image' => $event_image];
                $preper_sql->execute($data);
                $message = "Success! Event was Saved";
                $type = "success";
            }
        } catch(PDOException $e) {
            $message = "Failed! ".$e->getMessage();
            $type = "danger";
        }
    }
}
?>
<div class="container-fluid mt-2">
    <div class="d-flex mt-2"> <span class="fs-4"> Event Form </span> </div>
    <hr />
    <div class="row mt-0">
        <div class="col-lg-10">
            <?php if(isset($message)): ?>
                <div class='alert alert-<?php echo $type; ?> alert-dismissible fade show' role='alert'>
                    <strong><?php echo $message; ?></strong>
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>
            <?php endif; ?>
            <div class="card text-muted">
                <div class="card-header">Add New Event</div>
                <div class="card-body">
                    <form action="" method="post" enctype="multipart/form-data">
                        <div class="mb-3 mt-3">
                            <label>Event Name:</label>
                            <input type="text" class="form-control" name="ename" placeholder="ex: Wedding Party">
                        </div>
                        <div class="mb-3">
                            <label>Price:</label>
                            <input type="number" class="form-control" name="price" placeholder="ex: 500">
                        </div>
                        <div class="mb-3">
                            <label>Event Image:</label>
                            <input type="file" class="form-control" name="event_image">
                        </div>
                        <button type="submit" class="btn btn-primary" name="save">Save Data</button>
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