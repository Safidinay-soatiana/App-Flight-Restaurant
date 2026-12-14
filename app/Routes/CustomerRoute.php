<!-- session_start();

$customerModel = new CustomerModel(Flight::db());
$customerController = new CustomerController($customerModel);

Flight::route('GET /customers', [$customerController, 'index']);
Flight::route('GET /customers/create', [$customerController, 'createForm']);
Flight::route('POST /customers', [$customerController, 'createStore']);
Flight::route('GET /customers/@id', [$customerController, 'show']);
Flight::route('GET /customers/@id/edit', [$customerController, 'editForm']);
Flight::route('POST /customers/@id/edit', [$customerController, 'updateStore']);
Flight::route('POST /customers/@id/delete', [$customerController, 'delete']); -->