<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>

    <body>
        <form action="index.php" method="post">
            <input type="email" name="email" id="email" placeholder="Email">
            <input type="password" name="password" id="password" placeholder="Password">
            <button type="submit">Submit</button>
        </form>

        <?php
        try {
            $pdo = new PDO('sqlite:database.sqlite');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            echo "Connected successfully!";
        } catch (PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $pwd = $_POST['password'];

            $hashedPassword = password_hash($pwd, PASSWORD_DEFAULT);

            $query = "INSERT INTO users (email, pwd) VALUES (:email, :pwd);";

            $stmt = $pdo->prepare($query);

            $stmt->bindValue(":email", $email);
            $stmt->bindValue(":pwd", $hashedPassword);

            $stmt->execute();
        }

        ?>
    </body>

</html>