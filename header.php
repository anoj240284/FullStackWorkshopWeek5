<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Portfolio Manager</title>
    <style>
       
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin: 40px 0 30px;
            font-size: 2.2rem;
        }

        nav {
            text-align: center;
            background-color: #34495e;
            padding: 15px 0;
            margin-bottom: 40px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.1rem;
            margin: 0 20px;
            padding: 10px 15px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        nav a:hover {
            background-color: #1abc9c;
        }

       
        @media (max-width: 600px) {
            nav a {
                display: block;
                margin: 10px 0;
            }
        }
    </style>
</head>
<body>
    <h1>Student Portfolio Manager</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="add_student.php">Add Student Info</a>
        <a href="upload.php">Upload Portfolio File</a>
        <a href="students.php">View Students</a>
    </nav>
</body>
</html>