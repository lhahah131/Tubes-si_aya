<?php
include "koneksi.php";

$name = $_POST['name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$query = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";

if ($conn->query($query)) {
    header("Location: index.php");
} else {
    echo "Gagal menyimpan data!";
}
?>