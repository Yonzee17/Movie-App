<?php
header("Content-Type: application/json");
if(isset($_GET['t'])){
    $movieName = $_GET['t'];
}else{
    $movieName = "Jumanji";
}

$url = "https://www.omdbapi.com/?t=".$movieName."&apikey=3ceb3266";
$response = file_get_contents($url);
$data = json_decode($response,true);//converts json into php object
$title = $data['Title'];
$released = $data['Released'];
$poster = $data['Poster'];
$rating = $data['Ratings'][0]['Value'];
$genre = $data['Genre'];
$plot = $data['Plot'];
$runtime = $data['Runtime'];



$servername = "localhost";
$username = "root";
$password = "";
$database = "mv_db";

$conn = mysqli_connect($servername,$username,$password,$database);
if($conn){
   //echo "SQL conected <br>";
}else{
    echo "SQL connection failed<br>".mysqli_connect_error();
}

/*$createDatabase = "CREATE DATABASE mv_db";
if(mysqli_query($conn,$createDatabase)){
    echo "Database created sucessfully!";
}else{
    echo "Failed to create database!".mysqli_error();
}*/


/*$createTable = "CREATE TABLE film(Id int auto_increment PRIMARY KEY,
Title varchar(255) not null, Released varchar(255),Poster varchar(255) not null,Rating
float(10) not null,Genre varchar(255) not null,Plot varchar(255) not null,Runtime 
varchar(255) not null)";
if(mysqli_query($conn,$createTable)){
    echo "Table created sucessfully!";
}else{
    echo "Failed to create Tablr!".mysqli_error();
}*/

$moveData = "SELECT * FROM film WHERE title='$title'";
$result = mysqli_query($conn,$moveData);


if(mysqli_num_rows($result)>0){
 //echo "Movie already exists in database.";
}else{
     $insertData = "INSERT INTO film(Title,Released,Poster,Rating,Genre,Plot,Runtime) 
     VALUES('$title','$released','$poster',$rating,'$genre','$plot','$runtime')";
 
  if(mysqli_query($conn,$insertData)){
    echo "Data inserted sucessfully.";
  }else{
     echo "Failed to insert data.".mysqli_error($conn);
 }

}

$selectAllData = "SELECT * FROM film";
        $results = mysqli_query($conn,$selectAllData);
        if(mysqli_num_rows($results)>0){
            while($row = mysqli_fetch_assoc($results)){
                $rows[] = $row; 
            }
           $json_data = json_encode($rows);
            echo $json_data;
        }





?>