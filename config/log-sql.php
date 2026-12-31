<?php
class LogResgistrosMysql{
	private $texto = "";
	public function guardarLog($error){
		$this->texto .= "Error MySQL, date:".date('Y-m-d H:i:s')."\n\t";
		$this->texto .= $error[0]."\n\t";
		$this->texto .= "SQL: ".$error[1]."\n\t";
		$this->texto .= "Params: ".$error[2]."\n\t";
		$this->texto .= "\n";

		$rutaArchivo = dirname(__DIR__)."\\public\\logs\\registros-log-sql.txt";
		$archivo = fopen($rutaArchivo, "a") or die("Unable to open file!");
		fwrite($archivo, $this->texto);
		fclose($archivo);
	}
}
?>
