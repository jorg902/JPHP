<?php
/* Incluir los permisos de acceso, cors allow origin: */
include dirname(__DIR__).'/config/cors-allow-origin.php';

/* Constantes*/
require_once dirname(__DIR__)."/config/config.php";

/* Logs, errores de MySQL: */
require_once dirname(__DIR__)."/config/log-sql.php";

/* Conexion a base de datos: */
require_once dirname(__DIR__)."/conexiones/conexion.pdo.100.php";

/* Clase usuario, SCHEMA FROM TABLE: */
require_once dirname(__DIR__)."/clases/clase.usuario.php";

/* Modelo para las sentencias MySQL: */
require_once dirname(__DIR__)."/modelos/modelo.usuarios.php";



/* se crea la clase del controlador usuarios */
class UsuariosControlador {
	private $accion;
	private $post;

	public function __construct(){
		/* convierte las peticiones con headers application/json*/
		$json = file_get_contents('php://input');
		$this->post = json_decode($json);

		//determina el tipo de peticion GET, POST
		if(isset($_GET["accion"])){
			$this->accion = $_GET["accion"];
		} else {
			$this->accion = isset($this->post->accion) ? $this->post->accion : "0";
		}

		//ejecuta la accion:
		$this->funcionDeClase($this->post);
	}

	public function funcionDeClase(){
		switch ($this->accion){
			case "login": $this->login($this->post);
				break;
			case "cerrarSession": $this->cerrarSession();
				break;
			default:
				echo json_encode(array(
					'status' => 300,
					'mensaje' => 'Sin accion alguna!',
					'data'=>array()
				));
				break;
		}
	}	

	public function login($e){

		/* se anexa la clase para asignar valores: */
		$usuario = new Usuario();
		$usuario->usuario = $e->user;
		$usuario->password = $e->pass;

		/* se instacia la clase del modelo para su uso de funciones */
		$modeloUsuarios = new UsuariosModelo();
		$respuesta = $modeloUsuarios->login($usuario);

		/*respuesta a devolver:*/
		$res = array( 'status' => 0, 'mensaje' => '', 'data'=>array() );
		/*validacion si existe o no el usuario o si fue correcto la contrasenia:*/
		if(sizeof($respuesta) === 0){
			$res["status"] = 300;
			$res["mensaje"] = "Error de usuario/contrasenia";
			/* devuelve el resultado:*/
			echo json_encode($res);
			return;
		}
		/* creacion de sessiones: */
		$_SESSION['id_nameService'] = $respuesta[0]->per_id;
		$_SESSION['user_nameService'] = $respuesta[0]->usuario;
		$_SESSION["sesion_nameService"] = true;
		/* devuelve el resultado:*/
		$res['status'] = 200;
		$res["mensaje"] = "Usuario registrado!";
		$res["data"] = array(
			'url' => RUTA.'vistas/index.php',
			'respuesta' => $respuesta
 		);
		echo json_encode($res);
		return;
	}
	
	public function cerrarSession(){
		unset($_SESSION['id_nameService']);
		unset($_SESSION['user_nameService']);
		unset($_SESSION['sesion_nameService']);
		if(sizeof($_SESSION) === 0){
			session_destroy();
		}
		header('Location: ../index.php');
		return;
	}
}
/* instancia de la clase para usar las funciones */
new UsuariosControlador();
