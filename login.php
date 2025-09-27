<?php
session_start();
require_once 'db_connection.php';

$error = '';
$success = '';

if (isset($_SESSION['username'])) {
    header("Location: resume.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    if (empty($username)) {
        $error = "Username is required";
    } elseif (empty($password)) {
        $error = "Password is required";
    } else {
        $query = "SELECT username, password FROM users WHERE username = $1";
        $result = pg_query_params($dbconn, $query, array($username));
        
        if ($result) {
            $user = pg_fetch_assoc($result);
            
            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['username'] = $user['username'];
                
                header("Location: resume.php");
                exit();
            } else {
                $error = "Invalid username or password";
            }
        } else {
            $error = "Database error occurred";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - WebSys Portal</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <div class="login-container">
        <form method="POST" action="">
            <h2>Welcome Back</h2>
            
            <?php if (!empty($error)): ?>
                <div class="error-message">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($success)): ?>
                <div class="success-message">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <div class="input-group">
                <label for="username">Username</label>
                <input type="text" 
                       name="username" 
                       id="username" 
                       value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" 
                       required>
            </div>
            
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" 
                       name="password" 
                       id="password" 
                       required>
            </div>
            
            <button type="submit" name="login" class="login-btn">
                Sign In
            </button>
        </form>
    </div>

    <script>
        document.querySelector('form').addEventListener('submit', function(e) {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();
            
            if (!username || !password) {
                e.preventDefault();
                alert('Please fill in all fields');
            }
        });
    </script>
</body>
</html>