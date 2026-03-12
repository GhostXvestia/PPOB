<?php
include 'config.php';

// Fungsi untuk menampilkan pesan error
function showError($message) {
    echo "<div class='alert alert-danger'>$message</div>";
}

// Fungsi untuk menampilkan pesan sukses
function showSuccess($message) {
    echo "<div class='alert alert-success'>$message</div>";
}

// Create Admin
if (isset($_POST['create'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $nama_admin = $_POST['nama_admin'];
    $id_level = $_POST['id_level'];
    
    // Validasi input
    if (empty($username) || empty($password) || empty($nama_admin) || empty($id_level)) {
        showError("Semua field harus diisi.");
    } else {
        $sql = "INSERT INTO admin (username, password, nama_admin, id_level) VALUES ('$username', '$password', '$nama_admin', '$id_level')";
        if ($conn->query($sql) === TRUE) {
            showSuccess("Admin baru berhasil ditambahkan.");
        } else {
            showError("Error: " . $sql . "<br>" . $conn->error);
        }
    }
}

// Update Admin
if (isset($_POST['update'])) {
    $id_admin = $_POST['id_admin'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $nama_admin = $_POST['nama_admin'];
    $id_level = $_POST['id_level'];
    
    // Validasi input
    if (empty($id_admin) || empty($username) || empty($password) || empty($nama_admin) || empty($id_level)) {
        showError("Semua field harus diisi.");
    } else {
        $sql = "UPDATE admin SET username='$username', password='$password', nama_admin='$nama_admin', id_level='$id_level' WHERE id_admin='$id_admin'";
        if ($conn->query($sql) === TRUE) {
            showSuccess("Admin berhasil diupdate.");
        } else {
            showError("Error: " . $sql . "<br>" . $conn->error);
        }
    }
}

// Delete Admin
if (isset($_POST['delete'])) {
    $id_admin = $_POST['id_admin'];
    
    // Validasi input
    if (empty($id_admin)) {
        showError("ID Admin tidak valid.");
    } else {
        $sql = "DELETE FROM admin WHERE id_admin='$id_admin'";
        if ($conn->query($sql) === TRUE) {
            showSuccess("Admin berhasil dihapus.");
        } else {
            showError("Error: " . $sql . "<br>" . $conn->error);
        }
    }
}

// Read Admin
$sql = "SELECT admin.*, level.nama_level FROM admin JOIN level ON admin.id_level = level.id_level";
$result = $conn->query($sql);

// Fetch all level options for the dropdown
$sql_level = "SELECT * FROM level";
$level_result = $conn->query($sql_level);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Admin</title>
    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Tambah Admin Baru</h2>
        <form method="POST" action="" class="mb-4">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="nama_admin">Nama Admin</label>
                <input type="text" id="nama_admin" name="nama_admin" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="id_level">Level</label>
                <select id="id_level" name="id_level" class="form-control" required>
                    <?php 
                    if ($level_result->num_rows > 0) {
                        while ($row_level = $level_result->fetch_assoc()): ?>
                            <option value="<?php echo $row_level['id_level']; ?>"><?php echo $row_level['nama_level']; ?></option>
                        <?php endwhile;
                    } else {
                        echo "<option value=''>Tidak ada level</option>";
                    } ?>
                </select>
            </div>
            <button type="submit" name="create" class="btn btn-primary">Tambah</button>
        </form>
        
        <h2>Data Admin</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID Admin</th>
                    <th>Username</th>
                    <th>Nama Admin</th>
                    <th>Level</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id_admin']; ?></td>
                        <td><?php echo $row['username']; ?></td>
                        <td><?php echo $row['nama_admin']; ?></td>
                        <td><?php echo $row['nama_level']; ?></td>
                        <td>
                            <form method="POST" action="">
                                <input type="hidden" name="id_admin" value="<?php echo $row['id_admin']; ?>">
                                <div class="form-group">
                                    <label for="update_username_<?php echo $row['id_admin']; ?>">Username</label>
                                    <input type="text" id="update_username_<?php echo $row['id_admin']; ?>" name="username" value="<?php echo $row['username']; ?>" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="update_password_<?php echo $row['id_admin']; ?>">Password</label>
                                    <input type="password" id="update_password_<?php echo $row['id_admin']; ?>" name="password" value="<?php echo $row['password']; ?>" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="update_nama_admin_<?php echo $row['id_admin']; ?>">Nama Admin</label>
                                    <input type="text" id="update_nama_admin_<?php echo $row['id_admin']; ?>" name="nama_admin" value="<?php echo $row['nama_admin']; ?>" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="update_id_level_<?php echo $row['id_admin']; ?>">Level</label>
                                    <select id="update_id_level_<?php echo $row['id_admin']; ?>" name="id_level" class="form-control" required>
                                        <?php 
                                        $level_result->data_seek(0); // Reset pointer
                                        while ($row_level = $level_result->fetch_assoc()): ?>
                                            <option value="<?php echo $row_level['id_level']; ?>" <?php echo ($row['id_level'] == $row_level['id_level']) ? 'selected' : ''; ?>>
                                                <?php echo $row_level['nama_level']; ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <button type="submit" name="update" class="btn btn-warning">Update</button>
                                <button type="submit" name="delete" class="btn btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">Tidak ada data admin.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

<?php
$conn->close();
?>
