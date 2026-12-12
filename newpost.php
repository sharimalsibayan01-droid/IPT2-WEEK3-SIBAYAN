<?php
$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'title'  => trim($_POST['title'] ?? ''),
        'body'   => trim($_POST['body'] ?? ''),
        'userId' => (int) ($_POST['userId'] ?? 0),   // must be a number, not a string
    ];

    $ch = curl_init('https://jsonplaceholder.typicode.com/posts');
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $body   = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $result = ['status' => $status, 'body' => $body];
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>New Post</title></head>
<body>
<h1>New Post</h1>

<form method="post">
  <p><label>Title:<br><input type="text" name="title" size="40" required></label></p>
  <p><label>Body:<br><textarea name="body" rows="5" cols="40" required></textarea></label></p>
  <p><label>User:
    <select name="userId">
      <?php for ($i = 1; $i <= 10; $i++): ?>
        <option value="<?= $i ?>">User <?= $i ?></option>
      <?php endfor; ?>
    </select></label></p>
  <button type="submit">Send</button>
</form>

<?php if ($result): ?>
  <?php if ($result['status'] === 201): ?>
    <h2>201 Created</h2>
    <pre><?= htmlspecialchars(json_encode(json_decode($result['body'], true), JSON_PRETTY_PRINT)) ?></pre>
  <?php else: ?>
    <p>Sorry, the post could not be created (status <?= (int) $result['status'] ?>).
       <?= $result['status'] === 0 ? 'The request never reached the server.' : 'Please try again.' ?></p>
  <?php endif; ?>
<?php endif; ?>

<p><a href="users.php">Back to users</a></p>
</body>
</html>