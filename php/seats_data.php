<?php
    header('Content-Type: application/json');

    require_once __DIR__ . '/config.php';
    @$db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    $date = $_POST["date"];
    $time = $_POST["time"];
    $cinema = $_POST["cinema"];
    $movie = $_POST["movie"];

    $qry = "SELECT seats FROM bookings where movie_id=$movie and date='$date' and timeslot=$time and cinema_id='$cinema'";

    $result = mysqli_query($db,$qry);

    $data = array();
    foreach ($result as $row) {
	    $data[] = $row;
    }

    mysqli_close($db);
    $fp = fopen("../trash.txt","w");
    if (!$fp){
        $message = "Error writing to file. Try again later!" ;
    }else{
        fwrite($fp, json_encode($data));
        $message = "File saved!"; 
    }
    fclose($fp);

    echo json_encode($data);
?>
