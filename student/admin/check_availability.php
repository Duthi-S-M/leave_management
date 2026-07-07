<?php 
require_once("includes/config.php");

// code for stuid availability
if (!empty($_POST["stucode"])) {
    $stuid = $_POST["stucode"];
    
    $sql = "SELECT StuId FROM tblstudents WHERE StuId = :stuid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':stuid', $stuid, PDO::PARAM_STR);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);

    if ($query->rowCount() > 0) {
        echo "<span style='color:red'> student id already exists.</span>";
        echo "<script>$('#add').prop('disabled',true);</script>";
    } else {
        echo "<span style='color:green'> student id available for Registration.</span>";
        echo "<script>$('#add').prop('disabled',false);</script>";
    }
}

// code for emailid availability
if (!empty($_POST["emailid"])) {
    $emailid = $_POST["emailid"];
    
    $sql = "SELECT EmailId FROM tblstudents WHERE EmailId = :emailid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':emailid', $emailid, PDO::PARAM_STR);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);

    if ($query->rowCount() > 0) {
        echo "<span style='color:red'> Email id already exists.</span>";
        echo "<script>$('#add').prop('disabled',true);</script>";
    } else {
        echo "<span style='color:green'> Email id available for Registration.</span>";
        echo "<script>$('#add').prop('disabled',false);</script>";
    }
}
?>