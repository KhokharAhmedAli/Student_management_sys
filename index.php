<?php
include 'db.php';  
include 'config.php';  

error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Management System</title>

  <!-- Elegant Inline CSS Styling -->
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background: linear-gradient(135deg, #e8f0ff, #f9fbff);
      margin: 0;
      padding: 0;
      color: #333;
    }

    header {
      background: #007bff;
      color: white;
      padding: 20px 0;
      text-align: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    header h2 {
      margin: 0;
      font-size: 28px;
      letter-spacing: 1px;
    }

    .container {
      width: 90%;
      max-width: 1100px;
      margin: 40px auto;
      background: #fff;
      padding: 25px 30px;
      border-radius: 12px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .btn {
      display: inline-block;
      background: linear-gradient(90deg, #007bff, #0056b3);
      color: white;
      text-decoration: none;
      padding: 12px 20px;
      border-radius: 8px;
      margin-bottom: 20px;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .btn:hover {
      background: linear-gradient(90deg, #0056b3, #003f88);
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background-color: #fff;
      overflow: hidden;
      border-radius: 10px;
    }

    th, td {
      padding: 14px 16px;
      border-bottom: 1px solid #e0e0e0;
      text-align: center;
    }

    th {
      background-color: #007bff;
      color: white;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    tr:nth-child(even) {
      background-color: #f9fbff;
    }

    tr:hover {
      background-color: #eef5ff;
      transition: 0.3s ease;
    }

    a.action {
      text-decoration: none;
      color: #007bff;
      font-weight: 500;
      margin: 0 5px;
      transition: color 0.3s ease;
    }

    a.action:hover {
      color: #003f88;
      text-decoration: underline;
    }

    footer {
      text-align: center;
      padding: 15px;
      color: #777;
      font-size: 14px;
      margin-top: 40px;
    }
  </style>
</head>
<body>
  <header>
    <h2>🎓 Student Management System</h2>
  </header>

  <div class="container">
    <a href="add.php" class="btn">+ Add New Student</a>

    <table>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Actions</th>
      </tr>

      <?php
      $result = mysqli_query($conn, "SELECT * FROM students");
      while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['email']}</td>
                <td>{$row['course']}</td>
                <td>
                  <a class='action' href='edit.php?id={$row['id']}'>✏️ Edit</a> | 
                  <a class='action' href='delete.php?id={$row['id']}'>🗑️ Delete</a>
                </td>
              </tr>";
      }
      ?>
    </table>
  </div>

  <footer>
    © <?php echo date("Y"); ?> Student Management System | Designed by Ahmed Ali Khokhar
  </footer>
</body>
</html>
