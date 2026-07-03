<?php
    require_once("../includes/dbconn.php");
    if(!empty($_POST["emailid"])) {
        $email= $_POST["emailid"];
        if (filter_var($email, FILTER_VALIDATE_EMAIL)===false) {

            echo "error : You did not enter a valid email.";
        } else {
            $result ="SELECT count(*) FROM userRegistration WHERE email=?";
            $stmt = $mysqli->prepare($result);
            $stmt->bind_param('s',$email);
            $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();
    if($count>0){
    echo "<span style='color:red'> Email already exist! Try using new one.</span>";
        } else {
            echo "<span style='color:green'> Email available for registration!!</span>";
        }
     }
    }

    if(!empty($_POST["oldpassword"])) {
        session_start();
        $pass=md5($_POST["oldpassword"]);
        $sid=$_SESSION['id'];
        $result ="SELECT password FROM userregistration WHERE id=? AND password=?";
        $stmt = $mysqli->prepare($result);
        $stmt->bind_param('is',$sid,$pass);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows > 0) 
            echo "<span style='color:green'> Password matched.</span>";
        else 
            echo "<span style='color:red'>Password does not match!</span>";
    }


    if(!empty($_POST["roomno"])) {
    $roomno=$_POST["roomno"];
    $result ="SELECT count(*) FROM registration WHERE roomno=?";
    $stmt = $mysqli->prepare($result);
    $stmt->bind_param('i',$roomno);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();
    if($count>0)
    echo "<span style='color:red'>$count. seats are already full.</span>";
    else
        echo "<span style='color:red'>All Seats are Available</span>";
    }
?>