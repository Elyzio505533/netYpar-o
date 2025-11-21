<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP</title>
    <style>
        table {
            width: 75%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 18px;
            font-family: Arial, Helvetica, sans-serif;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 12px: 5px;
            text-align: left;
        }
        table thead th {
            background-color : #fff;
            font-weight: bold;
            color: #333;
            text-transform: uppercase;
        }
        table tbody tr:nth-child(odd) {
            background-color: #ddd;
        }
        table tbody tr:hover {
            background-color: #f1f1f1;
        }
        table .btn {
            padding: 8px 12px;
            background-color: #4caf4c;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            font-size: 16px;
        }
        a {
            text-decoration: none;
        }


table .action-buttons {
    display: flex;                    
    gap: 10px;                        
}
table .btn:hover {
    background-color: #45a049;
}

table .btn.delete {
    background-color: #f44336;
}

table .btn.delete:hover {
    background-color: #e53935;
}

table .btn.edit {
    background-color: #2196F3;
}

table .btn.edit:hover {
    background-color: #1e88e5;
}
    </style>
</head>
<body>
    <?php include('./users.php'); ?>
    <h2>Ajouter un utilisateur</h2>
    <form action="add_users.php" method="POST">
        <label for="firsname">Prénom :</label>
        <input type="text" id="firsname" name="firsname" required>
        <label for="lastname">Nom :</label>
        <input type="text" id="lastname" name="lastname" required>
        <label for="birthdate">Age :</label>
        <input type="date" id="birthdate" name="birthday" required>
        <label for="email">Email :</label>
        <input type="email" id="email" name="email" required>
        <label for="password">Mot de passe :</label>
        <input type="password" id="password" name="password" required>

       
       
        <input type="submit" value="Ajouter l'utilisateur" >
    </form>
</body>
</html>