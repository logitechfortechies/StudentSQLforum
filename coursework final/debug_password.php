<?php
session_start();
require 'includes/DatabaseConnection.php';

echo "<h2>User & Password Diagnostic Tool</h2>";

// 1. LIST ALL USERS IN THE DATABASE
echo "<h3>Current Users in Database:</h3>";
try {
    $sql = "SELECT * FROM member";
    $result = $pdo->query($sql);
    $users = $result->fetchAll();

    if (count($users) > 0) {
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>ID</th><th>Username</th><th>Password Hash (First 10 chars)</th></tr>";
        foreach ($users as $u) {
            $pass_preview = substr($u['password'], 0, 10) . "...";
            echo "<tr>";
            echo "<td>" . $u['mem_id'] . "</td>";
            echo "<td><strong>" . htmlspecialchars($u['username']) . "</strong></td>";
            echo "<td>" . htmlspecialchars($pass_preview) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color:red'><strong>The table is EMPTY. No users exist.</strong></p>";
    }
} catch (PDOException $e) {
    echo "Error fetching users: " . $e->getMessage();
}

echo "<hr>";

// 2. TEST SPECIFIC LOGIN
$username_to_test = 'admin'; 
$password_to_test = '123';

echo "<h3>Testing Login for: '$username_to_test'</h3>";

try {
    $stmt = $pdo->prepare("SELECT * FROM member WHERE username = ?");
    $stmt->execute([$username_to_test]);
    $user = $stmt->fetch();

    if (!$user) {
        echo "<h3 style='color:red'>❌ User '$username_to_test' not found.</h3>";
        echo "<p>You need to create this user first.</p>";
    } else {
        // User exists, check password
        if (password_verify($password_to_test, $user['password'])) {
            echo "<h3 style='color:green'>✅ SUCCESS: Password Matches!</h3>";
            echo "You can now go to <a href='login.php'>Login.php</a>";
        } else {
            echo "<h3 style='color:red'>❌ User exists, but password '123' is wrong.</h3>";
        }
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

?>

<hr>
<h3>Fix It:</h3>
<form method="post">
    <input type="submit" name="create_admin" value="Create/Reset 'admin' with password '123'" style="background:blue; color:white; padding:15px; font-size:16px; cursor:pointer;">
</form>

<?php
if (isset($_POST['create_admin'])) {
    $new_hash = password_hash('123', PASSWORD_DEFAULT);
    $username = 'admin';
}
    // Check if user exists
    $stmt = $pdo->prepare("SELECT count(*) FROM member WHERE username = ?");
    $stmt->execute([$username]);
    
        if ($stmt->fetchColumn() > 0) {
            // Update existing
            $sql = "UPDATE member SET password = :hash WHERE username = :user";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['hash' => $new_hash, 'user' => $username]);
            echo "<br><h3 style='color:green'>✅ Password updated for '$username'</h3>";
        } else {
            // Insert new user
            $sql = "INSERT INTO member (username, password) VALUES (:user, :hash)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['user' => $username, 'hash' => $new_hash]);
            echo "<br><h3 style='color:green'>✅ User '$username' created with password '123'</h3>";
        }
    
    ?>