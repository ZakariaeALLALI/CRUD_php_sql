<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD php</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="js/js.js"></script>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div>
        <h1>CRUD PHP Application</h1>
        <p>Welcome to the CRUD PHP application. This application allows you to Create, Read, Update, and Delete user records from a MySQL database.</p>
    </div>

    <div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Solde</th>
                </tr>
            </thead>
            <tbody id="users-body">
            </tbody>
        </table>
    </div>

    <div>
        <h2>Add New User</h2>
        <form id="addUserForm">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="solde">Solde:</label>
            <input type="number" id="solde" name="solde" value="0">

            <button type="submit">Add User</button>
        </form>
    </div>

</body>
</html>