<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $email    = trim($_POST["email"]);
    $suggest  = trim($_POST["suggest"]);

    if (empty($username) || empty($email) || empty($suggest)) {
        header("Location: Contact.php?msg=Enter all the fields&status=error");
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: Contact.php?msg=Invalid email address&status=error");
    }
    else {
        header("Location: Contact.php?msg=Thank you for your response&status=success");
    }
}
?>
