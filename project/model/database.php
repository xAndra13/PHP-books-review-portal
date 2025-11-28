<?php

// The singleton class that handles tha database
class Database 
{
    private static $instance = null;
    private $connection;

    private function __construct() 
    {
        // Adjust host/port if using Docker service name
        $host = "mysql";
        $port = "3306";
        $dbname = "bookdb";
        $user = "alina";
        $pass = "alina";

        try 
        {
            $this->connection = new PDO("mysql:host=$host;port=$port;dbname=$dbname", $user, $pass);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } 
        catch (PDOException $e) 
        {
            die("Database connection failed: " . $e->getMessage());
        }
    }

    // Singleton pattern
    public static function getInstance() 
    {
        if (self::$instance === null) 
        {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection() 
    {
        return $this->connection;
    }
}

?>