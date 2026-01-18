<?php

include('config.php');


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $serviceType = $_POST['serviceType'];
    $appointmentDate = $_POST['appointmentDate'];

    $sql = "INSERT INTO appointments (name, email, phone, service_type, appointment_date) 
            VALUES ('$name', '$email', '$phone', '$serviceType', '$appointmentDate')";

    
    if ($conn->query($sql) === TRUE) {
       
        echo "<script>alert('Appointment booked successfully!');</script>";
        echo "<script>window.location.href = 'dashboard.php';</script>";
    } else {
        
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }

    $conn->close();
}
?>
