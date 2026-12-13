<?php 
    //Security
    require_once('secure.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="a6aa2143-ee38-4807-95b8-9bc70833fc20.png">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="search.css">
    <link rel="js" href="search.js">
    <title>Search</title>
</head>
<body>
    <header style="background-color: lightblue; font-family: 'Courier New', Courier, monospace;">
        
        <table width = "100%">
            <tr>
                <td width = "20%">
                    <img src="WhatsApp Image 2024-09-11 at 21.31.03_9560cae1.jpg" alt="logo" width="100%" height="100%">
                </td>
                <td style="color: brown; text-align: center;">
                    <h1>CollegeCompass</h1>
                    <h2>Navigating Your Future,  Made Easier.</h2>
                </td>
            </tr>
        </table>

    </header>

    <nav style="font: 1em sans-serif;">
        <ul class="tab">
            <li class="item"><a class="nav" href="homeUpdtd.php">Home</a></li>
            <li  class="item"><a class="nav" href="searchUpdtd.php">Search</a></li>
            <li class="item"><a class="nav" href="myInfo.php">myInfo</a></li>
            <li class="item"><a class="nav" href="about.html">About Us</a></li>
            <li><a class="logout" href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <section class="Marks" style="font: 1em sans-serif;">

        <h3 style="padding-left: 3% ;">Enter Marks</h3>

        <form class="form" action="markUpload.php" method="post">
            <fieldset>
             <legend>My Marks:</legend>

             <br>
             <label for="subjects">Choose a Subject:</label>
             <br>

             <select name="subjects" id="subjects" placeholder="subject">
               <option value="MATH">Mathematics</option>
               <option value="GEO">Geography</option>
               <option value="PHY">Physical Sciences</option>
               <option value="LF">Life Sciences</option>
               <option value="XHOSAfal">IsiXhosa First Additional Language</option>
               <option value="XHOSA">IsiXhosa Home Language</option>
               <option value="ENGfal">English First Additional Language</option>
               <option value="ENG">English Home Language</option>
               <option value="LO">Life Orientation</option>
             </select><br>

             <br><input type="text" name="mark" id="mark" placeholder="Mark" size="28"><br>
             <br><input type="submit" value="Submit" id="markBtn" onclick="markValidation()">
            </fieldset>
        </form><br><br><br><br>
        <script src="search.js"></script>
        <div class="table">

        <?php 
            //DB Credentials
            require_once('config.php');

            $conn = new mysqli(SERVERNAME, USERNAME, PASSWORD, DBNAME);

            if($conn -> connect_error){
                die("<p>Connection Error<\p>");
            }

            $sql = "SELECT subjects, marks FROM User WHERE user_id = '{$_SESSION['user']}'";

            $result = $conn -> query($sql);

            if($result === false){
                die("<p>Query Error<p>");
            }

            if ($result  -> num_rows > 0){

                echo "<table width = \"80%\">
                        <tr style= \"background-color: orange;\">
                            <td>Subject</td>
                            <td>Mark</td>
                        </tr>";

                while ($row = $result -> fetch_assoc()){
                    echo "<tr>";
                    echo "<td>{$row['subjects']}</td>";
                    echo "<td>{$row['marks']}</td>";
                    echo "</tr>";
                }
                echo "</table><br>";

            } else {
                echo "<table width = \"80%\">
                        <tr style= \"background-color: orange;\">
                            <td>Subject</td>
                            <td>Mark</td>
                        </tr>
                        <tr>
                            <td>i.e Mathematics</td>
                            <td>48</td>
                        </tr>
                        <tr>
                            <td>...</td>
                            <td>...</td>
                        </tr>
                    </table><br>";
            }
        ?>

        <br><a href="find.php"><button class="button" style="vertical-align:middle"><span>Find</span></button></a>
    </div>
    </section>

    <section class="Results" style="font: 1em sans-serif;">

        <p>A table/list of the Possible choices of institutes and courses</p>
        <?php require('find.php'); ?>

    </section>

    <footer style="background-color: lightblue; font-family: 'Courier New', Courier, monospace;">
        <hr>
        <p> &copy; copyright reserved</p> 
        <p>Author: theGroup &nbsp; 02-Sept-2024</p>
        <p><a href="mailto:thegroup@gmail.com">thegroup@gmail.com</a></p><br>
    </footer>
</body>
</html>