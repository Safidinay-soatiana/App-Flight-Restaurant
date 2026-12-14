<?php

declare(strict_types=1);

class CustomerController
{
    private const PER_PAGE = 5;

    public function __construct(private CustomerModel $model) {}

    public function index(): void
    {
        $page = max(1, (int) (Flight::request()->query['page'] ?? 1));
        $total = $this->model->countActive();
        $totalPages = max(1, (int) ceil($total / self::PER_PAGE));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * self::PER_PAGE;

        $customers = $this->model->paginateActive(self::PER_PAGE, $offset);
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->render('Views/customers/index', [
            'customers'  => $customers,
            'page'       => $page,
            'totalPages' => $totalPages,
            'total'      => $total,
            'flash'      => $flash,
        ]);
    }

    public function show(string $id): void
    {
        $customerId = $this->parsePositiveInt($id);
        if ($customerId === null) {
            $this->notFound('Client introuvable.');
            return;
        }

        $customer = $this->model->findActiveById($customerId);
        if ($customer === null) {
            $this->notFound('Aucun client actif ne correspond à cet identifiant.');
            return;
        }

        $this->render('Views/customers/show', ['customer' => $customer]);
    }

    public function createForm(): void
    {
        $this->render('Views/customers/form', [
            'mode'     => 'create',
            'customer' => ['id' => null, 'name' => '', 'phone' => '', 'email' => ''],
            'errors'   => [],
        ]);
    }

    public function createStore(): void
    {
        $input = $this->sanitizeInput(Flight::request()->data->getData());
        $errors = $this->validate($input);

        if (!empty($errors)) {
            Flight::response()->status(422);
            $this->render('Views/customers/form', [
                'mode'     => 'create',
                'customer' => array_merge(['id' => null], $input),
                'errors'   => $errors,
            ]);
            return;
        }

        try {
            $this->model->create($input);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Client ajouté avec succès.'];
            Flight::redirect('/customers');
        } catch (PDOException $e) {
            error_log('[La Cuillère][Customer create] ' . $e->getMessage());
            $errors['general'] = 'Impossible d\'enregistrer ce client (vérifiez qu\'il n\'existe pas déjà).';
            Flight::response()->status(400);
            $this->render('Views/customers/form', [
                'mode'     => 'create',
                'customer' => array_merge(['id' => null], $input),
                'errors'   => $errors,
            ]);
        }
    }

    public function editForm(string $id): void
    {
        $customerId = $this->parsePositiveInt($id);
        if ($customerId === null) {
            $this->notFound('Client introuvable.');
            return;
        }

        $customer = $this->model->findActiveById($customerId);
        if ($customer === null) {
            $this->notFound('Client introuvable.');
            return;
        }

        $this->render('Views/customers/form', [
            'mode'     => 'edit',
            'customer' => $customer,
            'errors'   => [],
        ]);
    }

    public function updateStore(string $id): void
    {
        $customerId = $this->parsePositiveInt($id);
        if ($customerId === null || $this->model->findActiveById($customerId) === null) {
            $this->notFound('Client introuvable.');
            return;
        }

        $input = $this->sanitizeInput(Flight::request()->data->getData());
        $errors = $this->validate($input);

        if (!empty($errors)) {
            Flight::response()->status(422);
            $this->render('Views/customers/form', [
                'mode'     => 'edit',
                'customer' => array_merge(['id' => $customerId], $input),
                'errors'   => $errors,
            ]);
            return;
        }

        try {
            $this->model->update($customerId, $input);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Informations du client mises à jour.'];
            Flight::redirect('/customers/' . $customerId);
        } catch (PDOException $e) {
            error_log('[La Cuillère][Customer update] ' . $e->getMessage());
            $errors['general'] = 'La mise à jour a échoué. Veuillez réessayer.';
            Flight::response()->status(400);
            $this->render('Views/customers/form', [
                'mode'     => 'edit',
                'customer' => array_merge(['id' => $customerId], $input),
                'errors'   => $errors,
            ]);
        }
    }

    public function delete(string $id): void
    {
        $customerId = $this->parsePositiveInt($id);
        if ($customerId === null || $this->model->findActiveById($customerId) === null) {
            $this->notFound('Client introuvable.');
            return;
        }

        try {
            $this->model->softDelete($customerId);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Client retiré de la liste active.'];
        } catch (PDOException $e) {
            error_log('[La Cuillère][Customer delete] ' . $e->getMessage());
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Impossible de supprimer ce client pour le moment.'];
        }

        Flight::redirect('/customers');
    }

    private function sanitizeInput(array $raw): array
    {
        return [
            'name'  => trim((string) ($raw['name'] ?? '')),
            'phone' => trim((string) ($raw['phone'] ?? '')),
            'email' => trim((string) ($raw['email'] ?? '')),
        ];
    }

    private function validate(array $input): array
    {
        $errors = [];

        if ($input['name'] === '') {
            $errors['name'] = 'Le nom du client est obligatoire.';
        } elseif (mb_strlen($input['name']) < 2 || mb_strlen($input['name']) > 120) {
            $errors['name'] = 'Le nom doit contenir entre 2 et 120 caractères.';
        }

        if ($input['email'] !== '' && !filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'L\'adresse e-mail n\'est pas valide.';
        }

        if ($input['phone'] !== '' && !preg_match('/^[0-9+\s().-]{6,25}$/', $input['phone'])) {
            $errors['phone'] = 'Le numéro de téléphone contient des caractères invalides.';
        }

        return $errors;
    }

    private function parsePositiveInt(string $value): ?int
    {
        if (!ctype_digit($value)) {
            return null;
        }
        $num = (int) $value;
        return $num > 0 ? $num : null;
    }

    private function notFound(string $message): void
    {
        Flight::response()->status(404);
        $this->render('Views/customers/404', ['message' => $message]);
    }

    private function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $file = __DIR__ . '/../' . $view . '.php';
        if (!is_file($file)) {
            throw new RuntimeException('Vue introuvable.');
        }
        require $file;
    }
}