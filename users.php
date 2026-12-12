<?php
$ch = curl_init('https://jsonplaceholder.typicode.com/users');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$body   = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Check the status BEFORE json_decode
$users = ($status === 200) ? json_decode($body, true) : [];
if (!$users) {
    die("Could not load users (status $status). " .
        ($status === 0 ? "The request never reached the server. Check your internet." : "Please try again later."));
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>User Directory</title></head>
<body>
<h1>User Directory</h1>
<p><?= count($users) ?> users</p>
<p><a href="newpost.php">Create a new post</a></p>

<table border="1" cellpadding="6">
 <tr><th>Name</th><th>Email</th><th>City</th><th>Company</th></tr>
 <?php foreach ($users as $u): ?>
 <tr>
  <td><a href="posts.php?userId=<?= (int) $u['id'] ?>"><?= htmlspecialchars($u['name']) ?></a></td>
  <td><?= htmlspecialchars($u['email']) ?></td>
  <td><?= htmlspecialchars($u['address']['city']) ?></td>
  <td><?= htmlspecialchars($u['company']['name']) ?></td>
 </tr>
 <?php endforeach; ?>
</table>
</body>
</html>