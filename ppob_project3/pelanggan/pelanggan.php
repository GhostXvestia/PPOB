<?php
include 'config.php';

// Initialize message and alert_class variables
$message = '';
$alert_class = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Create Pelanggan
    if (isset($_POST['create'])) {
        $username = $_POST['username'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hashing password
        $nomor_kwh = $_POST['nomor_kwh'];
        $nama_pelanggan = $_POST['nama_pelanggan'];
        $alamat = $_POST['alamat'];
        $id_tarif = $_POST['id_tarif'];
        $sql = "INSERT INTO pelanggan (username, password, nomor_kwh, nama_pelanggan, alamat, id_tarif) VALUES ('$username', '$password', '$nomor_kwh', '$nama_pelanggan', '$alamat', '$id_tarif')";
        if ($conn->query($sql) === TRUE) {
            $message = "Pelanggan baru berhasil ditambahkan.";
            $alert_class = "alert-success";
        } else {
            $message = "Error: " . $conn->error;
            $alert_class = "alert-danger";
        }
    }

    // Update Pelanggan
    if (isset($_POST['update'])) {
        $id_pelanggan = $_POST['id_pelanggan'];
        $username = $_POST['username'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $nomor_kwh = $_POST['nomor_kwh'];
        $nama_pelanggan = $_POST['nama_pelanggan'];
        $alamat = $_POST['alamat'];
        $id_tarif = $_POST['id_tarif'];
        $sql = "UPDATE pelanggan SET username='$username', password='$password', nomor_kwh='$nomor_kwh', nama_pelanggan='$nama_pelanggan', alamat='$alamat', id_tarif='$id_tarif' WHERE id_pelanggan='$id_pelanggan'";
        if ($conn->query($sql) === TRUE) {
            $message = "Pelanggan berhasil diupdate.";
            $alert_class = "alert-success";
        } else {
            $message = "Error: " . $conn->error;
            $alert_class = "alert-danger";
        }
    }

    // Delete Pelanggan
    if (isset($_POST['delete'])) {
        $id_pelanggan = $_POST['id_pelanggan'];
        $sql = "DELETE FROM pelanggan WHERE id_pelanggan='$id_pelanggan'";
        if ($conn->query($sql) === TRUE) {
            $message = "Pelanggan berhasil dihapus.";
            $alert_class = "alert-success";
        } else {
            $message = "Error: " . $conn->error;
            $alert_class = "alert-danger";
        }
    }
}

// Read Pelanggan
$sql = "SELECT * FROM pelanggan";
$result = $conn->query($sql);

// Fetch all tarif options for the dropdown
$sql_tarif = "SELECT * FROM tarif";
$tarif_result = $conn->query($sql_tarif);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pelanggan</title>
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

        <h2 class="mb-4">Tambah Pelanggan Baru</h2>
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="nomor_kwh">Nomor KWh:</label>
                <input type="text" class="form-control" id="nomor_kwh" name="nomor_kwh" required>
            </div>
            <div class="form-group">
                <label for="nama_pelanggan">Nama Pelanggan:</label>
                <input type="text" class="form-control" id="nama_pelanggan" name="nama_pelanggan" required>
            </div>
            <div class="form-group">
                <label for="alamat">Alamat:</label>
                <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label for="id_tarif">Tarif:</label>
                <select class="form-control" id="id_tarif" name="id_tarif" required>
                    <?php while ($row_tarif = $tarif_result->fetch_assoc()): ?>
                        <option value="<?php echo htmlspecialchars($row_tarif['id_tarif']); ?>">
                            <?php echo htmlspecialchars($row_tarif['daya']); ?> - <?php echo htmlspecialchars($row_tarif['tarifperkwh']); ?> per KWh
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" name="create">Tambah</button>
        </form>

        <h2 class="mt-4 mb-4">Data Pelanggan</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID Pelanggan</th>
                    <th>Username</th>
                    <th>Nomor KWh</th>
                    <th>Nama Pelanggan</th>
                    <th>Alamat</th>
                    <th>Tarif</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['id_pelanggan']); ?></td>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td><?php echo htmlspecialchars($row['nomor_kwh']); ?></td>
                    <td><?php echo htmlspecialchars($row['nama_pelanggan']); ?></td>
                    <td><?php echo htmlspecialchars($row['alamat']); ?></td>
                    <td><?php echo htmlspecialchars($row['id_tarif']); ?></td>
                    <td>
                        <form method="POST" action="" class="d-inline">
                            <input type="hidden" name="id_pelanggan" value="<?php echo htmlspecialchars($row['id_pelanggan']); ?>">
                            <div class="form-group">
                                <input type="text" class="form-control mb-2" name="username" value="<?php echo htmlspecialchars($row['username']); ?>" required>
                                <input type="password" class="form-control mb-2" name="password" placeholder="Password">
                                <input type="text" class="form-control mb-2" name="nomor_kwh" value="<?php echo htmlspecialchars($row['nomor_kwh']); ?>" required>
                                <input type="text" class="form-control mb-2" name="nama_pelanggan" value="<?php echo htmlspecialchars($row['nama_pelanggan']); ?>" required>
                                <textarea class="form-control mb-2" name="alamat" rows="2" required><?php echo htmlspecialchars($row['alamat']); ?></textarea>
                                <select class="form-control mb-2" name="id_tarif" required>
                                    <?php 
                                    $tarif_result->data_seek(0); // Reset pointer
                                    while ($row_tarif = $tarif_result->fetch_assoc()): ?>
                                        <option value="<?php echo htmlspecialchars($row_tarif['id_tarif']); ?>" <?php echo ($row['id_tarif'] == $row_tarif['id_tarif']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($row_tarif['daya']); ?> - <?php echo htmlspecialchars($row_tarif['tarifperkwh']); ?> per KWh
                                        </option>
                                    <?php endwhile; ?>
                                </select>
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
