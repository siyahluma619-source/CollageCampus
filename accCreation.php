<?php
    //Security
    require_once('secure.php');
    //gets DB credentials
    require_once('config.php');

    $name = $_REQUEST['name'];
    $surname = $_REQUEST['surname'];
    $mail = $_REQUEST['E-mail'];
    $username = $_REQUEST['username'];
    $grade = $_REQUEST['grade'];
    $password = $_REQUEST['confirm_password'];

    //Establishes a Connection
    $conn = new mysqli(SERVERNAME, USERNAME, PASSWORD, DBNAME);

    if ($conn -> connect_error) {
        die("<p>Connection could Not be established</p>");
    }

    $sql = "INSERT INTO User(firstname, surname, username, email, grade, password)
            VALUE ('$name', '$surname', '$username', '$mail', '$grade', '$password')";

    $result = $conn -> query($sql);

    if ($result === false) {
        die("<p>Query error</p>");
    }

    echo "Account Created successfully";

    //Close Connection
    $conn -> close();
?>