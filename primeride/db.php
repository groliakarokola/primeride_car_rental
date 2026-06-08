<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "primeride",3307
);

if(!$conn)
{
    die("Database Connection Failed: " . mysqli_connect_error());
}

?>