<?php
    //Security
    require_once('secure.php');
    //gets DB credentials
    require_once('config.php');

    $subject = $_REQUEST['subjects'];
    $mark = $_REQUEST['mark'];

    //Establishes a Connection
    $conn = new mysqli(SERVERNAME, USERNAME, PASSWORD, DBNAME);

    if ($conn -> connect_error) {
        die("<p>Connection could Not be established</p>");
    }

    // Create a JSON objects
    $subjetData = [
        'subject' => $subject
    ];

    $markData = [
        'subject' => $subject,
        'mark' => $mark
    ];

    // Encode the JSON object into a string
    $jsonSubject = json_encode($subjetData);
    $jsonMark = json_encode($markData);

    $sql = "INSERT INTO User(user_id, subjects, marks)
            VALUE ('{$_SESSION['user']}', '$jsonSubject', '$jsonMark')";

    $result = $conn -> query($sql);

    if ($result === false) {
        die("<p>Query error</p>");
    }

    echo "Data uploaded successfully";

    //Close Connection
    $conn -> close();
?>