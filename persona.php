<?php

header("Content-Type: application/json");

require_once "modelo/persona.php";

$p= new Persona();
$p-> Id = $_GET["Id"]; 
$p-> Nombre = "Ana"; 
$p-> Apellido = "Gomez"; 
$p-> Edad = 31; 

echo json_encode($p);