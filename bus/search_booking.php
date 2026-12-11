<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Ticket</title>
    
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background-color: #f4f4f4;
        }
        .container {
            width: 40%;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px gray;
            margin-top: 50px;
        }
        input, button {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid gray;
        }
        button {
            background-color:orange;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: dark orange;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Search Ticket</h2>
        <form action="searched_ticket.php" method="GET">
            <input type="text" name="pname" placeholder="Enter Your Name" required>
            <input type="text" name="bookid" placeholder="Enter Ticket No" required>
            <button type="submit">Search</button>
        </form>
    </div>
</body>

</html>