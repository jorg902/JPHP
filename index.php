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
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
	"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">

<head>
	<title>Login</title>
	<meta http-equiv="content-type" content="text/html;charset=utf-8" />
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css" >
	<meta name="color-scheme" content="light dark">
</head>

<body>
	<main class="container">
		<header></header>
		<nav></nav>
		<aside class='grid'>
			<div id='texto' ></div>
			<div>
				<div style='text-align:center;'>
					<h3><strong>LOGIN</strong></h3>
					<p>ACCESO AL SERVICIO ...</p>
					<div style='text-align:left;' >
						<p><strong>Usuario</strong></p>
						<input type="text" value="" name="usuario" placeholder="EXT..." id="usuario" >
					</div>
					<div style='text-align:left;' >
						<p><strong>Contrase&ntilde;a</strong></p>
						<input type="password" name="pass" value=""  id="pass" placeholder="********">
					</div>
					<div>
						<button id="entrar" style='width:100%;'><strong>Entrar</strong></button>
					</div>
				</div>
			</div>
			<div></div>
		</aside>
	</main>
	<script>
		class Acceso{
			async login(user,pass){
				return await fetch("./controladores/controlador.usuarios.php",{
					headers : {"Content-Type":"Application/json"},
					method : "post",
					body : JSON.stringify({
						"accion" : "login",
						"user" : user,
						"pass":pass
					})
				}).then( respuesta => {
					return respuesta.json();
				}).then( res => {
					return res;
				});
			}
		}
		const claseAcceso = new Acceso();


		let entrar = document.querySelector("#entrar");
		entrar.addEventListener("click", async e=>{
			e.preventDefault();
			var user = document.querySelector("#usuario").value;
			var pass = document.querySelector("#pass").value;
			if(user.length === 0 || pass.length === 0){
				return alert("llene los campos marcados * ");
			}
			var response = await claseAcceso.login(user,pass);
			if(response.status === 200 ){
				window.location.href = response.data.url;
			} else {
				return alert(data.mensaje);
			}
		})

	</script>
</body>
</html>
