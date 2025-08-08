<?php
include 'db/config.php';

if (isset($_POST['submit'])) {
  // Collect data
  $full_name = $_POST['full_name'];
  $age = $_POST['age'];
  $gender = $_POST['gender'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $city = $_POST['city'];
  $district = $_POST['district'];
  $division = $_POST['division'];
  $university = $_POST['university'];
  $department = $_POST['department'];
  $student_id = $_POST['student_id'];
  $events = isset($_POST['events']) ? implode(",", $_POST['events']) : "";
  $team_name = $_POST['team_name'] ?? "";
  $member2_name = $_POST['member2_name'] ?? "";
  $member3_name = $_POST['member3_name'] ?? "";
  $tshirt_size = $_POST['tshirt_size'] ?? "";
  $member2_tshirt_size = $_POST['member2_tshirt_size'] ?? "";
  $member3_tshirt_size = $_POST['member3_tshirt_size'] ?? "";
  $food_preference = $_POST['food_preference'];
  $payment_method = $_POST['payment_method'];
  $transaction_id = $_POST['transaction_id'];
  $registration_date = $_POST['registration_date'];
  $member2_student_id = $_POST['member2_student_id'] ?? "";
  $member3_student_id = $_POST['member3_student_id'] ?? "";
  $member2_uni = $_POST['member2_uni'] ?? "";
  $member3_uni = $_POST['member3_uni'] ?? "";

  // Handle file upload
  $file_name = $_FILES['document']['name'];
  $file_tmp = $_FILES['document']['tmp_name'];
  $upload_path = "uploads/" . basename($file_name);
  move_uploaded_file($file_tmp, $upload_path);

  // Insert into registration_temp
  $sql = "INSERT INTO registration_temp (
    full_name, age, gender, email, phone, city, district, division,
    university, department, student_id, event_selected, team_name, member2_name, member3_name,
    tshirt_size, member2_tshirt_size, member3_tshirt_size, food_preference,
    payment_method, transaction_id, registration_date, member2_student_id, member3_student_id,
    member2_uni, member3_uni, document_path
  ) VALUES (
    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
  )";

  $stmt = $conn->prepare($sql);
  $stmt->bind_param("sisssssssssssssssssssssssss",
    $full_name, $age, $gender, $email, $phone, $city, $district, $division,
    $university, $department, $student_id, $events, $team_name, $member2_name, $member3_name,
    $tshirt_size, $member2_tshirt_size, $member3_tshirt_size, $food_preference,
    $payment_method, $transaction_id, $registration_date, $member2_student_id, $member3_student_id,
    $member2_uni, $member3_uni, $upload_path
  );

  if ($stmt->execute()) {
    $regi_id = $stmt->insert_id;

    // Insert into normalized tables
    $conn->query("INSERT INTO participants VALUES ($regi_id, '$full_name', $age, '$gender', '$phone', '$email', '$food_preference')");
    $conn->query("INSERT INTO address VALUES ($regi_id, '$city', '$district', '$division')");
    $conn->query("INSERT INTO universities VALUES ($regi_id, '$student_id', '$department', '$university')");
    $conn->query("INSERT INTO payments VALUES ($regi_id, '$payment_method', '$transaction_id')");
    $conn->query("INSERT INTO documents VALUES ($regi_id, '$student_id', '$upload_path')");

    $event_stmt = $conn->prepare("INSERT INTO event (regi_id, event_name) VALUES (?, ?)");
    foreach ($_POST['events'] as $event_name) {
    $event_stmt->bind_param("is", $regi_id, $event_name);
    $event_stmt->execute();
}

    if (in_array("Ideathon", $_POST['events'])) {
      $conn->query("INSERT INTO ideathon VALUES (
        $regi_id, '$team_name', '$full_name', '$member2_name', '$member3_name',
        '$member2_student_id', '$member3_student_id',
        '$member2_uni', '$member3_uni',
        '$tshirt_size', '$member2_tshirt_size', '$member3_tshirt_size'
      )");
    }

    header("Location: success.php");
    exit();
  } else {
    echo "Registration failed: " . $conn->error;
  }
}
?>
