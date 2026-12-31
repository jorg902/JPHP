<?php 

// activate reporting :
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

class ConexionMySQL{
	private $servername = SERVIDOR_100;
	private $username = USER_100;
	private $password = PASS_100;
	private $dbname = TABLA_100;
	private $pdo;

	public function __construct(){
		$this->conectar();
	}

	public function conectar(){
		try {
		    $this->pdo = new PDO("mysql:host=$this->servername;dbname=$this->dbname", $this->username, $this->password);
		    // Establece el modo de error de PDO a excepción
		    return $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		} catch(PDOException $e) {
		  die($e->getMessage());
		}
	}

	public function consultarDatos($sql="",$props=array()){
		try {	    
	    $stmt = $this->pdo->prepare($sql);// Prepara una declaración INSERT	    	
	    $stmt->execute($props); // ejecutar la consulta: 	        
	    $res = $stmt->fetchAll(PDO::FETCH_CLASS);// obtener los datos:	    
	    $this->pdo=null; // Cerrar la conexion:	    
	    return $res; //retornar el resultado:
		} catch(PDOException $e) {		  
			$log = new LogResgistrosMysql();//guardar en
			$log->guardarLog(array($e->getMessage(),$sql,json_encode($props)));
			return array();
		}
	}

	public function actualizarDatos($sql="",$props=array()){ //
		try {	    
	    $stmt = $this->pdo->prepare($sql);// Prepara una declaración INSERT	    	
	    $stmt->execute($props); // ejecutar la consulta: 	        
	    $res = $stmt->rowCount();// obtener si se realizo la consulta:	    
	    $this->pdo=null; // Cerrar la conexion:	    
	    return $res; //retornar el resultado:
		} catch(PDOException $e) {		  
			$log = new LogResgistrosMysql();//guardar en
			$log->guardarLog(array($e->getMessage(),$sql,json_encode($props)));
			return 0;
		}
	}
}


