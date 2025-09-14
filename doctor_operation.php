<?php
include 'config.php'; 

if (isset($_POST['insert'])) {
    $doctor_name = $_POST['doctor_name'];
    
    $gender = $_POST['gender'];
    $qualification = $_POST['qualification'];
    $date_of_joining = $_POST['date_of_joining'];
    $speciality = $_POST['speciality'];
    $phone_number1 = $_POST['phone_number1'];
    $phone_number2 = $_POST['phone_number2'];
    $medical_license = $_POST['medical_license'];


    $sql = "INSERT INTO Doctor (doctor_name,gender, qualification, date_of_joining, speciality, phone_number1, phone_number2, medical_license) 
            VALUES ('$doctor_name',  '$gender', '$qualification', '$date_of_joining', '$speciality', '$phone_number1', '$phone_number2', '$medical_license')";

    if ($conn->query($sql)) {

        echo "Doctor data inserted successfully.";
    } else {
        
        echo "Error inserting doctor data: " . $conn->error;
    }
}



$conn->close();
?>
