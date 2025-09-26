 <!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student Records</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f0f0f0;
        color: #333;
        font-size: 1rem; 
        margin: 0;
        padding: 100px;
         min-height: 100vh; 
    }
    .container {
        display: flex;
        justify-content: space-around; 
        align-items: center; 
        padding: 50px 20px; 
        width: 100%;
        max-width: 1200px;
        margin-bottom: 25px;
    }
    .status-message {
        width: 25%;
        text-align: center;
        padding-right: 20px;
    }
    .data-table-section {
        width: 50%; 
    }
    h3 {
        text-align: center; 
        font-size: 1.5rem;
        margin-top: 0;
    }
     pre {
        background-color: #fff;
        padding: 20px;
        border-radius: 0; 
        box-shadow: none; 
        overflow-x: auto;
        white-space: pre; 
        border: 1px solid #ccc; 
        }
    a {
        position: fixed;
        top: 50%;
        right: 0;
        transform: translateY(-50%); 
        text-decoration: none;
        color: #fff;
        background-color: #007BFF;
        padding: 20px 25px; 
        border-radius: 0; 
        transition: background-color 0.3s ease;
        font-size: 1rem; 
        font-weight: bold;
        margin-top: 100px;
        z-index: 1000; 
        }
    a:hover {
        background-color: #0056b3;
    }
</style>
</head>
    <body>

    <?php
    $myfile = "students.txt";

    // SAVE NEW RECORD 
    if (isset($_POST['save'])) {

    
        $id     = htmlspecialchars($_POST['IDnum']);
        $fname  = htmlspecialchars($_POST['first_name']);
        $lname  = htmlspecialchars($_POST['last_name']);
        $age    = htmlspecialchars($_POST['Age']);
        $date   = htmlspecialchars($_POST['Date']);
        $Course = htmlspecialchars($_POST['Course']);

    
        $line = "$id | $fname | $lname | $date | $age | $Course\n";

        
        $handle = fopen($myfile, "a");
        fwrite($handle, $line);
        fclose($handle);

        echo "<p>Student Information Saved!</p>";
    }

    // CLEAR RECORDS 
    if (isset($_POST['clear'])) {
    
        $handle = fopen($myfile, "w");
        fclose($handle);
        echo "<p>Deleted All Records.</p>";
    }

    // DISPLAY CURRENT RECORDS
    if (file_exists($myfile)) {
        echo "<h3>Registered Students</h3><pre>";
        echo htmlspecialchars(file_get_contents($myfile));
        echo "</pre>";
    }
    ?>

    <p><a href="index.php">Back to Form</a></p>

</body>
</html>
