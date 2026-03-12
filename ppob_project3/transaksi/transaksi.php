<?php
include 'config.php';

// Aktifkan error reporting
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// Inisialisasi variabel untuk pesan dan kelas alert
$message = '';
$alert_class = '';

// Cek jika ada request POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Operasi untuk menambah, memperbarui, atau menghapus transaksi
    if (isset($_POST['action'])) {
        $id_transaksi = $_POST['id_transaksi'] ?? null;
        $id_pelanggan = $_POST['id_pelanggan'];
        $id_penggunaan = $_POST['id_penggunaan'];
        $bulan = $_POST['bulan'];
        $tahun = $_POST['tahun'];
        $jumlah_meter = $_POST['jumlah_meter'];
        $status = $_POST['status'];

        // SQL berdasarkan jenis aksi
        if ($_POST['action'] == 'create') {
            $stmt = $conn->prepare("INSERT INTO transaksi (id_pelanggan, id_penggunaan, bulan, tahun, jumlah_meter, status) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iiisis", $id_pelanggan, $id_penggunaan, $bulan, $tahun, $jumlah_meter, $status);
            $message = "Transaksi baru berhasil ditambahkan.";
        } elseif ($_POST['action'] == 'update') {
            $stmt = $conn->prepare("UPDATE transaksi SET bulan=?, tahun=?, jumlah_meter=?, status=? WHERE id_transaksi=?");
            $stmt->bind_param("iissi", $bulan, $tahun, $jumlah_meter, $status, $id_transaksi);
            $message = "Transaksi berhasil diupdate.";
        } elseif ($_POST['action'] == 'delete') {
            $stmt = $conn->prepare("DELETE FROM transaksi WHERE id_transaksi=?");
            $stmt->bind_param("i", $id_transaksi);
            $message = "Transaksi berhasil dihapus.";
        }

        // Eksekusi perintah SQL dan cek hasilnya
        if ($stmt->execute()) {
            $alert_class = "alert-success";
        } else {
            $message = "Error: " . $stmt->error;
            $alert_class = "alert-danger";
        }
        $stmt->close();
    }
}

// Ambil data transaksi
$result = $conn->query("SELECT * FROM transaksi");

// Ambil data pelanggan dan penggunaan untuk dropdown
$pelanggan_result = $conn->query("SELECT * FROM pelanggan");
$penggunaan_result = $conn->query("SELECT * FROM penggunaan");
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Transaksi</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <?php if ($message): ?>
        <div class="alert <?php echo $alert_class; ?>" role="alert">
            <?php echo $message; ?>
        </div>
        <?php endif; ?>

        <!-- Form untuk Tambah Transaksi -->
        <h2 class="mb-4">Tambah Transaksi Baru</h2>
        <form method="POST" action="">
            <input type="hidden" name="action" value="create">
            <div class="form-group">
                <label for="id_pelanggan">Pelanggan:</label>
                <select class="form-control" id="id_pelanggan" name="id_pelanggan" required>
                    <?php while ($row = $pelanggan_result->fetch_assoc()): ?>
                        <option value="<?php echo $row['id_pelanggan']; ?>"><?php echo $row['nama_pelanggan']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="id_penggunaan">Penggunaan:</label>
                <select class="form-control" id="id_penggunaan" name="id_penggunaan" required>
                    <?php while ($row = $penggunaan_result->fetch_assoc()): ?>
                        <option value="<?php echo $row['id_penggunaan']; ?>"><?php echo $row['id_penggunaan']; ?></option>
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
                <label for="jumlah_meter">Jumlah Meter:</label>
                <input type="text" class="form-control" id="jumlah_meter" name="jumlah_meter" required>
            </div>
            <div class="form-group">
                <label for="status">Status:</label>
                <select class="form-control" id="status" name="status" required>
                    <option value="belum">Belum Dibayar</option>
                    <option value="dibayar">Dibayar</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Tambah</button>
        </form>

        <!-- Tabel Data Transaksi -->
        <h2 class="mt-4 mb-4">Data Transaksi</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID Transaksi</th>
                    <th>ID Pelanggan</th>
                    <th>ID Penggunaan</th>
                    <th>Bulan</th>
                    <th>Tahun</th>
                    <th>Jumlah Meter</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id_transaksi']; ?></td>
                    <td><?php echo $row['id_pelanggan']; ?></td>
                    <td><?php echo $row['id_penggunaan']; ?></td>
                    <td><?php echo $row['bulan']; ?></td>
                    <td><?php echo $row['tahun']; ?></td>
                    <td><?php echo $row['jumlah_meter']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                    <td>
                        <form method="POST" action="" class="d-inline">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id_transaksi" value="<?php echo $row['id_transaksi']; ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                        <button class="btn btn-warning btn-sm" onclick="showUpdateForm(<?php echo htmlspecialchars(json_encode($row)); ?>)">Update</button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- Form Update -->
        <div id="update-form" class="mt-4" style="display:none;">
            <h2 class="mb-4">Update Transaksi</h2>
            <form method="POST" action="">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id_transaksi" id="update-id_transaksi">
                <div class="form-group">
                    <label for="update-bulan">Bulan:</label>
                    <input type="text" class="form-control" id="update-bulan" name="bulan" required>
                </div>
                <div class="form-group">
                    <label for="update-tahun">Tahun:</label>
                    <input type="text" class="form-control" id="update-tahun" name="tahun" required>
                </div>
                <div class="form-group">
                    <label for="update-jumlah_meter">Jumlah Meter:</label>
                    <input type="text" class="form-control" id="update-jumlah_meter" name="jumlah_meter" required>
                </div>
                <div class="form-group">
                    <label for="update-status">Status:</label>
                    <select class="form-control" id="update-status" name="status" required>
                        <option value="belum">Belum Dibayar</option>
                        <option value="dibayar">Dibayar</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </div>

        <script>
            // Function untuk menampilkan form update dengan data transaksi
            function showUpdateForm(data) {
                document.getElementById('update-id_transaksi').value = data.id_transaksi;
                document.getElementById('update-bulan').value = data.bulan;
                document.getElementById('update-tahun').value = data.tahun;
                document.getElementById('update-jumlah_meter').value = data.jumlah_meter;
                document.getElementById('update-status').value = data.status;
                document.getElementById('update-form').style.display = 'block';
            }
        </script>
    </div>
</body>
</html>
