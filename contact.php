<?php
include 'config.php';

if (isset($_POST['send'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $mail = $conn->real_escape_string($_POST['mail']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO contact (name, mail, phone, message) VALUES ('$name', '$mail', '$phone', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "Message sent successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
