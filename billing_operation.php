<?php
include 'config.php'; 


if (isset($_POST['insert'])) {
   
    $patient_id = $_POST['patient_id'];
    $patient_name = $_POST['patient_name'];
    $appointment_id = $_POST['appointment_id'];
    $total_amount = $_POST['total_amount'];
    $date_issued = $_POST['date_issued'];
    $payment_status = $_POST['payment_status'];
    $payment_method = $_POST['payment_method'];

    
    $sql = "INSERT INTO Billing ( patient_id, patient_name, appointment_id, total_amount, date_issued, payment_status, payment_method) 
            VALUES ( '$patient_id', '$patient_name', '$appointment_id', '$total_amount', '$date_issued', '$payment_status', '$payment_method')";

    if ($conn->query($sql)) {
        echo "Billing data inserted successfully.";
    } else {
        echo "Error inserting billing data: " . $conn->error;
    }
}


$conn->close();
?>
