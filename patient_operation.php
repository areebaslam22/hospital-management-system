<?php
include 'config.php'; 


if (isset($_POST['insert'])) {
    
    
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $age = $_POST['age'];
    $blood_group = $_POST['blood_group'];
    $gender = $_POST['gender'];
    $phone_number = $_POST['phone_number'];
    $dob = $_POST['dob'];
    $entry_date = $_POST['entry_date'];

    $sql = "INSERT INTO Patient ( first_name, last_name, age, blood_group, gender, phone_number, dob, entry_date) 
            VALUES ( '$first_name', '$last_name', '$age', '$blood_group', '$gender', '$phone_number', '$dob', '$entry_date')";

    if ($conn->query($sql)) {

        echo "Patient data inserted successfully.";

    } else {

        echo "Error inserting patient data.";
    }
}
if (isset($_POST['update'])) {
    
    $patient_Id = $_POST['patient_Id'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $age = $_POST['age'];
    $blood_group = $_POST['blood_group'];
    $gender = $_POST['gender'];
    $phone_number = $_POST['phone_number'];
    $dob = $_POST['dob'];
    $entry_date = $_POST['entry_date'];

    $sql = "update patient set first_name = '$first_name',last_name='$last_name',
                age = '$age',blood_group = '$blood_group',gender = '$gender',phone_number='$phone_number',
                dob = '$dob',entry_date= '$entry_date' where patient_Id = 'patient_Id';";

    if ($conn->query($sql)) {

        echo "Patient data updated successfully.";

    } else {

        echo "Error updating patient data.";
    }
}
if (isset($_POST['insert'])) {
    
    
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $age = $_POST['age'];
    $blood_group = $_POST['blood_group'];
    $gender = $_POST['gender'];
    $phone_number = $_POST['phone_number'];
    $dob = $_POST['dob'];
    $entry_date = $_POST['entry_date'];

    $sql = "INSERT INTO Patient ( first_name, last_name, age, blood_group, gender, phone_number, dob, entry_date) 
            VALUES ( '$first_name', '$last_name', '$age', '$blood_group', '$gender', '$phone_number', '$dob', '$entry_date')";

    if ($conn->query($sql)) {

        echo "Patient data inserted successfully.";

    } else {

        echo "Error inserting patient data.";
    }
}
if (isset($_POST['delete'])) {
    
    $patient_Id = $_POST['patient_Id'];
    // $first_name = $_POST['first_name'];
    // $last_name = $_POST['last_name'];
    

    $sql = "delete from patient where patient_Id = 'patient_Id';";
    if ($conn->query($sql)) {

        echo "Patient data deleted successfully.";

    } else {

        echo "Error deleting patient data.";
    }
}

?>
