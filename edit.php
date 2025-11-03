<?php
include 'config.php';
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Student</title>

  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background: linear-gradient(135deg, #d7f8e4, #f4fff9);
      margin: 0;
      padding: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }

    .form-container {
      background-color: #ffffff;
      width: 400px;
      padding: 35px 30px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      text-align: center;
    }

    h2 {
      color: #28a745;
      margin-bottom: 25px;
      font-size: 26px;
      letter-spacing: 0.5px;
    }

    input[type="text"],
    input[type="email"] {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
      transition: all 0.3s ease;
    }

    input[type="text"]:focus,
    input[type="email"]:focus {
      border-color: #28a745;
      box-shadow: 0 0 5px rgba(40, 167, 69, 0.4);
      outline: none;
    }

    button {
      background: linear-gradient(90deg, #28a745, #218838);
      color: white;
      border: none;
      padding: 12px;
      width: 100%;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      margin-top: 10px;
      transition: all 0.3s ease;
    }

    button:hover {
      background: linear-gradient(90deg, #218838, #19692c);
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }

    .success {
      color: #28a745;
      font-weight: bold;
      margin-top: 15px;
    }

    .error {
      color: red;
      font-weight: bold;
      margin-top: 15px;
    }

    .back-link {
      display: block;
      margin-top: 20px;
      color: #28a745;
      text-decoration: none;
      font-weight: 500;
    }

    .back-link:hover {
      text-decoration: underline;
      color: #1e7e34;
    }
  </style>
</head>
<body>

  <div class="form-container">
    <h2>Edit Student</h2>

    <form method="POST">
      <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>
      <input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required>
      <input type="text" name="course" value="<?php echo htmlspecialchars($row['course']); ?>" required>
      <button type="submit" name="update">Update Student</button>
    </form>

    <a href="index.php" class="back-link">← Back to Dashboard</a>

    <?php
    if (isset($_POST['update'])) {
      $name = $_POST['name'];
      $email = $_POST['email'];
      $course = $_POST['course'];

      $sql = "UPDATE students SET name='$name', email='$email', course='$course' WHERE id=$id";
      if (mysqli_query($conn, $sql)) {
        echo "<p class='success'>Record updated successfully!</p>";
        header("refresh:1;url=index.php");
      } else {
        echo "<p class='error'>Error updating record: " . mysqli_error($conn) . "</p>";
      }
    }
    ?>
  </div>

</body>
</html>
