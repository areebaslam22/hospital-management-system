<?php
include 'config.php'; 

if (isset($_POST['insert'])) {
    // Retrieve POST data
    $patient_name = $_POST['patient_name'];
    $appointment_day = $_POST['appointment_day'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];

    // Create the SQL query to insert data into the Appointment table
    $sql = "INSERT INTO Appointment (patient_name, appointment_day, appointment_date, appointment_time) 
            VALUES ('$patient_name', '$appointment_day', '$appointment_date', '$appointment_time')";

    // Execute the SQL query
    if ($conn->query($sql) === TRUE) {
        echo "Appointment data inserted successfully.";
    } else {
        echo "Error inserting appointment data: " . $conn->error;
    }
}

// Close the database connection
$conn->close();
?>
