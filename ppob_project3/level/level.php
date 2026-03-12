<?php
include 'config.php';

// Create Level
if (isset($_POST['create'])) {
    $nama_level = $_POST['nama_level'];
    $sql = "INSERT INTO level (nama_level) VALUES ('$nama_level')";
    if ($conn->query($sql) === TRUE) {
        $message = "Level baru berhasil ditambahkan.";
        $alert_class = "alert-success";
    } else {
        $message = "Error: " . $sql . "<br>" . $conn->error;
        $alert_class = "alert-danger";
    }
}

// Update Level
if (isset($_POST['update'])) {
    $id_level = $_POST['id_level'];
    $nama_level = $_POST['nama_level'];
    $sql = "UPDATE level SET nama_level='$nama_level' WHERE id_level='$id_level'";
    if ($conn->query($sql) === TRUE) {
        $message = "Level berhasil diupdate.";
        $alert_class = "alert-success";
    } else {
        $message = "Error: " . $sql . "<br>" . $conn->error;
        $alert_class = "alert-danger";
    }
}

// Delete Level
if (isset($_POST['delete'])) {
    $id_level = $_POST['id_level'];
    $sql = "DELETE FROM level WHERE id_level='$id_level'";
    if ($conn->query($sql) === TRUE) {
        $message = "Level berhasil dihapus.";
        $alert_class = "alert-success";
    } else {
        $message = "Error: " . $sql . "<br>" . $conn->error;
        $alert_class = "alert-danger";
    }
}

// Read Level
$sql = "SELECT * FROM level";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Level</title>
    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <?php if (isset($message)): ?>
        <div class="alert <?php echo $alert_class; ?>" role="alert">
            <?php echo $message; ?>
        </div>
        <?php endif; ?>

        <h2 class="mb-4">Tambah Level Baru</h2>
        <form method="POST" action="">
            <div class="form-group">
                <label for="nama_level">Nama Level:</label>
                <input type="text" class="form-control" id="nama_level" name="nama_level" required>
            </div>
            <button type="submit" class="btn btn-primary" name="create">Tambah</button>
        </form>

        <h2 class="mt-4 mb-4">Data Level</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID Level</th>
                    <th>Nama Level</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id_level']; ?></td>
                    <td><?php echo $row['nama_level']; ?></td>
                    <td>
                        <form method="POST" action="" class="d-inline">
                            <input type="hidden" name="id_level" value="<?php echo $row['id_level']; ?>">
                            <div class="form-group">
                                <input type="text" class="form-control d-inline" name="nama_level" value="<?php echo $row['nama_level']; ?>" required>
                            </div>
                            <button type="submit" class="btn btn-success" name="update">Update</button>
                            <button type="submit" class="btn btn-danger" name="delete">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

<?php
$conn->close();
?>
