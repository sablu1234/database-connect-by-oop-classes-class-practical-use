<?php

class Database{
    private $servername;
    private $username;
    private $password;
    private $dbname;

    protected function connect(){
        $this->servername = "localhost";
        $this->username = "root";
        $this->password = "";
        $this->dbname = "php_oop";

        $conn = new mysqli(
            $this->servername,
            $this->username,
            $this->password,
            $this->dbname,
        );
        return $conn; 
    }
}

#class to performed SQL queries
class Query extends Database{

    #function to get all data
    public function getData($table, $fields)
    {
         $sql = "SELECT $fields FROM $table";
        
        
        $result = $this->connect()->query($sql);
        return $result;
    }

    #function to insert data
    public function insertData($table, $param)
    {
        echo "<pre>";
        print_r($param);

        $fields = array();
        $values = array();
        foreach($param as $key => $value){
            $fields[] = $key;
            $values[] = $value;
        }

        $fields = implode(",", $fields);
        $values = implode("','", $values);
        $values = "'".$values ."' ";
        $sql = "INSERT INTO $table ($fields) VALUES($values)";
        
        $result = $this->connect()->query($sql);
        return $result;
    }

      #function to delete data
    public function deleteData($table, $field, $id)
    {
         $sql = "DELETE FROM $table user WHERE $field = $id";

        
        $result = $this->connect()->query($sql);
        return $result;
    }

    #function to get single record
    public function getDataById($table, $fields, $whereField, $id)
    {
        $sql = "SELECT $fields FROM $table WHERE $whereField = $id";

        
        $result = $this->connect()->query($sql);
        return $result;
    }

    #function to update data
    public function updateData($table, $param, $whereField, $id)
    {


        $sql = "UPDATE $table SET";

        $length = count($param);
        $i =1;

        foreach($param as $key => $value){
            if ($i == $length)
                $sql .= " $key='$value'";
            else
                $sql .= " $key='$value' , "; 
            $i++;
        }

        $sql .= "WHERE $whereField = $id";
        
        $result = $this->connect()->query($sql);
        return $result;
    }
}