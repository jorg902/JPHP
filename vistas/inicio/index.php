<?php
/*
 * index.php
 *
 * Copyright 2023 jorge.alfredo.pech.uicab <jorgepech@PCSIS-JORGE>
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program; if not, write to the Free Software
 * Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston,
 * MA 02110-1301, USA.
 *
 *
 */

//validar si existe sessiones
if (session_status() === PHP_SESSION_NONE) {
  session_start();//iniciamos session y revisamos si hay datos:
}

if(!isset($_SESSION['sesion_nameService'])){
	header('Location: ../index.php');
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
	"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">

<head>
	<title>Inicio</title>
	<meta http-equiv="content-type" content="text/html;charset=utf-8" />
	<meta name="generator" content="Geany 1.38" />
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css" >
	<meta name="color-scheme" content="light dark">
	<style>
		.folder{
			color: #fde088;
		}
	</style>
</head>

<body>

	<main class='container' style='margin: 0 auto;'>
		<nav>
			<ul>
				<li><a href='index.php'>Inicio</a></li>
				<li><a href='#!'>Categorias</a></li>
				<li><a href='#!'>Usuarios</a></li>
				<li>
					<a style='color:red;' href="../../controladores/controlador.usuarios.php?accion=cerrarSession">Salir</a>
				</li>
			</ul>
		</nav>

		<h1><strong>JPHP</strong></h1>

		<p>Organizacion de archivos para desarrollar un servicio web, usando tecnologias como:
			<ul>				
				<li>FrontEnd  <strong>Javascript</strong> nativo, usando archivos .php en las vistas.</li>
				<li>BackEnd <strong>PHP 7</strong>.xx o superior, usando el <strong>Patron de desarrollo MVC.</strong></li>
				<li>Base de datos <strong>MySQL</strong> 5.xx o superior, las conexiones son con PDO, para evitar inyecciones SQL.</li>
				<li>Peticiones mediante <strong>Fetch</strong>, usando async y await como recursos obligatorios para consultas a bases de datos.</li>
				<li>Mini Frame CSS <strong>PICO</strong>.</li>
			</ul>
		</p>

		<p>
			<strong>Requisitos:</strong><br>
			<smal>Conocimientos en Programacion Orientada a Objetos</smal>
		</p>

		<ul>
		  <li><strong class='folder' >JPHP/</strong><br>
		  		<ul>		  			
		  		  <li>
		  		  	<strong class='folder'>clases/</strong><br>
		  		  	<small>Estructura de las tablas MySQL.</small>
		  		 	</li>		  		 	
		  		  <li>
		  		  	<strong class='folder' >conexiones/</strong><br>
		  		  	<small>Conexion a la base de datos MySQL.</small>
		  		 	</li>
		  		  <li>
		  		   	<strong class='folder' >config/</strong><br>
		  		  	<small>Archivos con credenciales, permisos y constantes.</small>
		  		  </li>
		  		  <li>
		  		  	<strong class='folder' >controladores/</strong><br>
		  		  	<small>Servidor para peticiones mediante POST,GET, etc...</small>
		  		  </li>
		  		  <li>
		  		  	<strong class='folder' >modelos/</strong><br>
		  		  	<small>Archivos para realizar sentencias MySQL.</small>
		  		  </li>
		  		  <li>
		  		  	<strong class='folder' >public/</strong><br>
		  		  	<small>Carpetas publicas para las imagenes, hojas de estilo, etc..</small>		  		  	
		  		  	<ul>
	  		  	    <li><strong class='folder' >css/</strong></li>
	  		  	    <li><strong class='folder'>img/</strong></li>
	  		  	    <li><strong class='folder' >logs/</strong>
	  		  	    	<ul>
	  		  	    	  <li style='list-style: none;'>	  		  	    	  	
	  		  	    	  	<strong style='color:azure;' >registros-log-sql.txt</strong><br>
	  		  	    	  	<small style='color:lime;'>Contiene los errores de MySQL, de las sentencias realizadas.</small>
	  		  	    	  </li>
	  		  	    	</ul>
	  		  	    </li>
		  		  	</ul>
		  		  </li>
		  		  <li>
		  		  	<strong class='folder' >vistas/</strong><br>
		  		  	<small>Por cada opcion del menu debe existir una carpeta.</small>
		  		  	<ul>
		  		  	  <li>
		  		  	  	<strong class='folder' >inicio/</strong><br>		  		  	  	
		  		  	  	<ul>
	  		  	  	    <li style='list-style: none;' ><strong style='color:azure;'>index.php</strong></li>
	  		  	  	    <li style='list-style: none;' ><strong style='color:azure;' >...</strong></li>
		  		  	  	</ul>
		  		  	  	<small style='color:lime;'>Archivos con extension PHP</small>
		  		  	  </li>
		  		  	  <li style='list-style: none;'>
		  		  	  	<strong style='color:azure;'>index.php</strong><br>
		  		  	  	<small style='color:lime;' >Archivo para validar sesion y redireccionar a la página correspondiente.</small>
		  		  	  </li>
		  		  	</ul>		  		  	
		  		  </li>
		  		</ul>
		  </li>
		</ul>

	</main>
</body>

</html>
