<?php
// ==========================================
// PHP Form Data Submission and File Storage
// ==========================================

// Define variables
$name = $email = $message = "";
$successMsg = $errorMsg = "";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

  // Input sanitization
  $name = htmlspecialchars(trim($_POST['name']));
  $email = htmlspecialchars(trim($_POST['email']));
  $message = htmlspecialchars(trim($_POST['message']));

  if (!empty($name) && !empty($email) && !empty($message)) {

    // Prepare formatted data
    $data = "Name: $name | Email: $email | Message: $message\n";

    // Store in text file
    file_put_contents("submissions.txt", $data, FILE_APPEND);

    // Also store in CSV format
    $csvData = [$name, $email, $message];
    $fp = fopen("submissions.csv", "a");
    fputcsv($fp, $csvData);
    fclose($fp);

    $successMsg = "✅ Your data has been submitted successfully!";
  } else {
    $errorMsg = "❌ Please fill in all fields!";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>PHP Form Submission</title>
  <style>
    /* ===== Modern Card-Style Form ===== */
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(120deg, #84fab0, #8fd3f4);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .container {
      background: #fff;
      border-radius: 15px;
      padding: 30px;
      width: 400px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 15px;
    }

    label {
      font-weight: bold;
      color: #444;
    }

    input, textarea {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      margin-bottom: 15px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 15px;
      transition: 0.3s;
    }

    input:focus, textarea:focus {
      border-color: #007bff;
      outline: none;
      box-shadow: 0 0 4px #007bff;
    }

    button {
      width: 100%;
      background: #007bff;
      color: white;
      border: none;
      padding: 10px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
      transition: 0.3s;
    }

    button:hover {
      background: #0056b3;
    }

    .message {
      text-align: center;
      font-weight: bold;
      margin-top: 10px;
      color: green;
    }

    .error {
      color: red;
      text-align: center;
      font-weight: bold;
    }

    footer {
      text-align: center;
      margin-top: 15px;
      font-size: 13px;
      color: #666;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>📝 Feedback Form</h2>
    <form method="POST" action="">
      <label for="name">Full Name:</label>
      <input type="text" name="name" placeholder="Enter your name" required>

      <label for="email">Email:</label>
      <input type="email" name="email" placeholder="Enter your email" required>

      <label for="message">Message:</label>
      <textarea name="message" rows="4" placeholder="Write your message here..." required></textarea>

      <button type="submit">Submit</button>
    </form>

    <?php
      if ($successMsg) echo "<p class='message'>$successMsg</p>";
      if ($errorMsg) echo "<p class='error'>$errorMsg</p>";
    ?>

    <footer>© College PHP Lab | File Storage Example</footer>
  </div>

</body>
</html>
