<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $id = $_POST['id'];
    $class = $_POST['class'];

    // Store data in session
    $_SESSION['name'] = $name;
    $_SESSION['age'] = $age;
    $_SESSION['gender'] = $gender;
    $_SESSION['id'] = $id;
    $_SESSION['class'] = $class;

    // Redirect to display page
    header("Location: papar.php");
    exit();

} else {
    // If the request method is not POST, redirect back to the form
    header("Location: index.php");
    exit();
}
?>