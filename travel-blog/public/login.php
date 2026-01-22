<?php 
session_start();
 
require_once __DIR__ . '/../includes/db.php';

$error = null;

if ( $_SERVER['REQUEST_METHOD'] === 'POST')
    {
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'])?? '';


        if ($email && $password) {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
           


            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user'] = [
                    'id'=> $user['id'],
                    'name'=> $user['name'],
                    'role' => $user['role']
                ];

                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Invalid email or password';
            }
        }
    }

    ?>

    <!DOCTYPE html>
    <html>
        <head>
            <title>Login</title>
            <link rel="stylesheet" href="css/admin.css">

        </head>

        <body class="auth-page">

    <div class="auth-box">

        <h1>Login</h1>

        <?php if($error) : ?>
        <p style="color:red"><?=htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post">
            <label>Email</label> <br>
            <input type="email" name="email" required > <br><br>

            <label>Password</label><br>
            <input type="password" name="password" required> <br><br>

            <button type="submit">Login</button>

        </form>
        </div>
        </body>
        </html>