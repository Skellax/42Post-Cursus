<?php

require_once 'variables.php';

class DataBase {
    
    private ?\PDO $database = null;

    public function dbConnect(): \PDO 
    {
        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', MYSQL_HOST, MYSQL_PORT, MYSQL_NAME);
        $max_tries = 5;
        $tries = 0;

        try {
            if ($this->database === null) {
                while ($tries < $max_tries) {
                    try {
                        $this->database = new \PDO(
                            $dsn,
                            MYSQL_USER,
                            MYSQL_PASSWORD
                        );
                        $this->database->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
                        $this->database->setAttribute(\PDO::ATTR_DEFAULT_FETCH_MODE, \PDO::FETCH_ASSOC);
                        break;
                    } catch (\PDOException $e) {
                        $tries++;
                        if ($tries >= $max_tries) {
                            throw $e;
                        }
                        sleep(1);
                    }
                }
            }
            return $this->database;
        } catch (\PDOException $e) {
            die ("Database unavailable: Please try again in a few moments." );
        }
    }
}