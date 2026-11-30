<?php
	class TemplateController{

		
		/*=============================================
		= Traemos la vista principal de la plantilla   =
		=============================================*/
		
		public function index(){

			include "views/template.php";
		}

		/*=============================================
		= Título dinámico por ruta                    =
		=============================================*/

		public static function pageTitle(string $route = ''): string
		{
			$titles = [
				''         => 'Inicio | Academia Online',
				'home'     => 'Inicio | Academia Online',
				'courses'  => 'Cursos | Academia Online',
				'course'   => 'Detalle del Curso | Academia Online',
				'checkout' => 'Carrito de Compras | Academia Online',
				'login'    => 'Iniciar Sesión | Academia Online',
				'register' => 'Crear Cuenta | Academia Online',
				'about'    => 'Nosotros | Academia Online',
				'policy'   => 'Política de Privacidad | Academia Online',
				'terms'    => 'Términos y Condiciones | Academia Online',
			];

			$key = strtolower(trim($route));

			return $titles[$key] ?? 'Plataforma de Educación Online | Academia Online';
		}
		

	};
?>