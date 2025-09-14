<?php
include 'config.php'; 

if (isset($_POST['insert'])) {
    
    $doctor_id = $_POST['doctor_id'];
    $day_of_week = $_POST['day_of_week'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];

  
    $sql = "INSERT INTO DoctorSchedule (doctor_id, day_of_week, start_time, end_time) 
            VALUES ('$doctor_id', '$day_of_week', '$start_time', '$end_time')";

   
    if ($conn->query($sql)) {
        echo "Doctor schedule inserted successfully.";
    } else {
        echo "Error inserting doctor schedule data: " . $conn->error;
    }
}


$conn->close();
?>
