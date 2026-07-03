<?php 
    date_default_timezone_set('Asia/Kolkata');
    // Main variables 
    $welcome_string="Welcome"; 
    $numeric_date=date("G"); 
    
    // Conditionals based on military time 
    if($numeric_date>=0&&$numeric_date<=11) 
        $welcome_string="Good Morning,"; 
    else if($numeric_date>=12&&$numeric_date<=17) 
        $welcome_string="Good Afternoon,"; 
    else if($numeric_date>=18&&$numeric_date<=21) 
        $welcome_string="Good Evening,";
    else if($numeric_date>=22&&$numeric_date<=24) 
        $welcome_string="Good Night,"; 

    $aid=$_SESSION['id'];
    
    // Elite Bridge: Detection for legacy/modern DB connections in Admin panel
    if(isset($pdo)){
        $stmt = $pdo->prepare("SELECT username FROM admin WHERE id = ?");
        $stmt->execute([$aid]);
        $row = $stmt->fetch();
        $uname = ($row) ? $row['username'] : 'Admin';
    } else {
        $ret = "SELECT username FROM admin WHERE id=?";
        $stmt = $mysqli->prepare($ret);
        $stmt->bind_param('i', $aid);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res->fetch_object();
        $uname = ($row) ? $row->username : 'Admin';
    }
    
    echo "<h3 class='page-title text-truncate text-white font-weight-medium mb-1'>$welcome_string $uname!</h3>"; 
?>