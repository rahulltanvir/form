<?php

class formNew{
    

    public function __construct()
    {
        $dbHost="localhost" ;
        $dbUser="rooot" ; 
        $dbPass="" ; 
        $dbName="form";

        $conn=new mysqli($dbHost,$dbUser,$dbPass,$dbName);
        if($conn->connect_error){
            echo $conn->connect_error;
        }else{
            echo "Connect";
        }
        

    }
}




?>