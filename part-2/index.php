<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>

    <body>
        <form action="index.php" method="post">
            <textarea name="note" id="note" placeholder="Note"></textarea>
            <button type="submit">+ Add Note</button>
        </form>
        <?php
        try {
            $pdo = new PDO('sqlite:database.sqlite');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // echo "Connected successfully!";
        } catch (PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $note = trim($_POST['note']);

            $query = "INSERT INTO notes (message) VALUES (:message);";
            $stmt = $pdo->prepare($query);
            $stmt->bindValue(":message", $note);
            $stmt->execute();
        }

        $query = "SELECT * FROM notes;";
        $stmt = $pdo->query($query);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rows as $note) {
            echo htmlspecialchars($note['message'], ENT_QUOTES, "UTF-8") . '<br />';
        }
        ?>
    </body>

</html>