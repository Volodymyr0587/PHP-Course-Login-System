<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>

    <body>
        <?php
        try {
            $pdo = new PDO('sqlite:database.sqlite');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            echo "Connected successfully!";
        } catch (PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
        }

        session_set_cookie_params([
            "lifetime" => 0,
            "path" => "/",
            "domain" => "",
            "secure" => true,
            "httponly" => true,
            "samesite" => "Lax"
        ]);

        session_start();

        if (!isset($_SESSION["last_regeneration"])) {
            session_regenerate_id(true);
            $_SESSION["last_regeneration"] = time();
        } else {
            $interval = 60 * 30;
            if (time() - $interval >= $_SESSION["last_regeneration"]) {
                session_regenerate_id(true);
                $_SESSION["last_regeneration"] = time();
            }
        }
        ?>
    </body>

</html>