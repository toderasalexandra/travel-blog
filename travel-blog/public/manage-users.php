<?php
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

if(!isAdmin())
    {
        die('Access denied');
    }

    require_once __DIR__ . '/../includes/db.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user_id'])) {
    $deleteUserId = (int) $_POST['delete_user_id'];

    
    if ($deleteUserId !== $_SESSION['user']['id']) {

        
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM articles WHERE user_id = ?");
        $stmt->execute([$deleteUserId]);
        $articleCount = $stmt->fetchColumn();

        if ($articleCount == 0) {
            
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$deleteUserId]);
        } else {
            
            $_SESSION['error'] = 'User cannot be deleted because they have articles.';
        }
    }

    header('Location: manage-users.php');
    exit;
}


    $stmt = $pdo->query("SELECT id, name, email, role FROM users ORDER BY name ");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    ?>

    <!DOCTYPE html>
    <html>
        <head>
            <title>Manage users</title>
            <link rel="stylesheet" href="css/admin.css">


        </head>

        <body>

<div class="admin-wrapper">
        <h1>Manage users</h1>

        <?php if (!empty($_SESSION['error'])): ?>
    <p style="color:red;">
        <?= htmlspecialchars($_SESSION['error']) ?>
    </p>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

       <table class="admin-table">
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>

       <?php foreach ($users as $user): ?>
<tr>
    <td><?= $user['id'] ?></td>
    <td><?= htmlspecialchars($user['name']) ?></td>
    <td><?= htmlspecialchars($user['email']) ?></td>
    <td><?= htmlspecialchars($user['role']) ?></td>
    <td>
        <?php if ($user['id'] !== $_SESSION['user']['id']): ?>
            <form method="post" style="display:inline;">
                <input type="hidden" name="delete_user_id" value="<?= $user['id'] ?>">
                <button
                    type="submit"
                    class="btn-delete"
                    onclick="return confirm('Are you sure you want to delete this user?')">
                    Delete
                </button>
            </form>
        <?php else: ?>
            —
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>

        </table>

        <p><a href="dashboard.php">Back to dashboard</a></p>

        </div>
         </body>
      </html>

