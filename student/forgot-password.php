<?php
session_start();
error_reporting(0);
include('includes/config.php');

$msg = "";
$showPasswordForm = false;

// Check for password reset submission
if (isset($_POST['change'])) {
    $newpassword = md5($_POST['newpassword']);
    $confirmpassword = md5($_POST['confirmpassword']);

    if ($newpassword != $confirmpassword) {
        $msg = "Passwords do not match!";
    } else {
        $stuid = $_SESSION['stuid'];
        $sql = "UPDATE tblstudents SET Password=:newpassword WHERE id=:stuid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
        $query->bindParam(':stuid', $stuid, PDO::PARAM_STR);
        $query->execute();
        $msg = "Your Password has been successfully changed";
        session_destroy();
    }
}

// Check for email and ID verification
if (isset($_POST['submit'])) {
    $email = $_POST['emailid'];
    $stuid = $_POST['stuid'];
    $sql = "SELECT id FROM tblstudents WHERE EmailId=:email AND StuId=:stuid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':stuid', $stuid, PDO::PARAM_STR);
    $query->execute();
    $result = $query->fetch(PDO::FETCH_OBJ);

    if ($query->rowCount() > 0) {
        $_SESSION['stuid'] = $result->id;
        $showPasswordForm = true;
    } else {
        $msg = "Invalid email or student ID.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>slms | Password Recovery</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0"/>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <link href="assets/css/alpha.min.css" rel="stylesheet" type="text/css"/>
    <style>
        .succWrap {
            padding: 10px;
            margin: 10px 0;
            background: #e9ffe9;
            border-left: 4px solid #5cb85c;
        }
        .errorWrap {
            padding: 10px;
            margin: 10px 0;
            background: #ffe9e9;
            border-left: 4px solid #d9534f;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h3 class="text-center text-primary mb-4">Student Leave Management System</h3>

    <?php if ($msg): ?>
        <div class="<?= strpos($msg, 'successfully') !== false ? 'succWrap' : 'errorWrap' ?>">
            <?= htmlentities($msg) ?>
        </div>
    <?php endif; ?>

    <?php if (!$showPasswordForm && !isset($_POST['change'])): ?>
        <form method="post">
            <div class="form-group">
                <label for="emailid">Enter Registered Email ID</label>
                <input type="text" class="form-control" name="emailid" id="emailid" required>
            </div>
            <div class="form-group">
                <label for="stuid">Enter Registered Student ID</label>
                <input type="text" class="form-control" name="stuid" id="stuid" required>
            </div>
            <button type="submit" name="submit" class="btn btn-primary">Verify</button>
        </form>
    <?php elseif ($showPasswordForm): ?>
        <form method="post">
            <div class="form-group">
                <label for="newpassword">New Password</label>
                <input type="password" class="form-control" name="newpassword" id="newpassword" required>
            </div>
            <div class="form-group">
                <label for="confirmpassword">Confirm New Password</label>
                <input type="password" class="form-control" name="confirmpassword" id="confirmpassword" required>
            </div>
            <button type="submit" name="change" class="btn btn-success">Change Password</button>
        </form>
    <?php endif; ?>
</div>
</body>
</html>
