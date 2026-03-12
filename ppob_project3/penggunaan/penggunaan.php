<?php
include 'config.php';

// Initialize message and alert_class variables
$message = '';
$alert_class = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Create Penggunaan
    if (isset($_POST['create'])) {
        $id_pelanggan = $_POST['id_pelanggan'];
        $bulan = $_POST['bulan'];
        $tahun = $_POST['tahun'];
        $meter_awal = $_POST['meter_awal'];
        $meter_ahir = $_POST['meter_ahir'];
        $sql = "INSERT INTO penggunaan (id_pelanggan, bulan, tahun, meter_awal, meter_ahir) VALUES ('$id_pelanggan', '$bulan', '$tahun', '$meter_awal', '$meter_ahir')";
        if ($conn->query($sql) === TRUE) {
            $message = "Penggunaan baru berhasil ditambahkan.";
            $alert_class = "alert-success";
        } else {
            $message = "Error: " . $conn->error;
            $alert_class = "alert-danger";
        }
    }

    // Update Penggunaan
    if (isset($_POST['update'])) {
        $id_penggunaan = $_POST['id_penggunaan'];
        $id_pelanggan = $_POST['id_pelanggan'];
        $bulan = $_POST['bulan'];
        $tahun = $_POST['tahun'];
        $meter_awal = $_POST['meter_awal'];
        $meter_ahir = $_POST['meter_ahir'];
        $sql = "UPDATE penggunaan SET id_pelanggan='$id_pelanggan', bulan='$bulan', tahun='$tahun', meter_awal='$meter_awal', meter_ahir='$meter_ahir' WHERE id_penggunaan='$id_penggunaan'";
        if ($conn->query($sql) === TRUE) {
            $message = "Penggunaan berhasil diupdate.";
            $alert_class = "alert-success";
        } else {
            $message = "Error: " . $conn->error;
            $alert_class = "alert-danger";
        }
    }

    // Delete Penggunaan
    if (isset($_POST['delete'])) {
        $id_penggunaan = $_POST['id_penggunaan'];
        $sql = "DELETE FROM penggunaan WHERE id_penggunaan='$id_penggunaan'";
        if ($conn->query($sql) === TRUE) {
            $message = "Penggunaan berhasil dihapus.";
            $alert_class = "alert-success";
        } else {
            $message = "Error: " . $conn->error;
            $alert_class = "alert-danger";
        }
    }
}

// Read Penggunaan
$sql = "SELECT * FROM penggunaan";
$result = $conn->query($sql);

// Fetch all pelanggan options for the dropdown
$sql_pelanggan = "SELECT * FROM pelanggan";
$pelanggan_result = $conn->query($sql_pelanggan);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Penggunaan</title>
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

        <h2 class="mb-4">Tambah Penggunaan Baru</h2>
        <form method="POST" action="">
            <div class="form-group">
                <label for="id_pelanggan">Pelanggan:</label>
                <select class="form-control" id="id_pelanggan" name="id_pelanggan" required>
                    <?php while ($row_pelanggan = $pelanggan_result->fetch_assoc()): ?>
                        <option value="<?php echo htmlspecialchars($row_pelanggan['id_pelanggan']); ?>">
                            <?php echo htmlspecialchars($row_pelanggan['nama_pelanggan']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="bulan">Bulan:</label>
                <input type="text" class="form-control" id="bulan" name="bulan" required>
            </div>
            <div class="form-group">
                <label for="tahun">Tahun:</label>
                <input type="text" class="form-control" id="tahun" name="tahun" required>
            </div>
            <div class="form-group">
                <label for="meter_awal">Meter Awal:</label>
                <input type="text" class="form-control" id="meter_awal" name="meter_awal" required>
            </div>
            <div class="form-group">
                <label for="meter_ahir">Meter Akhir:</label>
                <input type="text" class="form-control" id="meter_ahir" name="meter_ahir" required>
            </div>
            <button type="submit" class="btn btn-primary" name="create">Tambah</button>
        </form>

        <h2 class="mt-4 mb-4">Data Penggunaan</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID Penggunaan</th>
                    <th>Pelanggan</th>
                    <th>Bulan</th>
                    <th>Tahun</th>
                    <th>Meter Awal</th>
                    <th>Meter Akhir</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['id_penggunaan']); ?></td>
                    <td><?php echo htmlspecialchars($row['id_pelanggan']); ?></td>
                    <td><?php echo htmlspecialchars($row['bulan']); ?></td>
                    <td><?php echo htmlspecialchars($row['tahun']); ?></td>
                    <td><?php echo htmlspecialchars($row['meter_awal']); ?></td>
                    <td><?php echo htmlspecialchars($row['meter_ahir']); ?></td>
                    <td>
                        <form method="POST" action="" class="d-inline">
                            <input type="hidden" name="id_penggunaan" value="<?php echo htmlspecialchars($row['id_penggunaan']); ?>">
                            <div class="form-group">
                                <label for="edit_id_pelanggan">Pelanggan:</label>
                                <select class="form-control mb-2" id="edit_id_pelanggan" name="id_pelanggan" required>
                                    <?php 
                                    $pelanggan_result->data_seek(0); // Reset pointer
                                    while ($row_pelanggan = $pelanggan_result->fetch_assoc()): ?>
                                        <option value="<?php echo htmlspecialchars($row_pelanggan['id_pelanggan']); ?>" <?php echo ($row['id_pelanggan'] == $row_pelanggan['id_pelanggan']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($row_pelanggan['nama_pelanggan']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                                <label for="edit_bulan">Bulan:</label>
                                <input type="text" class="form-control mb-2" id="edit_bulan" name="bulan" value="<?php echo htmlspecialchars($row['bulan']); ?>" required>
                                <label for="edit_tahun">Tahun:</label>
                                <input type="text" class="form-control mb-2" id="edit_tahun" name="tahun" value="<?php echo htmlspecialchars($row['tahun']); ?>" required>
                                <label for="edit_meter_awal">Meter Awal:</label>
                                <input type="text" class="form-control mb-2" id="edit_meter_awal" name="meter_awal" value="<?php echo htmlspecialchars($row['meter_awal']); ?>" required>
                                <label for="edit_meter_ahir">Meter Akhir:</label>
                                <input type="text" class="form-control mb-2" id="edit_meter_ahir" name="meter_ahir" value="<?php echo htmlspecialchars($row['meter_ahir']); ?>" required>
                            </div>
                            <button type="submit" class="btn btn-success mb-2" name="update">Update</button>
                            <button type="submit" class="btn btn-danger mb-2" name="delete">Hapus</button>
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
