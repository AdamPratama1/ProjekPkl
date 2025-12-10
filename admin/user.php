<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "restoran1";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$pesan = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = $conn->real_escape_string($_POST['name']);
    $username = $conn->real_escape_string($_POST['username']);
    $email    = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role     = isset($_POST['role']) ? $_POST['role'] : "customer"; // default customer

    // ✅ sesuaikan jumlah kolom dan value sesuai tabel kamu
    $sql = "INSERT INTO users (name, username, email, password, role, diperbarui_pada) 
            VALUES (?, ?, ?, ?, ?, NOW())";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("sssss", $name, $username, $email, $password, $role);

    if ($stmt->execute()) {
        // ✅ kalau berhasil langsung ke login.php
        header("Location: login.php");
        exit;
    } else {
        $pesan = "<div class='text-red-600 font-medium text-center'>
                    Gagal registrasi: " . $stmt->error . "
                  </div>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="home.css">
    <style>
    table {
        margin: 20px auto;
        border-collapse: collapse;
        width: 98%;
        background-color: #fff;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        overflow: hidden;
    }

    th, td {
        padding: 9px 20px;
        text-align: center;
        border-bottom: 1px solid #f0f0f0;
    }

    th {
        background-color: #007BFF;
        color: white;
        font-weight: 500;
        font-size: 0.9em;
    }

    tr:hover {
        background-color: #f5f5f5;
    }

    tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    td a {
        display: inline-block;
        padding: 6px 12px;
        margin: 0 3px;
        border-radius: 4px;
        text-decoration: none;
        font-size: 0.85em;
        transition: all 0.3s ease;
    }

    td a:first-child {
        background-color: #3498db;
        color: white;
    }

    td a:last-child {
        background-color: #e74c3c;
        color: white;
    }

    td a:hover {
        opacity: 0.9;
        transform: translateY(-1px);
    }

    button a {
        display: inline-block;
        padding: 10px 15px;
        background-color: #2ecc71;
        color: white;
        text-decoration: none;
        border-radius: 4px;
        transition: all 0.3s ease;
    }

    button {
        border: none;
        background: none;
        margin-left: 20px;
        cursor: pointer;
    }

    button a:hover {
        background-color: #27ae60;
    }

    .role-select {
        padding: 5px;
        border-radius: 4px;
        border: 1px solid #ddd;
        background-color: white;
        min-width: 80px;
    }

    .success-message {
        background-color: #d4edda;
        color: #155724;
        padding: 10px;
        border-radius: 4px;
        margin: 10px 20px;
        border: 1px solid #c3e6cb;
    }

    @media (max-width: 768px) {
        th, td {
            padding: 8px 12px;
        }
    }
   </style>       
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Admin Panel</h2>
        </div>
        <div class="sidebar-menu">
            <ul>
                <li><a href="home.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li class="active"><a href="user.php"><i class="fas fa-users"></i> Pengguna</a></li>
                <li><a href="produk.php"><i class="fas fa-box"></i> Produk</a></li>
                <li><a href="verifikasi_pesanan.php"><i class="fas fa-check-circle"></i> Verifikasi</a></li>
                <li><a href="pesanan.php"><i class="fas fa-shopping-cart"></i> Pesanan</a></li>
                <li><a href="ulasan.php"><i class="fas fa-comments"></i> Ulasan</a></li>
                <li><a href="logout_admin.php"><i class="fas fa-sign-out-alt"></i> Keluar</a></li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        <div class="header">
            <div class="header-left">
                <h2>DATA Akun</h2>
            </div>
            <div class="header-right">
                <div class="user-profile">
                    <img src="../logo/logo.png" alt="">
                    <span>Admin</span>
                </div>
            </div>
        </div>
      
        <?php
        if (isset($successMessage)) {
            echo '<div class="success-message">' . htmlspecialchars($successMessage) . '</div>';
        }
        if (isset($errorMessage)) {
            echo '<div class="error-message" style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin: 10px 20px; border: 1px solid #f5c6cb;">' . htmlspecialchars($errorMessage) . '</div>';
        }
        ?>
          
        <button><a href="tambah_user.php"> &nbsp;+ Tambah Akun </a></button>
        <br><br>
        
        <table border="1" cellspacing="0">
            <thead>
                <tr>
                    <th>IdUser</th>
                    <th>Fullname</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Password</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php 
                $query = "SELECT * FROM users ORDER BY id_users ASC";
                $result = mysqli_query($conn, $query);

                if (!$result) {
                    die("Query Error: ".mysqli_errno($conn)." - ".mysqli_error($koneksi));
                }

                while ($row = mysqli_fetch_assoc($result)) {
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['id_users']); ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo substr($row['password'], 0, 10) . '...'; ?></td>
                    <td><?php echo htmlspecialchars($row['role']); ?></td>
                    <td>
                        <a href="hapus_user.php?id_users=<?php echo htmlspecialchars($row['id_users']); ?>" onclick="return confirm('Anda yakin ingin menghapus data ini?')">Hapus</a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>        
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Admin dashboard loaded');
        });

        function confirmRoleChange(selectElement) {
            const form = selectElement.closest('form');
            const selectedRole = selectElement.value;
            const currentUser = selectElement.closest('tr').querySelector('td:nth-child(3)').textContent.trim();
            
            // Simpan nilai sebelumnya
            const previousValue = selectElement.getAttribute('data-previous') || 
                                (selectElement.value === 'Admin' ? 'User' : 'Admin');
            
            if (confirm(`Apakah Anda yakin ingin mengubah role untuk ${currentUser} menjadi ${selectedRole}?`)) {
                // Set attribute untuk tracking
                selectElement.setAttribute('data-previous', selectedRole);
                form.submit();
            } else {
                // Reset ke nilai sebelumnya jika dibatalkan
                selectElement.value = previousValue;
            }
        }

        // Set initial values
        document.addEventListener('DOMContentLoaded', function() {
            const selects = document.querySelectorAll('.role-select');
            selects.forEach(select => {
                select.setAttribute('data-previous', select.value);
            });
        });
    </script>
</body>
</html>