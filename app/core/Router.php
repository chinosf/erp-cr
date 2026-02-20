<?php
	/**
		* Enrutador (Router) - ERP-CR
	*/

	class Router {
		private $routes = [];
		private $currentRoute;

		/**
			* Registrar ruta GET
		*/
		public function get($path, $handler) {
			$this->addRoute('GET', $path, $handler);
		}

		/**
			* Registrar ruta POST
		*/
		public function post($path, $handler) {
			$this->addRoute('POST', $path, $handler);
		}

		/**
			* Registrar ruta PUT
		*/
		public function put($path, $handler) {
			$this->addRoute('PUT', $path, $handler);
		}

		/**
			* Registrar ruta DELETE
		*/
		public function delete($path, $handler) {
			$this->addRoute('DELETE', $path, $handler);
		}

		/**
			* Agregar ruta
		*/
		private function addRoute($method, $path, $handler) {
			$this->routes[] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler
			];
		}

		/**
			* Despachar solicitud
		*/
		public function dispatch($method, $uri) {
			$method = strtoupper($method);

			// Limpiar URI
			$uri = parse_url($uri, PHP_URL_PATH);
			$uri = trim($uri, '/');

			foreach ($this->routes as $route) {
				if ($route['method'] !== $method) continue;

				$pattern = $this->convertPathToRegex($route['path']);

				if (preg_match($pattern, $uri, $matches)) {
					$this->currentRoute = $route;

					// Extraer parámetros
					$params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

					return $this->callHandler($route['handler'], $params);
				}
			}

			http_response_code(404);
			echo "Página no encontrada";
		}

		/**
			* Convertir path a regex
		*/
		private function convertPathToRegex($path) {
			$path = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^\/]+)', $path);
			return '#^' . $path . '$#';
		}

		/**
			* Llamar al handler
		*/
		private function callHandler($handler, $params) {
			if (is_callable($handler)) {
				return $handler($params);
			}

			if (is_string($handler)) {
				list($controller, $action) = explode('@', $handler);

				// Primero buscar en modulos (formato modulo_nombre)
				$controllerFile = APP_PATH . '/app/modulos/modulo_' . strtolower($controller) . '/class/' . $controller . '.php';

				// Si no existe, buscar en controllers
				if (!file_exists($controllerFile)) {
					$controllerFile = APP_PATH . '/app/controllers/' . $controller . '.php';
				}

				if (file_exists($controllerFile)) {
					require_once $controllerFile;

					$controllerInstance = new $controller();
					return call_user_func_array([$controllerInstance, $action], $params);
				}
			}

			echo "Handler no encontrado";
		}

		/**
			* Obtener ruta actual
		*/
		public function getCurrentRoute() {
			return $this->currentRoute;
		}

		/**
			* Generar URL
		*/
		public function url($path) {
			return APP_URL . '/' . ltrim($path, '/');
		}
	}