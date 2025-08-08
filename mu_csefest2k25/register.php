<?php
$today = date("Y-m-d");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Registration Form</title>
  <link rel="stylesheet" href="css/style.css">
  <script src="js/script.js" defer></script>
</head>
<body>
  <div class="container">
    <h2>MU CSE Fest Registration</h2>
    <form action="submit_registration.php" method="POST" enctype="multipart/form-data">
      <h3>Personal Info</h3>
      <input type="text" name="full_name" placeholder="Full Name" required>
      <input type="number" name="age" placeholder="Age" required>
      <select name="gender" required>
        <option value="">Select Gender</option>
        <option>Male</option>
        <option>Female</option>
        <option>Other</option>
      </select>
      <input type="email" name="email" placeholder="Email" required>
      <input type="text" name="phone" placeholder="Phone" required>

      <h3>Address</h3>
      <input type="text" name="city" placeholder="City" required>
      <input type="text" name="district" placeholder="District" required>
      <input type="text" name="division" placeholder="Division" required>

      <h3>University Info</h3>
      <input type="text" name="university" placeholder="University" required>
      <input type="text" name="department" placeholder="Department" required>
      <input type="text" name="student_id" placeholder="Student ID" required>

      <h3>Event Selection</h3>
      <label><input type="checkbox" name="events[]" value="Designing"> Designing</label>
      <label><input type="checkbox" name="events[]" value="Programming Contest"> Programming Contest</label>
      <label><input type="checkbox" name="events[]" value="Ideathon" id="ideathon_check"> Ideathon</label>
      <label><input type="checkbox" name="events[]" value="Rubik's Cube"> Rubik's Cube</label>

      <div id="ideathon_section" style="display:none; margin-top:15px;">
        <h4>Ideathon Team Info</h4>
        <input type="text" name="team_name" placeholder="Team Name">
        <input type="text" name="member2_name" placeholder="Member 2 Name">
        <input type="text" name="member3_name" placeholder="Member 3 Name">
        <input type="text" name="member2_student_id" placeholder="Member 2 Student ID">
        <input type="text" name="member3_student_id" placeholder="Member 3 Student ID">
        <input type="text" name="member2_uni" placeholder="Member 2 University">
        <input type="text" name="member3_uni" placeholder="Member 3 University">
        <input type="text" name="tshirt_size" placeholder="Your T-shirt Size">
        <input type="text" name="member2_tshirt_size" placeholder="Member 2 T-shirt Size">
        <input type="text" name="member3_tshirt_size" placeholder="Member 3 T-shirt Size">
      </div>

      <h3>Other Info</h3>
      <select name="food_preference" required>
        <option value="">Food Preference</option>
        <option>Veg</option>
        <option>Non-Veg</option>
      </select>

      <select name="payment_method" required>
        <option value="">Payment Method</option>
        <option value="Bkash">Bkash</option>
        <option value="Nagad">Nagad</option>
        <option value="Cash">Cash</option>
      </select>

      <input type="text" name="transaction_id" placeholder="Transaction ID" required>
      <label>Upload ID Card / Document (PDF/JPG/PNG):</label>
      <input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png" required>

      <input type="hidden" name="registration_date" value="<?php echo $today; ?>">

      <button type="submit" name="submit">Register</button>
    </form>
  </div>
</body>
</html>
