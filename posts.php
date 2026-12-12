<?php
$userId = (int) ($_GET['userId'] ?? 0);

// Small helper so we don't repeat the cURL code. Status is returned with the data.
function api_get($url) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $body   = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $data = ($status === 200) ? json_decode($body, true) : null;
    return [$status, $data];
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Posts</title></head>
<body>
<?php
if ($userId <= 0) {
    echo "<p>No user selected.</p>";
    echo '<p><a href="users.php">Back to users</a></p></body></html>';
    exit;
}

// Bonus: show the user's name
[$uStatus, $user] = api_get("https://jsonplaceholder.typicode.com/users/$userId");
$name = ($uStatus === 200 && !empty($user['name'])) ? $user['name'] : "User $userId";
echo "<h1>Posts by " . htmlspecialchars($name) . "</h1>";

[$status, $posts] = api_get("https://jsonplaceholder.typicode.com/posts?userId=$userId");

if ($status !== 200) {
    echo "<p>Could not load posts (status $status).</p>";
} elseif (empty($posts)) {
    echo "<p>This user has no posts.</p>";
} else {
    foreach ($posts as $p) {
        echo "<h3>" . htmlspecialchars($p['title']) . "</h3>";
        echo "<p>" . htmlspecialchars($p['body']) . "</p>";
    }
}
?>
<p><a href="users.php">Back to users</a></p>
</body>
</html>