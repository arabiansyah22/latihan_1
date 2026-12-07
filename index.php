
<?php

// Memanggil konfigurasi database
require_once "config/database.php";

// Mengambil seluruh data pengguna
$query = mysqli_query($conn, "SELECT * FROM users");

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Belajar PHP Native</title>
</head>
<body>

    <h1>Data Pengguna</h1>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($query)) : ?>

        <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
        </tr>

        <?php endwhile; ?>

    </table>

</body>
</html>
