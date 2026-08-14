<?php

header("Content-Type: application/json");

require_once "modelo/persona.php";

$resp = [];

$p= new Persona();
$p-> Id = 1; 
$p-> Nombre = "Juan"; 
$p-> Apellido = "Perez"; 
$p-> Edad = 25; 


$p2= new Persona();
$p2-> Id = 2; 
$p2-> Nombre = "Ana"; 
$p2-> Apellido = "Gomez"; 
$p2-> Edad = 31; 

$p3= new Persona();
$p3-> Id = 3; 
$p3-> Nombre = "Pedro"; 
$p3-> Apellido = "Lopez"; 
$p3-> Edad =191; 

$resp[] = $p;
$resp[] = $p2;
$resp[] = $p3;

echo json_encode($resp);