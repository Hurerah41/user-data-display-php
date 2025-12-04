<?php

$userName = $_POST["name"];
$userEmail = $_POST["email"];
$userPass = $_POST["password"];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Data Table</title>
    <link rel="stylesheet" href="style.css">
</head>
<style>
    body {
    font-family: Arial, sans-serif;
    background-color: #f4f7f6;
    margin: 0;
    padding: 40px 20px;
}

.table-container {
    max-width: 900px;
    margin: 0 auto;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    overflow: hidden;
}

h1 {
    text-align: center;
    color: #333;
    padding-top: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

/* Styling for table headers */
th {
    background-color: #dc3545; 
    color: white;
    padding: 12px 15px;
    text-align: left;
    font-weight: 600;
}

/* Styling for table cells */
td {
    padding: 12px 15px;
    border-bottom: 1px solid #ddd;
    color: #333;
    font-family: 'Courier New', Courier, monospace; 
}

/* Zebra striping for better readability */
tbody tr:nth-of-type(even) {
    background-color: #f3f3f3;
}

/* The Animation: Smooth transition and subtle lift on hover */
tbody tr {
    transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
    cursor: pointer;
}

tbody tr:hover {
    background-color: #e0e0e0;
    transform: translateY(-2px); 
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15); 
}
.blurred{
        filter: blur(5px);
    }
    .blurred:hover {
        filter: none;
        
    }

/* Responsive design for mobile devices */
@media screen and (max-width: 600px) {
    table {
        border: 0;
    }

    table thead {
        display: none;
    }

    table, tbody, tr, td {
        display: block;
        width: 100%;
    }

    tr {
        margin-bottom: 15px;
        border: 1px solid #ddd;
        border-radius: 5px;
    }

    td {
        text-align: right;
        padding-left: 50%;
        position: relative;
    }

    td::before {
        content: attr(data-label);
        position: absolute;
        left: 15px;
        width: calc(50% - 30px);
        text-align: left;
        font-weight: bold;
        color: #555;
    }
}


</style>
<body>
    <div class="table-container">
        <h1>User Credentials Table</h1>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Password</th>
                </tr>
            </thead>
            <tbody>
                <!-- Example Data Row 1 -->
                <tr>
                    <td data-label="Name"><?php echo $userName ?></td>
                    <td data-label="Email"><?php echo $userEmail ?></td>
                    <td data-label="Password" class="blurred"><?php echo $userPass ?></td> 
                </tr>
             
              
            </tbody>
        </table>
    </div>
</body>
</html>

