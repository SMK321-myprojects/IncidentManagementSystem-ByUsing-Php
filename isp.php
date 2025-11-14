<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submit Incident</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            width: 60%;
            margin: 0 auto;
            padding: 30px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1), 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            transform: perspective(1000px) rotateX(5deg) rotateY(5deg);
        }

        .container:hover {
            transform: perspective(1000px) rotateX(0deg) rotateY(0deg) translateY(-10px);
            box-shadow: 0 16px 32px rgba(0, 0, 0, 0.15), 0 8px 12px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #0b1c1f;
        }

        .form-group {
            margin-bottom: 20px;
            padding: 5px;
        }

        label {
            font-size: 16px;
            margin-bottom: 5px;
            display: block;
            color: #0b1c1f;
        }

        input[type="text"], textarea, select {
            width: 100%;
            padding: 10px;
            padding-right: 15px;
            margin-top: 5px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        textarea {
            resize: vertical;
        }

        button {
            background-color: #C96868;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }

        button:hover {
            background-color: #0b1c1f;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            text-align: center;
            color: #7EACB5;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Submit Incident</h1>
        <form action="submit_issue.php" method="post">
            <div class="form-group">
                <label for="title">Incident Title:</label>
                <input type="text" id="title" name="title" required>
            </div>

            <div class="form-group">
                <label for="description">Description:</label>
                <textarea id="description" name="description" rows="4" required></textarea>
            </div>

            <div class="form-group">
                <label for="priority">Priority:</label>
                <select id="priority" name="priority" required>
                    <option value="low">Low</option>
                    <option value="medium">Medium</option>
                    <option value="high">High</option>
                </select>
            </div>

            <div class="form-group">
                <label for="location">Location:</label>
                <input type="text" id="location" name="location">
            </div>

            <button type="submit">Submit Incident</button>
        </form>

        <br>
        <a href="defaultissues.html">View All Incidents</a>
    </div>
</body>
</html>
