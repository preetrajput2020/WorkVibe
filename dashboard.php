<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit;
}

require "config.php";
$userEmail = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>WorkVibe Dashboard</title>
  <link rel="stylesheet" href="./style.css">
</head>
<body>

<div class="bg-overlay"></div>

<div class="dashboard-container">
  <div class="dashboard-flex">
    <div class="card generate-card">
      <h2>WorkVibe</h2>
      <p class="subtitle">Generate Employee Message</p>

      <form id="msgForm">
        <input type="text" id="employee" placeholder="Employee name" required>

        <select id="type">
          <option>Appreciation</option>
          <option>Reward Recognition</option>
          <option>Motivation</option>
          <option>Work Anniversary</option>
        </select>

        <textarea id="context" placeholder="Achievement or context" required></textarea>

        <button type="submit">Generate message</button>
      </form>

      <h3>Generated message</h3>
      <pre id="output"></pre>
    </div>
    <div class="card history-card-wrapper">
      <h3>Previous messages</h3>

      <div class="history-scroll">
        <?php
        $query = "
          SELECT employee_name, message_type, message_text
          FROM messages
          WHERE user_email = ?
          ORDER BY created_at DESC
        ";

        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $userEmail);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <div class="history-card">
              <div class="history-header">
                <span class="employee-name"><?= htmlspecialchars($row['employee_name']) ?></span>
                <span class="message-type"><?= htmlspecialchars($row['message_type']) ?></span>
              </div>
              <div class="history-body">
                <?= nl2br(htmlspecialchars($row['message_text'])) ?>
              </div>
            </div>
            <?php
        }
        ?>
      </div>

      <a class="logout-btn" href="logout.php">Logout</a>
    </div>

  </div>
</div>

<script>
const form = document.getElementById("msgForm");
const output = document.getElementById("output");

form.addEventListener("submit", async (e) => {
  e.preventDefault();

  const employee = document.getElementById("employee").value;
  const type = document.getElementById("type").value;
  const context = document.getElementById("context").value;

  const response = await fetch("generate.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: `employee=${employee}&type=${type}&context=${context}`
  });

  output.innerText = await response.text();
});
</script>

</body>
</html>
