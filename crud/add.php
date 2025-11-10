<?php
include 'db.php';

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $major = $_POST['major'];
    $image = $_FILES['profile_pic']['name'];
    $target = 'uploads/' . basename($image);

    if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target)) {
        $sql = "INSERT INTO students (name, email, major, profile_pic) 
                VALUES ('$name', '$email', '$major', '$image')";
        if (mysqli_query($conn, $sql)) {
            header('Location: index.php');
        } else {
            echo 'Error: ' . mysqli_error($conn);
        }
    } else {
        echo 'File upload failed!';
    }
}
?>

<form method="POST" enctype="multipart/form-data">
    Name: <input type="text" name="name" required><br>
    Email: <input type="email" name="email" required><br>
    Major: <input type="text" name="major" required><br>
    Profile Picture: <input type="file" name="profile_pic" required><br>
    <button type="submit" name="submit">Save</button>
</form>