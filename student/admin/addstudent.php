<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('includes/config.php');

if (!isset($_SESSION['alogin']) || strlen($_SESSION['alogin']) == 0) {
    header('location:index.php');
    exit;
}

$msg = '';
$error = '';

if (isset($_POST['add'])) {
    // Get form data
    $stuid      = $_POST['stucode'];
    $fname      = $_POST['firstName'];
    $lname      = $_POST['lastName'];
    $email      = $_POST['email'];
    $password   = $_POST['password'];
    $confPass   = $_POST['confirmpassword'];
    $gender     = $_POST['gender'];
    $dob        = $_POST['dob'];
    $department = $_POST['department'];
    $address    = $_POST['address'];
    $city       = $_POST['city'];
    $country    = $_POST['country'];
    $mobileno   = $_POST['mobileno'];
    $semester   = $_POST['semester'];
    $section    = $_POST['section'];
    $status     = 1;

    if ($password !== $confPass) {
        $error = "Password and Confirm Password do not match!";
    } else {
        $hashedPassword = md5($password);

        try {
            $sql = "INSERT INTO tblstudents (
                StuId, FirstName, LastName, EmailId, Password, Gender, Dob, Department,
                Address, City, Country, Phonenumber, Semester, Section, Status
            ) VALUES (
                :stuid, :fname, :lname, :email, :password, :gender, :dob, :department,
                :address, :city, :country, :mobileno, :semester, :section, :status
            )";

            $query = $dbh->prepare($sql);
            $query->bindParam(':stuid', $stuid);
            $query->bindParam(':fname', $fname);
            $query->bindParam(':lname', $lname);
            $query->bindParam(':email', $email);
            $query->bindParam(':password', $hashedPassword);
            $query->bindParam(':gender', $gender);
            $query->bindParam(':dob', $dob);
            $query->bindParam(':department', $department);
            $query->bindParam(':address', $address);
            $query->bindParam(':city', $city);
            $query->bindParam(':country', $country);
            $query->bindParam(':mobileno', $mobileno);
            $query->bindParam(':semester', $semester);
            $query->bindParam(':section', $section);
            $query->bindParam(':status', $status);

            $query->execute();
            $lastInsertId = $dbh->lastInsertId();

            if ($lastInsertId) {
                $msg = "Student record added successfully!";
            } else {
                $error = "Database insert failed!";
            }
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}
?>

<!-- HTML begins here -->
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin | Add Student</title>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="../assets/plugins/materialize/css/materialize.min.css"/>
    <script src="../assets/plugins/jquery/jquery-2.2.0.min.js"></script>
</head>
<body>
<?php include('includes/header.php'); ?>
<?php include('includes/sidebar.php'); ?>

<main class="mn-inner">
    <div class="row">
        <div class="col s12">
            <h5 class="blue-text">Add Student</h5>
        </div>
        <div class="col s12">
            <?php if ($error): ?>
                <div class="red-text"><strong>ERROR:</strong> <?= htmlentities($error) ?></div>
            <?php elseif ($msg): ?>
                <div class="green-text"><strong>SUCCESS:</strong> <?= htmlentities($msg) ?></div>
            <?php endif; ?>

            <form method="post" name="addstu">
                <div class="input-field">
                    <input type="text" name="stucode" required>
                    <label>Student Code</label>
                </div>

                <div class="input-field">
                    <input type="text" name="firstName" required>
                    <label>First Name</label>
                </div>

                <div class="input-field">
                    <input type="text" name="lastName" required>
                    <label>Last Name</label>
                </div>

                <div class="input-field">
                    <input type="email" name="email" required>
                    <label>Email</label>
                </div>

                <div class="input-field">
                    <input type="password" name="password" required>
                    <label>Password</label>
                </div>

                <div class="input-field">
                    <input type="password" name="confirmpassword" required>
                    <label>Confirm Password</label>
                </div>

                <div class="input-field">
                    <select name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                    <label>Gender</label>
                </div>

                <div class="input-field">
                    <input type="date" name="dob">
                    <label>Date of Birth</label>
                </div>

                <div class="input-field">
                    <select name="department" required>
                        <option value="">Select Department</option>
                        <?php
                        $sql = "SELECT DepartmentName FROM tbldepartments";
                        $query = $dbh->prepare($sql);
                        $query->execute();
                        $departments = $query->fetchAll(PDO::FETCH_OBJ);
                        foreach ($departments as $dept) {
                            echo "<option value='{$dept->DepartmentName}'>{$dept->DepartmentName}</option>";
                        }
                        ?>
                    </select>
                    <label>Department</label>
                </div>

                <div class="input-field">
                    <input type="text" name="address" required>
                    <label>Address</label>
                </div>

                <div class="input-field">
                    <input type="text" name="city" required>
                    <label>City</label>
                </div>

                <div class="input-field">
                    <input type="text" name="country" required>
                    <label>Country</label>
                </div>

                <div class="input-field">
                    <input type="tel" name="mobileno" maxlength="10" required>
                    <label>Mobile No.</label>
                </div>

                <div class="input-field">
                    <select name="semester" required>
                        <option value="">Select Semester</option>
                        <?php for ($i = 1; $i <= 8; $i++) {
                            echo "<option value='$i'>Semester $i</option>";
                        } ?>
                    </select>
                    <label>Semester</label>
                </div>

                <div class="input-field">
                    <select name="section" required>
                        <option value="">Select Section</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="C">C</option>
                        <option value="D">D</option>
                    </select>
                    <label>Section</label>
                </div>

                <button class="btn waves-effect waves-light" type="submit" name="add">Add Student</button>
            </form>
        </div>
    </div>
</main>

<script src="../assets/plugins/materialize/js/materialize.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        M.AutoInit();
    });
</script>

</body>
</html>