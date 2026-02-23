<?php
include 'autoloader.php';
?>
<html>

<head>
    <title>Welcome to LAMP Infrastructure</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
    <script src="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
</head>

<body>
    <div class="container-fluid">
        <?php
        echo "<h1>Hello, Welcome DAW Student!</h1>";

        echo "<h2>pdo example</h2>";
        $conn1 = new connection();
        $conn = $conn1->getConn();

        $stmt = $conn->prepare('INSERT INTO Person(id, name) VALUES (?, ?)');
        $id = 444;
        $name = "NombrePrueba4";
        $stmt->execute([$id, $name]);

        $consulta = "SELECT * FROM Person";
        $result = $conn1->getConn()->query($consulta);



        // Consulta de datos
        echo '<table class="table table-striped">';
        echo '<thead><tr>';

        for ($i = 0; $i < $result->columnCount(); $i++) {
            $nombres = $result->getColumnMeta($i);
            echo "<th>" . $nombres['name'] . "</th>";
        }

        echo '</tr></thead>';
        while ($value = $result->fetch(PDO::FETCH_ASSOC)) {
            echo '<tr>';
            foreach ($value as $element) {
                echo '<td>' . $element . '</td>';
            }
            echo '</tr>';
        }
        echo '</table>';

        ?>
    </div>
</body>

</html>