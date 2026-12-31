<?php

//revisar si existe session:
if (session_status() === PHP_SESSION_NONE){
  session_start();
}

$http_origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : 'http://'.$_SERVER['HTTP_HOST'];
$http_permitidos = array(
  "http://localhost:5173",
  "http://10.160.36.204",
  "http://10.160.36.100"
);

//validar si tiene acceso la péticion desde:
if (in_array($http_origin,$http_permitidos)){
  header("Access-Control-Allow-Origin: $http_origin");
  header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
  header('Access-Control-Allow-Credentials: true');
  header('Access-Control-Allow-Headers: X-Requested-With, Origin, Content-Type, X-CSRF-Token, Accept');
  header('Access-Control-Max-Age: 86400');
} else {
  echo json_encode(array(
    'status' => 300,
    'mensaje' => 'Error sin acceso al servicio',
    'data'=>array()
  ));
  exit();
}
