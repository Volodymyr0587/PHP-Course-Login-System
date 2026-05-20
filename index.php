<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>

    <body>
        <form action="index.php" method="post">
            <input type="email" name="email" id="" placeholder="Email">
            <input type="password" name="password" id="" placeholder="Password">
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

        $email = $_POST["email"];
        $password = $_POST["password"];

        // Prepare the statement with placeholders
        $query = "INSERT INTO users (email, pwd) VALUES (:email, :password);";
        $stmt = $pdo->prepare($query);
        // Bind
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':password', $password);
        // Execute 
        $stmt->execute();

        echo "New user created successfully";
        ?>
    </body>

</html>