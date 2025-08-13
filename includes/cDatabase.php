<?php
//File written by Ryan Campbell
//June 2005 - Particletree
//Class to handle database operations
class cDatabase {
  //class variables defined in constructor
  var $host;
  var $user;
  var $password;
  var $databaseName;
  //constructor - needed for connection string
  function cDatabase($hostName, $userName, $passwordName, $databaseName){
    $this->host = $hostName;
    $this->user = $userName;
    $this->password = $passwordName;
    $this->database = $databaseName;
  }
  //loop through paired arrays buildng an sql INSERT statement
  function sqlInsert($dataNames, $dataValues, $tableName){
	  $sqlNames = "INSERT INTO " . $tableName . "(";
	  for($x = 0; $x < count($dataNames); $x++) {
		  if($x != (count($dataNames) - 1)) {
			  $sqlNames = $sqlNames . $dataNames[$x] . ", ";
			  $sqlValues = $sqlValues . "'" . $dataValues[$x] . "', ";
		  }
		  else {
			  $sqlNames = $sqlNames . $dataNames[$x] . ") VALUES(";
			  $sqlValues = $sqlValues . "'" . $dataValues[$x] . "')";
		  }
	  }
	  //echo "Values are stored";
	  //echo $sqlNames . $sqlValues;
	  $this->ExecuteNonQuery($sqlNames . $sqlValues);
  }
  //loop through paired arrays buildng an sql UPDATE statement
  function sqlUpdate($dataNames, $dataValues, $tableName, $condition){
	  $sql = "UPDATE " . $tableName . " SET ";
	  for($x = 0; $x < count($dataNames); $x++) {
		  if($x != (count($dataNames) - 1)) {
			  $sql = $sql . $dataNames[$x] . "= '" . $dataValues[$x] . "', ";
		  }
		  else {
			  $sql = $sql . $dataNames[$x] . "= '" . $dataValues[$x] . "' ";
		  }
	  }
	  $sql = $sql . $condition;
	  //echo $sql;
    $this->ExecuteNonQuery($sql);
  }
//////////////////////////////////////////////////////delete data////////
   function sqlDelete($tableName, $condition) {
      $sql = "DELETE FROM " . $tableName. " " ;
      $sql = $sql .  $condition ;
	  $this ->ExecuteNonQuery($sql);
	  }
  //execute a query
 function ExecuteNonQuery($sql){
	  $conn = mysqli_connect($this->host, $this->user, $this->password);
    mysqli_select_db ($this->database);
	  $rs = mysqli_query($sql,$conn);
   // settype($rs, "null");
	  mysqli_close($conn);
  }
   //execute a query and return a recordset
  function ExecuteReader($query){
    $conn = mysqli_connect($this->host, $this->user, $this->password);
    mysqli_select_db ($this->database);
	  $rs = mysqli_query($query,$conn);
    mysqli_close($conn);
    return $rs;
 } 
 	
}

?>