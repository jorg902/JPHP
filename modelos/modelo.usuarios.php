<?php
/*
 * modelo.usuarios.php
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

class UsuariosModelo{
	private $con;
	public function __construct(){
		$this->con = new ConexionMySQL(); /* instancia de la clase para la conexion de base de datos:*/
	}
	public function login($e){
		try	{
			$sql="SELECT * FROM ccs.usuarios where usuario=:usuario and password=password(:password);";/*consulta*/
			$array = array("usuario"=>$e->usuario,"password"=>$e->password );
			$res = $this->con->consultarDatos($sql,$array); /*ejecucion*/
			return $res; /*devolucion de datos*/
		}	catch (Exception $excep)	{
			//echo 'Excepción capturada: ',  $excep->getMessage(), "\n";
			return array();
		}
	}
}

?>
