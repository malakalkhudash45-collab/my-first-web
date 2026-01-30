<?php require_once 'header.php'; ?>
<?php
$sql = 'SELECT * FROM events ORDER BY event_id DESC';
$sql_preper = $conn->prepare($sql);
$sql_preper->execute();
?>
<div class="container-fluid mt-2">
    <div class="d-flex mt-2"> <span class="fs-4"> Events List </span> </div>
    <hr />
    <div class="row mt-0">
        <div class="col-lg-10">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>Event Name</th>
                        <th>Price</th>
                        <th>Event Image</th>
                        <th colspan="2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $sql_preper->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?php echo $row['ename']; ?></td>
                        <td><?php echo $row['price']; ?></td>
                        <td><img src="images/<?php echo $row['event_image']; ?>" width="50"></td>
                        <td><a href="edit_event.php?id=<?php echo $row['event_id']; ?>" class="btn btn-primary text-light">Edit</a></td>
                        <td><a href="delete_event.php?id=<?php echo $row['event_id']; ?>"class="btn btn-light border">Delete</a></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</main>
<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>