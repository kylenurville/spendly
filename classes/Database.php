<?php

class Database
{
    private string $host = "localhost";
    private string $username = "root";
    private string $password = "root";
    private string $database = "spendly";

    public function connect(): mysqli
    {            
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        return new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->database
        );
    }
}