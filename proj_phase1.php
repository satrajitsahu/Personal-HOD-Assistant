<?php
session_start();
// database connection
$conn = mysqli_connect("localhost", "root", "", "hod_assistant");
if (!$conn) {
    echo("Connection failed: " . mysqli_connect_error());
}
// =========== authentication ===========
$error = "";
if(isset($_POST['login'])){
    $user_id = mysqli_real_escape_string($conn, $_POST['user_id']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    $query = "SELECT * FROM users WHERE user_id='$user_id' AND username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);
    
    if(mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        header("Location: " . $_SERVER['PHP_SELF'] . "?action=choose");
        exit();
    } else {
        $error = "Invalid credentials!";
    }
}
if(isset($_GET['logout'])){
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
// ============= tasks operation ============
if(isset($_POST['add_task'])){
    $task_title = mysqli_real_escape_string($conn, $_POST['task_title']);
    $task_desc = mysqli_real_escape_string($conn, $_POST['task_desc']);
    $due_date = mysqli_real_escape_string($conn, $_POST['due_date']);
    $priority = mysqli_real_escape_string($conn, $_POST['priority']);
    $user_id = $_SESSION['user_id'];
    
    $query = "INSERT INTO tasks (user_id, task_title, task_desc, due_date, priority, status, created_at) 
              VALUES ('$user_id', '$task_title', '$task_desc', '$due_date', '$priority', 'Pending', NOW())";
    
    if(mysqli_query($conn, $query)){
        $_SESSION['message'] = "Task added successfully!";
        header("Location: " . $_SERVER['PHP_SELF'] . "?page=tasks");
        exit();
    }
}

if(isset($_GET['delete_task'])){
    if(!isset($_SESSION['user_id'])){
        $_SESSION['error'] = "Please login first.";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }

    $task_id = (int) $_GET['delete_task'];
    $user_id = (int) $_SESSION['user_id'];

    $stmt = mysqli_prepare($conn, "DELETE FROM tasks WHERE task_id=? AND user_id=?");
    mysqli_stmt_bind_param($stmt, "ii", $task_id, $user_id);
    mysqli_stmt_execute($stmt);

    if(mysqli_stmt_affected_rows($stmt) > 0){
        $_SESSION['message'] = "Task deleted successfully!";
    } else {
        $_SESSION['error'] = "Task could not be deleted. It may not exist or you may not have permission.";
    }
    mysqli_stmt_close($stmt);

    header("Location: " . $_SERVER['PHP_SELF'] . "?page=tasks");
    exit();
}

if(isset($_POST['update_task'])){
    $task_id = mysqli_real_escape_string($conn, $_POST['task_id']);
    $task_title = mysqli_real_escape_string($conn, $_POST['task_title']);
    $task_desc = mysqli_real_escape_string($conn, $_POST['task_desc']);
    $due_date = mysqli_real_escape_string($conn, $_POST['due_date']);
    $priority = mysqli_real_escape_string($conn, $_POST['priority']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $query = "UPDATE tasks SET task_title='$task_title', task_desc='$task_desc', 
              due_date='$due_date', priority='$priority', status='$status' WHERE task_id='$task_id'";
    
    if(mysqli_query($conn, $query)){
        $_SESSION['message'] = "Task updated successfully!";
    }
}
// ============= notice operation ============
if(isset($_POST['add_notice'])){
    $notice_title = mysqli_real_escape_string($conn, $_POST['notice_title']);
    $notice_content = mysqli_real_escape_string($conn, $_POST['notice_content']);
    $user_id = $_SESSION['user_id'];
    
    $query = "INSERT INTO notices (user_id, notice_title, notice_content, created_at) 
              VALUES ('$user_id', '$notice_title', '$notice_content', NOW())";
    
    if(mysqli_query($conn, $query)){
        $_SESSION['message'] = "Notice added successfully!";
        header("Location: " . $_SERVER['PHP_SELF'] . "?page=notices");
        exit();
    }
}
if(isset($_GET['delete_notice'])){
    if(!isset($_SESSION['user_id'])){
        $_SESSION['error'] = "Please login first.";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }

    $notice_id = (int) $_GET['delete_notice'];
    $user_id = (int) $_SESSION['user_id'];

    $stmt = mysqli_prepare($conn, "DELETE FROM notices WHERE notice_id=? AND user_id=?");
    mysqli_stmt_bind_param($stmt, "ii", $notice_id, $user_id);
    mysqli_stmt_execute($stmt);

    if(mysqli_stmt_affected_rows($stmt) > 0){
        $_SESSION['message'] = "Notice deleted successfully!";
    } else {
        $_SESSION['error'] = "Notice could not be deleted. It may not exist or you may not have permission.";
    }
    mysqli_stmt_close($stmt);

    header("Location: " . $_SERVER['PHP_SELF'] . "?page=notices");
    exit();
}
if(isset($_POST['update_notice'])){
    $notice_id = mysqli_real_escape_string($conn, $_POST['notice_id']);
    $notice_title = mysqli_real_escape_string($conn, $_POST['notice_title']);
    $notice_content = mysqli_real_escape_string($conn, $_POST['notice_content']);
    
    $query = "UPDATE notices SET notice_title='$notice_title', notice_content='$notice_content' WHERE notice_id='$notice_id'";
    
    if(mysqli_query($conn, $query)){
        $_SESSION['message'] = "Notice updated successfully!";
    }
}
// ============= users operatin ===============
if(isset($_POST['add_user'])){
    $user_id = mysqli_real_escape_string($conn, $_POST['new_user_id']);
    $username = mysqli_real_escape_string($conn, $_POST['new_username']);
    $password = mysqli_real_escape_string($conn, $_POST['new_password']);
    $email = mysqli_real_escape_string($conn, $_POST['new_email']);
    $role = mysqli_real_escape_string($conn, $_POST['new_role']);
    
    $check = "SELECT * FROM users WHERE user_id='$user_id' OR username='$username'";
    $check_result = mysqli_query($conn, $check);
    
    if(mysqli_num_rows($check_result) > 0){
        $_SESSION['error'] = "User ID or Username already exists!";
    } else {
        $query = "INSERT INTO users (user_id, username, password, email, role, created_at) 
                  VALUES ('$user_id', '$username', '$password', '$email', '$role', NOW())";
        
        if(mysqli_query($conn, $query)){
            $_SESSION['message'] = "User added successfully!";
        }
    }
}
if(isset($_GET['delete_user'])){
    $delete_user_id = mysqli_real_escape_string($conn, $_GET['delete_user']);
    $query = "DELETE FROM users WHERE user_id='$delete_user_id' AND user_id!='".$_SESSION['user_id']."'";
    
    if(mysqli_query($conn, $query)){
        $_SESSION['message'] = "User deleted successfully!";
    }
}
if(isset($_POST['update_user'])){
    $user_id = mysqli_real_escape_string($conn, $_POST['user_id']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    
    $query = "UPDATE users SET username='$username', email='$email', role='$role' WHERE user_id='$user_id'";
    
    if(mysqli_query($conn, $query)){
        $_SESSION['message'] = "User updated successfully!";
    }
}
// get current page
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$action = isset($_GET['action']) ? $_GET['action'] : '';

// If action is choose, set page to choose
if($action === 'choose') {
    $page = 'choose';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOD Personal Assistant</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #949dc4 0%, #93a5d4 100%);
            min-height: 100vh;
            padding: 10px;
    }

        .login-container {
            width: 100%;
            max-width: 400px;
            margin: 60px auto;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
        }
        .login-container h1 {
            text-align: center;
            color: #5495ea;
            margin-bottom: 10px;
            font-size: 28px;
    }
        .login-container p {
            text-align: center;
            color: #161616;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 14px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        input[type="date"],
        select,
        textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            font-family: 'Segoe UI', sans-serif;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus,
        input[type="number"]:focus,
        input[type="date"]:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #131313;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #7b8fe6 0%, #a383c2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            margin-top: 10px;
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        button:active {
            transform: translateY(0);
        }
        .btn-secondary {
            background: linear-gradient(135deg, #f093fb 0%, #bc0a22 100%);
        }
        .btn-danger {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }
        .btn-success {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        .btn-small {
            width: auto;
            padding: 8px 16px;
            font-size: 12px;
            display: inline-block;
            margin: 5px;
        }
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h1 {
            font-size: 24px;
        }
        .header-right {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        .user-info {
            text-align: right;
            font-size: 14px;
        }
        .logout-btn {
            background: rgba(208, 204, 204, 0.4);
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            color: white;
            transition: background 0.3s;
        }
        .logout-btn:hover {
            background: rgba(52, 50, 50, 0.39);
        }
        .nav-tabs {
            display: flex;
            border-bottom: 2px solid #e0e0e0;
            background: #f8f9fa;
        }
        .nav-tab {
            padding: 15px 30px;
            cursor: pointer;
            border: none;
            background: none;
            font-size: 15px;
            font-weight: 500;
            color: #666;
            transition: all 0.3s;
            border-bottom: 3px solid transparent;
            margin-bottom: -2px;
        }
        .nav-tab.active {
            color: #667eea;
            border-bottom-color: #667eea;
        }
        .nav-tab:hover {
            color: #667eea;
        }
        .content {
            padding: 40px;
        }
        .section {
            display: none;
        }
        .section.active {
            display: block;
            animation: fadeIn 0.3s ease-in;
        }
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .form-section {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 40px;
        }
        .form-section h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 18px;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .form-row.full {
            grid-template-columns: 1fr;
        }
        .table-container {
            overflow-x: auto;
            margin-top: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        table th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #e0e0e0;
        }
        table td {
            padding: 15px;
            border-bottom: 1px solid #e0e0e0;
        }
        table tr:hover {
            background: #f8f9fa;
        }
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        .status-completed {
            background: #d4edda;
            color: #155724;
        }
        .status-in-progress {
            background: #cce5ff;
            color: #004085;
        }
        .action-buttons {
            display: flex;
            gap: 10px;
        }
        .action-buttons a,
        .action-buttons button {
            background: #667eea;
            color: white;
            padding: 8px 12px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }
        .action-buttons a:hover,
        .action-buttons button:hover {
            background: #764ba2;
        }
        .action-buttons .delete {
            background: #f5576c;
        }
        .action-buttons .delete:hover {
            background: #c9184a;
        }
        .action-buttons .edit {
            background: #667eea;
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        .modal.active {
            display: flex;
        }
        .modal-content {
            background: white;
            padding: 40px;
            border-radius: 15px;
            max-width: 600px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .modal-header h2 {
            color: #333;
        }
        .close-btn {
            font-size: 28px;
            cursor: pointer;
            color: #999;
            border: none;
            background: none;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .close-btn:hover {
            color: #333;
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
        .empty-state-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .header-right {
                flex-direction: column;
                width: 100%;
            }
            .form-row {
                grid-template-columns: 1fr;
            }

            .nav-tabs {
                overflow-x: auto;
            }
            .nav-tab {
                padding: 15px 20px;
                font-size: 14px;
            }
            .action-buttons {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>
<?php if(!isset($_SESSION['user_id'])): ?>
    <!-- login -->
    <div class="login-container">
        <h1>🔒 HOD Assistant</h1>
        <p>Professional Personal Assistant System</p>

        <?php if($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label for="user_id">User ID</label>
                <input type="number" id="user_id" name="user_id" required placeholder="Enter your User ID">
            </div>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required placeholder="Enter your username">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="Enter your password">
            </div>
            <button type="submit" name="login">Login</button>
        </form>
        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e0e0e0; text-align: center; font-size: 13px; color: #999;">
            <p><strong>Demo Credentials:</strong></p>
            <p>User ID: 101 | Username: admin | Password: admin</p>
        </div>
    </div>
<?php else: ?>
    <!-- choose action page -->
    <?php if($page === 'choose'): ?>
    <div style="max-width: 900px; margin: 60px auto;">
        <div style="text-align: center; margin-bottom: 50px;">
            <h1 style="color: white; font-size: 36px; margin-bottom: 10px;">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>! 👋</h1>
            <p style="color: rgba(255,255,255,0.8); font-size: 16px;">What would you like to do today?</p>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;">
            <!-- add tasks -->
            <a href="?page=tasks" style="text-decoration: none;">
                <div style="background: white; padding: 50px 30px; border-radius: 15px; box-shadow: 0 15px 35px rgba(0,0,0,0.2); transition: all 0.3s; cursor: pointer; text-align: center;">
                    <div style="font-size: 60px; margin-bottom: 20px;">✅</div>
                    <h2 style="color: #667eea; margin-bottom: 10px; font-size: 24px;">Manage Tasks</h2>
                    <p style="color: #666; margin-bottom: 20px;">Add, edit, and track your daily tasks with priorities and deadlines.</p>
                    <button style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; padding: 12px 30px; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: 600; width: 100%; transition: transform 0.2s;">
                        Go to Tasks →
                    </button>
                </div>
            </a>
            <!-- add notices option -->
            <a href="?page=notices" style="text-decoration: none;">
                <div style="background: white; padding: 50px 30px; border-radius: 15px; box-shadow: 0 15px 35px rgba(0,0,0,0.2); transition: all 0.3s; cursor: pointer; text-align: center;">
                    <div style="font-size: 60px; margin-bottom: 20px;">📢</div>
                    <h2 style="color: #667eea; margin-bottom: 10px; font-size: 24px;">Post Notices</h2>
                    <p style="color: #666; margin-bottom: 20px;">Share important announcements and notices with your team.</p>
                    <button style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; padding: 12px 30px; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: 600; width: 100%; transition: transform 0.2s;">
                        Go to Notices →
                    </button>
                </div>
            </a>
        </div>
        <div style="text-align: center;margin-top: 90px;">
            <a href="?logout=true" style="color: white; text-decoration: none; font-size: 19px; background: rgba(46, 38, 38, 0.1); padding: 12px 40px; border-radius: 8px; transition: background 0.3s;">
                Logout
            </a>
        </div>
    </div>
    <?php else: ?>
    <!-- dashboard -->
    <div class="dashboard-container">
        <div class="header">
            <h1>📋 HOD Personal Assistant</h1>
            <div class="header-right">
                <div class="user-info">
                    <p><strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></p>
                    <p style="font-size: 12px;">Role: <?php echo htmlspecialchars($_SESSION['role']); ?></p>
                </div>
                <a href="?logout=true" class="logout-btn">Logout</a>
            </div>
        </div>
        <div class="nav-tabs">
            <button class="nav-tab active" onclick="showSection('dashboard')">📊 Dashboard</button>
            <button class="nav-tab" onclick="showSection('tasks')">✅ Tasks</button>
            <button class="nav-tab" onclick="showSection('notices')">📢 Notices</button>
            <button class="nav-tab" onclick="showSection('users')">👥 Users</button>
        </div>

        <div class="content">

            <!-- msg -->
            <?php if(isset($_SESSION['message'])): ?>
                <div class="alert alert-success"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></div>
            <?php endif; ?>
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>
            <!-- dashboard section -->
            <div id="dashboard" class="section active">
                <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>! 👋</h2>
                <p style="color: #666; margin: 20px 0;">Quick Overview of your Personal Assistant System</p>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 30px;">
                    <?php
                    //dashboard func
                    $tasks_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tasks WHERE user_id='".$_SESSION['user_id']."'"));
                    $pending_tasks = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tasks WHERE user_id='".$_SESSION['user_id']."' AND status='Pending'"));
                    $notices_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM notices WHERE user_id='".$_SESSION['user_id']."'"));
                    $users_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"));
                    ?>

                    <div style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);">
                        <h3 style="font-size: 24px; margin-bottom: 10px;">✅ <?php echo $tasks_count['total']; ?></h3>
                        <p>Total Tasks</p>
                    </div>
                    <div style="background: linear-gradient(135deg, #f093fb, #f5576c); color: white; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(245, 87, 108, 0.3);">
                        <h3 style="font-size: 24px; margin-bottom: 10px;">⏳ <?php echo $pending_tasks['total']; ?></h3>
                        <p>Pending Tasks</p>
                    </div>

                    <div style="background: linear-gradient(135deg, #4facfe, #00f2fe); color: white; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(79, 172, 254, 0.3);">
                        <h3 style="font-size: 24px; margin-bottom: 10px;">📢 <?php echo $notices_count['total']; ?></h3>
                        <p>Total Notices</p>
                    </div>
                    <div style="background: linear-gradient(135deg, #fa709a, #c2b988); color: white; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(250, 112, 154, 0.3);">
                        <h3 style="font-size: 24px; margin-bottom: 10px;">👥 <?php echo $users_count['total']; ?></h3>
                        <p>System Users</p>
                    </div>
                </div>
            </div>
            <!-- tasks section -->
            <div id="tasks" class="section">
                <h2>Task Management ✅</h2>
                <div class="form-section">
                    <h3>Add New Task</h3>
                    <form method="POST">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Task Title</label>
                                <input type="text" name="task_title" required placeholder="Complete Project Report">
                            </div>
                            <div class="form-group">
                                <label>Priority</label>
                                <select name="priority" required>
                                    <option value="Low">Low</option>
                                    <option value="Medium" selected>Medium</option>
                                    <option value="High">High</option>
                                    <option value="Urgent">Urgent</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row full">
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="task_desc" rows="4" placeholder="Enter task details..."></textarea>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Due Date</label>
                                <input type="date" name="due_date" required>
                            </div>
                        </div>
                        <button type="submit" name="add_task">Add Task</button>
                    </form>
                </div>

                <!-- tasks list -->
                <h3>Your Tasks</h3>
                <div class="table-container">
                    <?php
                    $tasks_result = mysqli_query($conn, "SELECT * FROM tasks WHERE user_id='".$_SESSION['user_id']."' ORDER BY created_at DESC");
                    if(mysqli_num_rows($tasks_result) > 0):
                    ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Priority</th>
                                    <th>Status</th>
                                    <th>Due Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($task = mysqli_fetch_assoc($tasks_result)): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($task['task_title']); ?></strong></td>
                                        <td>
                                            <span style="background: 
                                                <?php 
                                                    echo ($task['priority'] == 'Urgent') ? '#f85369' : 
                                                         (($task['priority'] == 'High') ? '#fa709a' : 
                                                          (($task['priority'] == 'Medium') ? '#667eea' : '#4facfe')); 
                                                ?>; 
                                                color: white; padding: 4px 10px; border-radius: 4px; font-size: 12px;">
                                                <?php echo $task['priority']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="status-badge status-<?php echo strtolower(str_replace(' ', '-', $task['status'])); ?>">
                                                <?php echo $task['status']; ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d M Y', strtotime($task['due_date'])); ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="edit" onclick="editTask(<?php echo $task['task_id']; ?>)">Edit</button>
                                                <a href="?page=tasks&delete_task=<?php echo $task['task_id']; ?>" class="delete" onclick="return confirm('Delete this task?');">Delete</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="empty-state">
                            <div class="empty-state-icon">📭</div>
                            <p>No tasks yet. Create one to get started!</p>
                        </div>
                    <?php endif; ?>
                </div>
                <!-- edit task modal -->
                <div id="editTaskModal" class="modal">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2>Edit Task</h2>
                            <button class="close-btn" onclick="closeModal('editTaskModal')">&times;</button>
                        </div>
                        <form method="POST">
                            <input type="hidden" id="task_id" name="task_id">
                            <div class="form-group">
                                <label>Task Title</label>
                                <input type="text" id="task_title" name="task_title" required>
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea id="task_desc" name="task_desc" rows="4"></textarea>
                            </div>
                            <div class="form-group">
                                <label>Due Date</label>
                                <input type="date" id="due_date" name="due_date" required>
                            </div>
                            <div class="form-group">
                                <label>Priority</label>
                                <select id="priority" name="priority">
                                    <option value="Low">Low</option>
                                    <option value="Medium">Medium</option>
                                    <option value="High">High</option>
                                    <option value="Urgent">Urgent</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Status</label>
                                <select id="status" name="status">
                                    <option value="Pending">Pending</option>
                                    <option value="In Progress">In Progress</option>
                                    <option value="Completed">Completed</option>
                                </select>
                            </div>
                            <button type="submit" name="update_task">Update Task</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- notices -->
            <div id="notices" class="section">
                <h2>Notice Board 📢</h2>

                <div class="form-section">
                    <h3>Post New Notice</h3>
                    <form method="POST">
                        <div class="form-group">
                            <label>Notice Title</label>
                            <input type="text" name="notice_title" required placeholder="Enter notice title">
                        </div>
                        <div class="form-group">
                            <label>Notice Content</label>
                            <textarea name="notice_content" rows="5" required placeholder="Enter notice content..."></textarea>
                        </div>
                        <button type="submit" name="add_notice">Post Notice</button>
                    </form>
                </div>

                <!-- notices list -->
                <h3>All Notices</h3>
                <div class="table-container">
                    <?php
                    $notices_result = mysqli_query($conn, "SELECT * FROM notices WHERE user_id='".$_SESSION['user_id']."' ORDER BY created_at DESC");
                    
                    if(mysqli_num_rows($notices_result) > 0):
                    ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Content</th>
                                    <th>Posted On</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($notice = mysqli_fetch_assoc($notices_result)): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars(substr($notice['notice_title'], 0, 30)); ?></strong></td>
                                        <td><?php echo htmlspecialchars(substr($notice['notice_content'], 0, 50)) . '...'; ?></td>
                                        <td><?php echo date('d M Y, H:i', strtotime($notice['created_at'])); ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="edit" onclick="editNotice(<?php echo $notice['notice_id']; ?>)">Edit</button>
                                                <a href="?page=notices&delete_notice=<?php echo $notice['notice_id']; ?>" class="delete" onclick="return confirm('Delete this notice?');">Delete</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="empty-state">
                            <div class="empty-state-icon">📭</div>
                            <p>No notices yet. Post one to get started!</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- edit notice modal -->
                <div id="editNoticeModal" class="modal">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2>Edit Notice</h2>
                            <button class="close-btn" onclick="closeModal('editNoticeModal')">&times;</button>
                        </div>
                        <form method="POST">
                            <input type="hidden" id="notice_id" name="notice_id">
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" id="notice_title" name="notice_title" required>
                            </div>
                            <div class="form-group">
                                <label>Content</label>
                                <textarea id="notice_content" name="notice_content" rows="5" required></textarea>
                            </div>
                            <button type="submit" name="update_notice">Update Notice</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- users section -->
            <div id="users" class="section">
                <h2>User Management 👥</h2>

                <div class="form-section">
                    <h3>Add New User</h3>
                    <form method="POST">
                        <div class="form-row">
                            <div class="form-group">
                                <label>User ID</label>
                                <input type="number" name="new_user_id" required placeholder="eg:102">
                            </div>
                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" name="new_username" required placeholder="Enter username">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="new_email" required placeholder="Enter email">
                            </div>
                            <div class="form-group">
                                <label>Role</label>
                                <select name="new_role" required>
                                    <option value="Admin">Admin</option>
                                    <option value="HOD">HOD</option>
                                    <option value="Faculty">Faculty</option>
                                    <option value="Staff">Staff</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="new_password" required placeholder="Enter password">
                        </div>
                        <button type="submit" name="add_user">Add User</button>
                    </form>
                </div>

                <!-- users list -->
                <h3>All Users</h3>
                <div class="table-container">
                    <?php
                    $users_result = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC");
                    
                    if(mysqli_num_rows($users_result) > 0):
                    ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>User ID</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Joined</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($user = mysqli_fetch_assoc($users_result)): ?>
                                    <tr>
                                        <td><?php echo $user['user_id']; ?></td>
                                        <td><strong><?php echo htmlspecialchars($user['username']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td>
                                            <span style="background: #667eea; color: white; padding: 4px 10px; border-radius: 4px; font-size: 12px;">
                                                <?php echo $user['role']; ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="edit" onclick="editUser(<?php echo $user['user_id']; ?>)">Edit</button>
                                                <?php if($user['user_id'] != $_SESSION['user_id']): ?>
                                                    <a href="?page=users&delete_user=<?php echo $user['user_id']; ?>" class="delete" onclick="return confirm('Delete this user?');">Delete</a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="empty-state">
                            <div class="empty-state-icon">👥</div>
                            <p>No users found.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- edit user modal -->
                <div id="editUserModal" class="modal">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2>Edit User</h2>
                            <button class="close-btn" onclick="closeModal('editUserModal')">&times;</button>
                        </div>
                        <form method="POST">
                            <input type="hidden" id="user_id" name="user_id">
                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" id="username" name="username" required>
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label>Role</label>
                                <select id="role" name="role">
                                    <option value="Admin">Admin</option>
                                    <option value="HOD">HOD</option>
                                    <option value="Faculty">Faculty</option>
                                    <option value="Staff">Staff</option>
                                </select>
                            </div>
                            <button type="submit" name="update_user">Update User</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- javascript functions -->
    <script>
        function showSection(sectionName) {
        const sections = document.querySelectorAll('.section');
            sections.forEach(section => section.classList.remove('active'));
            const tabs = document.querySelectorAll('.nav-tab');
            tabs.forEach(tab => tab.classList.remove('active'));
            document.getElementById(sectionName).classList.add('active');
            event.target.classList.add('active');
        }
        function editTask(taskId) {
            const row = event.target.closest('tr');
            const cells = row.querySelectorAll('td');
            
            document.getElementById('task_id').value = taskId;
            document.getElementById('task_title').value = cells[0].textContent;
            document.getElementById('priority').value = cells[1].textContent.trim();
            document.getElementById('status').value = cells[2].textContent.trim();
            document.getElementById('due_date').value = '';
            document.getElementById('editTaskModal').classList.add('active');
        }
        function editNotice(noticeId) {
            const row = event.target.closest('tr');
            const cells = row.querySelectorAll('td');
            document.getElementById('notice_id').value = noticeId;
            document.getElementById('notice_title').value = cells[0].textContent;
            document.getElementById('editNoticeModal').classList.add('active');
        }
        function editUser(userId) {
            const row = event.target.closest('tr');
            const cells = row.querySelectorAll('td');
            
            document.getElementById('user_id').value = cells[0].textContent;
            document.getElementById('username').value = cells[1].textContent;
            document.getElementById('email').value = cells[2].textContent;
            document.getElementById('role').value = cells[3].textContent.trim();
            document.getElementById('editUserModal').classList.add('active');
        }
        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
        }
        window.onclick = function(event) {
            if(event.target.classList.contains('modal')) {
                event.target.classList.remove('active');
            }
        }
    </script>
    <?php endif; ?>
<?php endif; ?>
</body>
</html>