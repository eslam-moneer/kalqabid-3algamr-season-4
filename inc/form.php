<?php


$firstname = $_POST['firstname'] ?? '';
$lastname  = $_POST['lastname'] ?? '';
$email     = $_POST['email'] ?? '';

$message = "";

if (isset($_POST['submit'])) {

    $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $lastname  = mysqli_real_escape_string($conn, $_POST['lastname']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);

   
    if (empty($firstname) || empty($lastname) || empty($email)) {
        $message = "⚠️ All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "⚠️ Invalid email format.";
    } else {
      
        $check_sql = "SELECT id FROM users WHERE email = '$email' LIMIT 1";
        $check_result = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_result) > 0) {
            $message = "⚠️ This email is already registered.";
        } else {
     
            $sql = "INSERT INTO users (firstname, lastname, email) 
                    VALUES ('$firstname', '$lastname', '$email')";

            if (mysqli_query($conn, $sql)) {
                $message = "✅ New record created successfully!";
            } else {
                $message = "❌ Error: " . mysqli_error($conn);
            }
        }
    }
}
?>
