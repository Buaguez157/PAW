<?php
include 'db.php';

$id = $_GET['id'];
$sql = "SELECT * FROM students WHERE id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $major = $_POST['major'];

    // Cek apakah file baru diupload
    if ($_FILES['profile_pic']['name']) {
        $image = $_FILES['profile_pic']['name'];
        $target = 'uploads/' . basename($image);
        if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target)) {
            // Hapus file lama
            if ($row['profile_pic'] && file_exists('uploads/'.$row['profile_pic'])) {
                unlink('uploads/'.$row['profile_pic']);
            }
        }
    } else {
        $image = $row['profile_pic'];
    }

    $update = "UPDATE students SET name='$name', email='$email', major='$major', profile_pic='$image' WHERE id=$id";
    if (mysqli_query($conn, $update)) {
        header('Location: index.php');
    } else {
        echo 'Error: ' . mysqli_error($conn);
    }
}
?>

<form method="POST" enctype="multipart/form-data">
    Nama: <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br>
    Email: <input type="email" name="email" value="<?php echo $row['email']; ?>" required><br>
    Jurusan: <input type="text" name="major" value="<?php echo $row['major']; ?>" required><br>
    Foto Profil: <input type="file" name="profile_pic"><br>
    <img src="uploads/<?php echo $row['profile_pic']; ?>" width="80"><br>
    <button type="submit" name="submit">Update</button>
</form>