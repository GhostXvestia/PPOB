<?php
include 'config.php';

// Initialize message and alert_class variables
$message = '';
$alert_class = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Create Tarif
    if (isset($_POST['create'])) {
        $daya = $_POST['daya'];
        $tarif = $_POST['tarifperkwh'];
        $sql = "INSERT INTO tarif (daya, tarifperkwh) VALUES ('$daya', '$tarif')";
        if ($conn->query($sql) === TRUE) {
            $message = "Tarif baru berhasil ditambahkan.";
            $alert_class = "alert-success";
        } else {
            $message = "Error: " . $conn->error;
            $alert_class = "alert-danger";
        }
    }

    // Update Tarif
    if (isset($_POST['update'])) {
        $id_tarif = $_POST['id_tarif'];
        $daya = $_POST['daya'];
        $tarif = $_POST['tarifperkwh'];
        $sql = "UPDATE tarif SET daya='$daya', tarifperkwh='$tarif' WHERE id_tarif='$id_tarif'";
        if ($conn->query($sql) === TRUE) {
            $message = "Tarif berhasil diupdate.";
            $alert_class = "alert-success";
        } else {
            $message = "Error: " . $conn->error;
            $alert_class = "alert-danger";
        }
    }

    // Delete Tarif
    if (isset($_POST['delete'])) {
        $id_tarif = $_POST['id_tarif'];
        $sql = "DELETE FROM tarif WHERE id_tarif='$id_tarif'";
        if ($conn->query($sql) === TRUE) {
            $message = "Tarif berhasil dihapus.";
            $alert_class = "alert-success";
        } else {
            $message = "Error: " . $conn->error;
            $alert_class = "alert-danger";
        }
    }
}

// Read Tarif
$sql = "SELECT * FROM tarif";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Tarif</title>
    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <?php if (!empty($message)): ?>
        <div class="alert <?php echo $alert_class; ?>" role="alert">
            <?php echo $message; ?>
        </div>
        <?php endif; ?>

        <h2 class="mb-4">Tambah Tarif Baru</h2>
        <form method="POST" action="">
            <div class="form-group">
                <label for="daya">Daya:</label>
                <input type="text" class="form-control" id="daya" name="daya" required>
            </div>
            <div class="form-group">
                <label for="tarifperkwh">Tarif per KWh:</label>
                <input type="text" class="form-control" id="tarifperkwh" name="tarifperkwh" required>
            </div>
            <button type="submit" class="btn btn-primary" name="create">Tambah</button>
        </form>

        <h2 class="mt-4 mb-4">Data Tarif</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID Tarif</th>
                    <th>Daya</th>
                    <th>Tarif per KWh</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['id_tarif']); ?></td>
                    <td><?php echo htmlspecialchars($row['daya']); ?></td>
                    <td><?php echo htmlspecialchars($row['tarifperkwh']); ?></td>
                    <td>
                        <form method="POST" action="" class="d-inline">
                            <input type="hidden" name="id_tarif" value="<?php echo htmlspecialchars($row['id_tarif']); ?>">
                            <div class="form-group">
                                <input type="text" class="form-control d-inline" name="daya" value="<?php echo htmlspecialchars($row['daya']); ?>" required>
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control d-inline" name="tarifperkwh" value="<?php echo htmlspecialchars($row['tarifperkwh']); ?>" required>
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
