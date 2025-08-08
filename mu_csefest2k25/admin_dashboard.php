<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include 'db/config.php';
$sql = "SELECT * FROM registration_temp ORDER BY regi_id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    table {
      width: 100%;
      margin-top: 20px;
      border-collapse: collapse;
    }
    th, td {
      padding: 10px;
      border: 1px solid #999;
      text-align: left;
    }
    th {
      background-color: #eee;
    }
    .logout {
      margin-top: 20px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Admin Dashboard</h2>
    <p>Total Registrations: <?php echo $result->num_rows; ?></p>
    <table>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>University</th>
        <th>Event(s)</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Date</th>
      </tr>
      <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['regi_id'] ?></td>
          <td><?= $row['full_name'] ?></td>
          <td><?= $row['university'] ?></td>
          <td><?= $row['event_selected'] ?></td>
          <td><?= $row['email'] ?></td>
          <td><?= $row['phone'] ?></td>
          <td><?= $row['registration_date'] ?></td>
        </tr>
      <?php endwhile; ?>
    </table>
    <form method="post" action="logout.php" class="logout">
      <button type="submit" class="btn">Logout</button>
    </form>
  </div>
</body>
</html>
