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

    $sql = "SELECT username, email, grade, password, subjects, marks
            FROM User
            WHERE user_id = '{$_SESSION['user']}'";

    $result = $conn -> query($sql);

    if ($result === false) {
        die("<p>Query error</p>");
    } //Error handling

    while ($row = $result -> fetch_assoc()) {
        echo "<form class= \"MyInfo\" action= \"\" method= \"post\">";
        echo "<label for=\"username\">Username</label>";
        echo "<input type= \"text\" name= \"username\" value= \"{$row['username']}\">";
        echo "<label for=\"mail\">E-Mail</label>";
        echo "<input type= \"text\" name= \"mail\" value= \"{$row['email']}\">";

        if ($row['grade'] == 8) {
            echo "<select name= \"grade\" id= \"grade\" placeholder= \"Grade 8 - 11\">
                      <option value= \"12\">Grade 12</option>
                      <option value= \"12\">Matriculated</option>
                </select><br>";
        } else if ($row['grade'] == 12) {
            echo "<select name= \"grade\" id= \"grade\" placeholder= \"Grade 12\">
                    <option value= \"12\">Matriculated</option>
                </select><br>";
        } else {
            echo "<label for=\"grade\">Grade</label>";
            echo "<input type= \"text\" name= \"grade\" value= \"{$row['grade']}\">";
        }

        echo "<label for=\"\">Password</label>";
        echo "<input type= \"text\" name= \"password\" value= \"{$row['grade']}\">";

        echo "<label for=\"newPassword\">New Password</label>";
        echo "<input type= \"text\" name= \"newPassword\">";
        echo "<input type= \"submit\" value= \"Edit\" id= \"editBtn\">";
    }

    //Closes the Connection
    $conn -> close();
?>