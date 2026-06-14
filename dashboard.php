<?php

require 'includes/config.php';

if(!isset($_SESSION['user_id'])){

    header(
        "Location: auth/login.php"
    );

    exit();
}

$stmt = $pdo->prepare(
"SELECT * FROM users
WHERE id=?"
);

$stmt->execute([
$_SESSION['user_id']
]);

$user = $stmt->fetch();
?>
<link rel="stylesheet" href="assets/css/main.css">

<style>
    .dashboard-container {
        display: flex;
        align-items: flex-start;
        gap: 30px;
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 20px;
    }
    .sidebar-left {
        flex: 0 0 200px;
    }
    .logout-btn {
        display: inline-block;
        background-color: #dc3545;
        color: white;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 4px;
        font-weight: bold;
        text-align: center;
        transition: background 0.2s;
    }
    .logout-btn:hover {
        background-color: #c82333;
    }
    .dashboard-card {
        flex: 1;
    }
</style>

<div class="dashboard-container">
    
    <div class="sidebar-left">
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="dashboard-card">
        <h2>User Profile</h2>
        <table>
            <tr>
                <td>Name</td>
                <td><?= htmlspecialchars($user['fullname']) ?></td>
            </tr>
            <tr>
                <td>Phone</td>
                <td><?= htmlspecialchars($user['phone']) ?></td>
            </tr>
            <tr>
                <td>Email</td>
                <td><?= htmlspecialchars($user['email']) ?></td>
            </tr>
            <tr>
                <td>Gender</td>
                <td><?= htmlspecialchars($user['gender']) ?></td>
            </tr>
            <tr>
                <td>Age</td>
                <td><?= htmlspecialchars($user['age']) ?></td>
            </tr>
            <tr>
                <td>Field Of Study</td>
                <td><?= htmlspecialchars($user['field_of_study']) ?></td>
            </tr>
            <tr>
                <td>University</td>
                <td><?= htmlspecialchars($user['university_name']) ?></td>
            </tr>
            <tr>
                <td>Present Address</td>
                <td><?= htmlspecialchars($user['present_address']) ?></td>
            </tr>
            <tr>
                <td>Permanent Address</td>
                <td><?= htmlspecialchars($user['permanent_address']) ?></td>
            </tr>
        </table>
    </div>

</div>