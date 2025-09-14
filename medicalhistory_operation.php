<?php
include 'config.php'; 


if (isset($_POST['insert'])) {
  
    
    $patient_name = $_POST['patient_name'];
    $past_surgeries = $_POST['past_surgeries'];
    $diagnosis_date = $_POST['diagnosis_date'];
    $treatment = $_POST['treatment'];
    $medication = $_POST['medication'];


    $sql = "INSERT INTO MedicalHistory (patient_name, past_surgeries, diagnosis_date, treatment, medication) 
            VALUES ('$patient_name', '$past_surgeries', '$diagnosis_date', '$treatment', '$medication')";

  
    if ($conn->query($sql)) {
        echo "Medical history data inserted successfully.";
    } else {
        echo "Error inserting medical history data: " . $conn->error;
    }
}


$conn->close();
?>
