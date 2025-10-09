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
  <head><meta charset="utf-8"><title>SQLi Lab (starter)</title></head>
  <body>
    <h1>User lookup (vulnerable)</h1>
    <form method="get">
      <input name="q" placeholder="username" />
      <button type="submit">Search</button>
    </form>

    <?php if (!empty($error)): ?>
      <p><strong>SQL error:</strong> <?= htmlentities($error) ?></p>
    <?php endif; ?>

    <?php if ($results): ?>
      <table border="1" cellpadding="6">
        <tr><th>username</th><th>email</th><th>secret_flag</th></tr>
        <?php foreach ($results as $r): ?>
          <tr>
            <td><?= htmlentities($r['username']) ?></td>
            <td><?= htmlentities($r['email']) ?></td>
            <td><?= htmlentities($r['secret_flag']) ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    <?php endif; ?>
  </body>
</html>
