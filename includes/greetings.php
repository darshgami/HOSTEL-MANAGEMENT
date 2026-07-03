<?php 
    if(!isset($_SESSION)) { session_start(); }
    date_default_timezone_set('Asia/Kolkata');
    // Main variables 
    $welcome_string="Welcome"; 
    $numeric_date=date("G"); 
    
    // Conditionals based on military time 
    if($numeric_date>=0&&$numeric_date<=11) 
        $welcome_string="Good Morning,"; 
    else if($numeric_date>=12&&$numeric_date<=17) 
        $welcome_string="Good Afternoon,"; 
    else if($numeric_date>=18&&$numeric_date<=23) 
        $welcome_string="Good Evening,"; 

    $fname = 'Elite Resident';
    
    if(isset($_SESSION['id'])){
        $aid = $_SESSION['id'];
        
        // Elite Bridge: Safe detection for database connections
        if(isset($pdo)){
            $stmt = $pdo->prepare("SELECT firstName FROM userregistration WHERE id = ?");
            $stmt->execute([$aid]);
            $row = $stmt->fetch();
            if($row) $fname = $row['firstName'];
        } elseif(isset($mysqli)){
            $ret = "SELECT firstName FROM userregistration WHERE id=?";
            $stmt = $mysqli->prepare($ret);
            $stmt->bind_param('i', $aid);
            $stmt->execute();
            $res = $stmt->get_result();
            $row = $res->fetch_object();
            if($row) $fname = $row->firstName;
        }
    }
    echo "<h3 class='page-title text-white font-weight-bold mb-1 elite-logo'>$welcome_string $fname!</h3>";
?>