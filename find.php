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

    //Checks for the Type of user, to cater their course i.e from a varsity or TVET collage
    if ($_SESSION['grade'] == 8) { //Considers TVET Collages courses
        $sql = "SELECT (SELECT subjects FROM User WHERE user_id = '{$_SESSION['user']}') AS 'userSubjects', (SELECT marks FROM User WHERE user_id = '{$_SESSION['user']}') AS 'userMark', Institution.institution_name, Institution.description, Institution.applicationOpen_Date AS 'Opening Date', Institution.applicationClosing_Date AS 'Closing Date', CourseRequirements.min_marks, CourseRequirements.subject_combinations, CourseRequirements.course_name, CourseRequirements.institution
                FROM CourseRequirements 
                JOIN Institution
                ON CourseRequirements.institution = Institutions.institution_id 
                WHERE
                    -- Check if user's subjects and marks meet the requirements
                    -- Example using JSON functions (specific syntax might vary based on database):
                    JSON_CONTAINS(CourseRequirements.subject_combinations, userSubjects)
                AND 
                    JSON_EXTRACT(userMark, '$[0]') >= JSON_EXTRACT(CourseRequirements.min_marks, '$[0]')
                AND 
                    JSON_EXTRACT(userMark, '$[1]') >= JSON_EXTRACT(CourseRequirements.min_marks, '$[1]')
                AND
                    Institution.type == 'TVET'
                ";
    } else { //Considers Varsity courses
        $sql = "SELECT (SELECT subjects FROM User WHERE user_id = '{$_SESSION['user']}') AS 'userSubjects', (SELECT marks FROM User WHERE user_id = '{$_SESSION['user']}') AS 'userMark', Institution.institution_name, Institution.description, Institution.applicationOpen_Date AS 'Opening Date', Institution.applicationClosing_Date AS 'Closing Date', CourseRequirements.min_marks, CourseRequirements.subject_combinations, CourseRequirements.course_name, CourseRequirements.institution
                FROM CourseRequirements 
                JOIN Institution
                ON CourseRequirements.institution = Institutions.institution_id 
                WHERE
                    JSON_CONTAINS(CourseRequirements.subject_combinations, userSubjects)
                AND 
                    JSON_EXTRACT(userMark, '$[0]') >= JSON_EXTRACT(CourseRequirements.min_marks, '$[0]')
                AND 
                    JSON_EXTRACT(userMark, '$[1]') >= JSON_EXTRACT(CourseRequirements.min_marks, '$[1]')
                AND
                    Institution.type == 'Varsity'
                ";
        }   

    $result = $conn -> query($sql);
                    
    if ($result === false) die("<p>Query error when finding Courses Matched</p>"); //Error handling

    if($result  -> num_rows >= 1){ //Indicates the existance of a matched course.

        //Now it creates a table displaying the matched courses
        echo "<table class= \"application\" width = \"100%\">
                <tr style= \"background-color: orange;\">
                    <td>Institution</td>
                    <td>Opening Date</td>
                    <td>Closing Date</td>
                    <td>Course(s)</td>
                    <td width = \"60%\">Description</td>
                </tr>";

        while ($row = $result -> fetch_assoc()) {
            //Inserts the matched courses to the table with the users data for future reference.
            $sql = "INSERT INTO CoursesMatched(user_id, requirement_id) 
                    VALUES ('{$_SESSION['user']}', (SELECT requirement_id FROM CourseRequirements WHERE course_name = '{$row['course_name']}') )";

            $output = $conn -> query($sql);

            if ($output === false) {
                die("<p>Query error when Inserting into the CoursesMatched table</p>");
            } //Error handling

            echo "<tr>"; //Produces the rows of matched courses to the user.
            echo "<td>{$row['institution_name']}</td>";
            echo "<td>{$row['Opening Date']}</td>";
            echo "<td>{$row['Closing Date']}</td>";
            echo "<td>{$row['course_name']}</td>";
            echo "<td>{$row['description']}</td>";
            echo "</tr>";
        }

        echo "</table>";        
            
    } elseif ($result  -> num_rows == 0){ //Indicates that no courses were matched
        echo "<p>Sorry, No Institutions Found :(</p>";
    }
    
    //Closes the Connection
    $conn -> close();
?>