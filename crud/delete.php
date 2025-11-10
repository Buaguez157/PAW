<?php
include 'db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('ID tidak valid.');
}

$id = (int) $_GET['id'];

// Konfirmasi sebelum hapus (misalnya pakai parameter ?confirm=yes)
if (!isset($_GET['confirm']) || $_GET['confirm'] !== 'yes') {
    echo "
        <h3>Yakin ingin menghapus data ini?</h3>
        <a href='?id=$id&confirm=yes'>Ya, hapus</a> |
        <a href='index.php'>Batal</a>
    ";
    exit;
}

// Ambil nama file
$sql = "SELECT profile_pic FROM students WHERE id = $id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) === 0) {
    die('Data tidak ditemukan.');
}

$row = mysqli_fetch_assoc($result);

// Hapus file kalau ada
if (!empty($row['profile_pic']) && file_exists('uploads/' . $row['profile_pic'])) {
    unlink('uploads/' . $row['profile_pic']);
}

// Hapus data dari database
$delete = "DELETE FROM students WHERE id = $id";
if (mysqli_query($conn, $delete)) {
    header('Location: index.php?msg=deleted');
    exit;
} else {
    echo 'Error: ' . mysqli_error($conn);
}
?>