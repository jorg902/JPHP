<?php
/*
 * clase.usuario.php
 *
 * Copyright 2024 jorge.alfredo.pech.uicab <jorgepech@PCSIS-JORGE>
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

class Usuario {
	public $per_id;
	public $usuario;
	public $password;
	public $status;
	public $fecha;
	public $privilegio;
	public $cambiaPass;
	public $rat;
	public $email;
	public $campania;
	public $permisos;

  	public function __construct(){
		$this->per_id = 0;
		$this->usuario = "";
		$this->password = "";
		$this->status = "";
		$this->fecha = "";
		$this->privilegio = "";
		$this->cambiaPass = "";
		$this->rat = "";
		$this->email = "";
		$this->campania = "";
		$this->permisos = "";
	}
}

?>
