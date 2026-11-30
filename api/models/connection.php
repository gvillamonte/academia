<?php

require_once "get.model.php";

class Connection{

	/*=============================================
	Información de la base de datos
	=============================================*/

	static public function infoDatabase(){

		$infoDB = array(
			"database" => "DBAcademiaCip",
			"user" => "root",
			"pass" => ""

		);

		return $infoDB;

	}

	/*=============================================
	APIKEY
	=============================================*/

	static public function apikey(){

		return "sfgfgdfhdfhdgfhrtwertwedsfasdfasde";

	}

	/*=============================================
	Acceso público
	=============================================*/
	
	static public function publicAccess(){

		$tables = [""];

		return $tables;

	}

	/*=============================================
	Conexión a la base de datos
	=============================================*/

	static public function connect(){

		static $resolvedPort = null;
		$info = Connection::infoDatabase();

		if ($resolvedPort === null) {
			$envPort = getenv("DB_PORT");
			if ($envPort) {
				$resolvedPort = (int) $envPort;
			} else {
				foreach ([3306, 3307] as $candidatePort) {
					$fp = @fsockopen("127.0.0.1", $candidatePort, $errno, $errstr, 0.05);
					if ($fp) {
						fclose($fp);
						$resolvedPort = $candidatePort;
						break;
					}
				}
				if ($resolvedPort === null) {
					$resolvedPort = 3306;
				}
			}
		}

		try{

			$link = new PDO(
				"mysql:host=127.0.0.1;port=".$resolvedPort.";dbname=".$info["database"],
				$info["user"], 
				$info["pass"]
			);

			$link->exec("set names utf8mb4");

			return $link;

		}catch(PDOException $e){

			die("Error: ".$e->getMessage());

		}

	}

	/*=============================================
	Validar existencia de una tabla en la bd
	=============================================*/

	static public function getColumnsData($table, $columns){

		/*=============================================
		Traer el nombre de la base de datos
		=============================================*/

		$database = Connection::infoDatabase()["database"];

		/*=============================================
		Traer todas las columnas de una tabla
		=============================================*/

		$validate = Connection::connect()
		->query("SELECT COLUMN_NAME AS item FROM information_schema.columns WHERE table_schema = '$database' AND table_name = '$table'")
		->fetchAll(PDO::FETCH_OBJ);

		/*=============================================
		Validamos existencia de la tabla
		=============================================*/

		if(empty($validate)){

			return null;

		}else{

			/*=============================================
			Ajuste de selección de columnas globales
			=============================================*/

			if($columns[0] == "*"){
				
				array_shift($columns);

			}

			/*=============================================
			Validamos existencia de columnas
			=============================================*/

			$sum = 0;
				
			foreach ($validate as $key => $value) {

				$sum += in_array($value->item, $columns);	
				
						
			}



			return $sum == count($columns) ? $validate : null;
			
			
			
		}

	}

	/*=============================================
	Generar Token de Autenticación
	=============================================*/

	static public function jwt($id, $email){

		$time = time();

		$token = array(

			"iat" =>  $time,//Tiempo en que inicia el token
			"exp" => $time + (60*60*24), // Tiempo en que expirará el token (1 día)
			"data" => [

				"id" => $id,
				"email" => $email
			]

		);

		return $token;
	}

	/*=============================================
	Validar el token de seguridad
	=============================================*/

	static public function tokenValidate($token,$table,$suffix){

		/*=============================================
		Traemos el usuario de acuerdo al token
		=============================================*/
		$user = GetModel::getDataFilter($table, "token_exp_".$suffix, "token_".$suffix, $token, null,null,null,null);
		
		if(!empty($user)){

			/*=============================================
			Validamos que el token no haya expirado
			=============================================*/	

			$time = time();

			if($time < $user[0]->{"token_exp_".$suffix}){

				return "ok";

			}else{

				return "expired";
			}

		}else{

			return "no-auth";

		}

	}

}