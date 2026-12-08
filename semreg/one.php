<?php

include 'opendb.php';
$result = db_query("select * from registration");


while ($row = db_fetch_array($result)) {  
    echo $row['name']."<br />";  
    }  
    db_close();  
    
?>