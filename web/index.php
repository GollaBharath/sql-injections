<?php
$mysqli = new mysqli("db", "labuser", "labpass", "labdb");
if ($mysqli->connect_errno) {
  echo "DB connect failed: " . $mysqli->connect_error;
  exit;
}

$results = [];
if (!empty($_GET['q'])) {
    $q = $_GET['q'];
    // INTENTIONALLY VULNERABLE: direct concatenation
    $sql = "SELECT username, email, secret_flag FROM users WHERE username = '$q'";
    $res = $mysqli->query($sql);
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $results[] = $row;
        }
        $res->free();
    } else {
        $error = $mysqli->error;
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>SQLi Lab</title>
  <style>
    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
      margin: 40px auto;
      max-width: 800px;
      line-height: 1.6;
      font-size: 18px;
      color: #333;
      padding: 0 20px;
      background-color: #f9f9f9;
    }
    h1 {
      text-align: center;
      color: #2c3e50;
    }
    .container {
        background-color: #fff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    form {
      display: flex;
      justify-content: center;
      margin-bottom: 30px;
    }
    input[name="q"] {
      width: 70%;
      padding: 12px 15px;
      font-size: 16px;
      border: 2px solid #ddd;
      border-radius: 4px 0 0 4px;
      outline: none;
      transition: border-color 0.3s;
    }
    input[name="q"]:focus {
        border-color: #007BFF;
    }
    button {
      padding: 12px 20px;
      font-size: 16px;
      background-color: #007BFF;
      color: white;
      border: 2px solid #007BFF;
      border-radius: 0 4px 4px 0;
      cursor: pointer;
      transition: background-color 0.3s;
    }
    button:hover {
      background-color: #0056b3;
    }
    .error {
      color: #D8000C;
      background-color: #FFD2D2;
      border: 1px solid #D8000C;
      padding: 10px;
      border-radius: 4px;
      margin-bottom: 20px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    th, td {
      padding: 12px;
      border: 1px solid #ddd;
      text-align: left;
    }
    th {
      background-color: #f2f2f2;
      color: #333;
    }
    tr:nth-child(even) {
      background-color: #f9f9f9;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>User Lookup</h1>
    <form method="get">
      <input name="q" placeholder="Enter a username to search" value="<?= isset($_GET['q']) ? htmlentities($_GET['q']) : '' ?>" />
      <button type="submit">Search</button>
    </form>

    <?php if (!empty($error)): ?>
      <p class="error"><strong>SQL error:</strong> <?= htmlentities($error) ?></p>
    <?php endif; ?>

    <?php if (!empty($results)): ?>
      <table>
        <tr>
          <th>Username</th>
          <th>Email</th>
          <?php
          // If the query returns more than one result, it implies a successful
          // injection, so we add a column for the secret flag.
          if (count($results) > 1): ?>
            <th>Secret Flag</th>
          <?php endif; ?>
        </tr>
        <?php foreach ($results as $r): ?>
          <tr>
            <td><?= htmlentities($r['username']) ?></td>
            <td><?= htmlentities($r['email']) ?></td>
            <?php
            // Display the flag data only if the column is present.
            if (count($results) > 1): ?>
              <td><?= htmlentities($r['secret_flag']) ?></td>
            <?php endif; ?>
          </tr>
        <?php endforeach; ?>
      </table>
    <?php elseif (isset($_GET['q'])): ?>
        <p style="text-align: center;">No users found.</p>
    <?php endif; ?>
  </div>
</body>
</html>