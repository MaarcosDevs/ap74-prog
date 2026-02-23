<?php
class Connection {
    protected $conn;
    private $configFile = "confa.json";

    public function __construct() {
        $this->makeConnection();
    }

    private function makeConnection() {
        try{
        $configData = file_get_contents($this->configFile);
        $c = json_decode($configData, true);
        }
        catch(Exception $e){
            echo "<h3 style='color:red;'>Error en la conexión a Json:</h3>";
            echo "Error con el jsosososon";
        }
        finally {
            echo "<br>Fin del proceso de conexión JSON.";
        }

        // Declaro en variables lo de el JSON
        $host = $c['host'];
        $dbname = $c['db'];
        $user = $c['userName'];
        $pswrd = $c['password'];

        // DSN
        $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8";

        try {
            $this->conn = new PDO($user, $pswrd);
            echo "<h3 style='color:green;'>Conexión exitosa!</h3>";
        } catch (PDOException $e) {
            echo "<h3 style='color:red;'>Error en la conexión a PDO:</h3>";
            echo "<p>" . $e->getMessage() . "</p>";
        } finally {
            echo "<br>Fin del proceso de conexión.";
        }
    }

    public function getConn() {
        return $this->conn;
    }

    public function __destruct() {
        $this->conn = null;
    }
}
$conexion = new Connection();