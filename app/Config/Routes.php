        <?php

        use CodeIgniter\Router\RouteCollection;

        /**
         
        *@var RouteCollection $routes */

        $routes->get('/', 'Home::index');
        $routes->group('api', function ($routes): void {
            $routes->get('buku', 'Api::index');
            $routes->get('buku/(:num)', 'Api::show/$1');
            $routes->post('buku', 'Api::create');
            $routes->put('buku/(:num)', 'Api::update/$1');
            $routes->delete('buku/(:num)', 'Api::delete/$1');


            // Tambahkan options method untuk cors preflight request
            $routes->options('buku', function () {
                $response = service('response');
                return $response
                    ->setHeader('Access-Control-Allow-Origin', '*')
                    ->setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS, PUT, DELETE')
                    ->setHeader('Access-Control-Allow-Headers', 'Content-Type, Accept, X-Requested-With, Authorization')
                    ->setStatusCode(200);
            });

            //tambahkan id delete
            $routes->options('buku/(:any)', function () {
                $response = service('response');
                return $response
                    ->setHeader('Access-Control-Allow-Origin', '*')
                    ->setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS, PUT, DELETE')
                    ->setHeader('Access-Control-Allow-Headers', 'Content-Type, Accept, X-Requested-With, Authorization')
                    ->setStatusCode(200);
            });

            $routes->options('user', function () {
                $response = service('response'); 
                return $response
                    ->setHeader('Access-Control-Allow-Origin', '*')
                    ->setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS, PUT, DELETE')
                    ->setHeader('Access-Control-Allow-Headers', 'Content-Type, Accept, X-Requested-With, Authorization')
                    ->setStatusCode(200);
            });

            // Auth routes
            $routes->post('user', 'ApiLogin::create'); // Login (cek username & password)
            
            // User routes (read only)
            $routes->get('user', 'ApiLogin::index');
            $routes->get('user/(:num)', 'ApiLogin::show/$1');

            // Peminjaman routes (Create & Read only)
            $routes->get('peminjaman', 'ApiPeminjaman::index');
            $routes->get('peminjaman/(:num)', 'ApiPeminjaman::show/$1');
            $routes->post('peminjaman', 'ApiPeminjaman::create');

            // CORS for peminjaman
            $routes->options('peminjaman', function () {
                $response = service('response');
                return $response
                    ->setHeader('Access-Control-Allow-Origin', '*')
                    ->setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS')
                    ->setHeader('Access-Control-Allow-Headers', 'Content-Type, Accept, X-Requested-With, Authorization')
                    ->setStatusCode(200);
            });

            $routes->options('peminjaman/(:any)', function () {
                $response = service('response');
                return $response
                    ->setHeader('Access-Control-Allow-Origin', '*')
                    ->setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS')
                    ->setHeader('Access-Control-Allow-Headers', 'Content-Type, Accept, X-Requested-With, Authorization')
                    ->setStatusCode(200);
            });

        
        });