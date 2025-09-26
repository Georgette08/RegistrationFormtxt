<!DOCTYPE html> 
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Registration Form</title>
    <style>
        body {
            background-image: url(a.jpg);
            background-attachment: fixed;
            background-size: 100% 100%;
            background-repeat: no-repeat;
            background-position: center;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
         * {
           box-sizing: border-box;
         }
        h2 {
            text-align: center;
            color: white; 
            font-family: Lucida Sans Unicode;
        }
        .form-container {
            width: 60%;
            max-width: 350px;
            margin: 10px auto; 
            padding: 10px;
            background-color: rgba(197, 128, 168, 0.7); 
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            align-items: center;
        }
        .course-group {
            padding: 10px;
            background-color: rgba(255, 255, 255, 0.7);
            border-radius: 5px;
            margin-bottom: 10px;
        }
        .radio-options {
            display: flex;
            justify-content: space-around;
        }
        .radio-options label {
            margin-left: 5px;
        }
        .input-group {
            display: flex;
            align-items: center;
            background-color: white; 
            border-radius: 5px;
            margin-bottom: 10px;
        }
        .side-by-side {
            display: flex;
            gap: 10px;
        }
        .input-group .icon {
            padding: 10px;
            width: 40px;
            height: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: rgb(97, 9, 90);
            color: rgb(136, 108, 143);
            text-align: center;
            font-size: 15px;
        }
        .input-group .input-field {
            flex: 1;
            padding: 10px;
            border: none;
            outline: none;
            background-color: transparent;
        }
        #Age {
            width: 107px;
            flex-grow: 0;
        }
        .btn {
            display: inline-block;
            width: 49%;
            padding: 10px;
            background: rgb(97, 9, 90);;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
         }
        .btn:hover { background: #0bb3a7; }
        .form-container select {
            width: 100%;
            padding: 8px;
            margin-bottom: 5px;
            border: 1px solid  rgb(97, 9, 90);;
            border-radius: 8px;
            }
    </style>
</head>
    <body>
        <div class="form-container">
            <h2>Registration Form</h2>
            <form action="display.php" method="post">
                <div class="input-group">
                    <i class="fa fa-user icon"></i>
                    <input class="input-field" type="text" placeholder="ID Number"  name="IDnum" id="IDnum">
                </div> 
                <div class="input-group">
                    <i class="fa fa-user icon"></i>
                    <input class="input-field" type="text" placeholder="First name"  name="first_name" id="first_name" autocomplete="given-name">
                </div> 
                <div class="input-group">
                    <i class="fa fa-user icon"></i> 
                    <input class="input-field" type="text" placeholder="Last name" name="last_name" id="last_name">
                </div>
                <div class="side-by-side">
                    <div class="input-group"> 
                        <i class="fa fa-calendar-o icon"></i>
                        <input class="input-field" type="number" placeholder="Age" name="Age" id="Age">
                    </div>
                    <div class="input-group">
                        <i class="fa fa-birthday-cake icon"></i>
                        <input class="input-field" type="date" name="Date" id="Date" >
                    </div>
                </div> 
                <div class="course-group">
                    <select name="Course">
                    <option value="" disabled selected>Select Course</option>
                    <option>Bachelor of Science in Information Technology</option>
                    <option>Bachelor of Science in Computer Science</option>
                    <option>Bachelor of Science in Information Systems</option>
                    </select>
                </div>
                <button class="btn" type="submit" name="save">Submit</button>
                <button class="btn" type="submit" name="clear">Clear Records</button>
            </form>
        </div>
</body>
</html>