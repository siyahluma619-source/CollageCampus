<?php
    //Security
    require_once('secure.php');
    
    //gets DB credentials
    require_once('config.php');

    //Establishes a Connection
    $conn = new mysqli(SERVERNAME, USERNAME, PASSWORD, DBNAME);

    if ($conn -> connect_error) {
        die("<p>Connection could Not be established</p>");
    } //Error Handling

    if ($_SESSION['grade'] != "grade 12" && $_SESSION['grade'] != "Matriculated") {
        $sql = "SELECT institution_name, applicationOpen_Date, applicationClosing_Date, description 
                FROM Institution 
                WHERE type = 'TVET'";
    } else {
        $sql = "SELECT institution_name, applicationOpen_Date, applicationClosing_Date, description 
                FROM Institution";
    }

    $result = $conn -> query($sql);

    
    if ($result === false) {
        die("<p>Query error</p>");
    } //Error handling

    //Create the table
    echo "<table class= \"application\" width = \"100%\">
            <tr style= \"background-color: orange;\">
                <td>Institution</td>
                <td>Opening Date</td>
                <td>Closing Date</td>
                <td width = \"60%\">Description</td>
                <td></td>
            </tr>";

    while($row = $result -> fetch_assoc()){
        echo "<td>{$row['institution_name']}</td>";
        echo "<td>{$row['applicationOpen_Date']}</td>";
        echo "<td>{$row['applicationClosing_Date']}</td>";
        echo "<td>{$row['description']}</td>";
        echo "<td></td>";
    }
    echo "</table>";

    //Closes the Connection
    $conn -> close();
?>