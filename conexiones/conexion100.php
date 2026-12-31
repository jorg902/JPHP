<?php
/* activate reporting */
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

class Conexion100{
	private $servidor_db;
	private $user_db;
	private $pass_db;
	private $base;
	private $puerto;
	private $conexion;

	public function __construct(){
		$this->servidor_db = SERVIDOR_100;
		$this->user_db = USER_100;
		$this->pass_db = PASS_100;
		$this->base = TABLA_100;
		$this->puerto = PUERTO_100;
		$this->conexion = new mysqli($this->servidor_db,$this->user_db,$this->pass_db,$this->base,$this->puerto);
		$this->conexion->set_charset("utf8");
	}

	//read
	public function consultarDatos($sql,$tipo,$datos){
		try{
			$filas = [];
			$sentencia = $this->conexion->prepare($sql);
			if($tipo <> "" && sizeof($datos) > 0 ){
				$sentencia->bind_param($tipo, ...$datos);
			}
			if($sentencia->execute()){
				$result = $sentencia->get_result();
				$filas = $result->fetch_all();
			}
			$sentencia->close();
			return $filas;
		}catch(mysqli_sql_exception $e){
			//guardar en
			$log = new LogResgistrosMysql();
			$log->guardarLog($e->getMessage());
			return array();
		}
	}

	//update,create,delete
	public function actualizarDatos($sql,$tipo,$datos){
		try{
			$res = 0;
			$sentencia = $this->conexion->prepare($sql);
			$sentencia->bind_param($tipo , ...$datos );
			if ($sentencia->execute() ){
				$res = $sentencia->affected_rows;
			}
			$sentencia->close();
			return $res;
		}catch(mysqli_sql_exception $e){
			//guardar en
			$log = new LogResgistrosMysql();
			$log->guardarLog($e->getMessage());
			return 0;
		}
	}

	//obtener un el ultimo id insertado
	public function getLastId(){
		return mysqli_insert_id($this->conexion);
	}

	//obtiene los errroes de las consultas!
	public function existeErrorDB(){
		return mysqli_error($this->conexion);
	}

	//cerrar conexion
	public function cerrarConexion(){
		$this->conexion->close();
	}
}

?>
