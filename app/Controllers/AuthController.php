<?php

declare(strict_types=1);

class AuthController
{
    public function __construct(private UserModel $users) {}

    public function registerForm(): void
    {
        if ($this->isAuthenticated()) {
            Flight::redirect('/customers');
            return;
        }

        $this->renderForm('auth/register', ['user' => ['name' => '', 'email' => '']]);
    }

    public function register(): void
    {
        if (!$this->hasValidCsrfToken()) {
            $this->forbidRequest();
            return;
        }

        $data = Flight::request()->data->getData();
        $name = trim($this->stringValue($data['name'] ?? null));
        $email = strtolower(trim($this->stringValue($data['email'] ?? null)));
        $password = $this->stringValue($data['password'] ?? null);
        $passwordConfirmation = $this->stringValue($data['password_confirmation'] ?? null);
        $errors = [];

        if (mb_strlen($name) < 2 || mb_strlen($name) > 120) {
            $errors['name'] = 'Le nom doit contenir entre 2 et 120 caractères.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
            $errors['email'] = 'Saisissez une adresse e-mail valide.';
        }
        if (mb_strlen($password) < 8) {
            $errors['password'] = 'Le mot de passe doit contenir au moins 8 caractères.';
        } elseif (strlen($password) > 72) {
            $errors['password'] = 'Le mot de passe ne peut pas dépasser 72 octets.';
        }
        if ($password !== $passwordConfirmation) {
            $errors['password_confirmation'] = 'Les mots de passe ne correspondent pas.';
        }

        if ($errors !== []) {
            Flight::response()->status(422);
            $this->renderForm('auth/register', [
                'user' => ['name' => $name, 'email' => $email],
                'errors' => $errors,
            ]);
            return;
        }

        try {
            $userId = $this->users->create($name, $email, $password);
        } catch (PDOException $e) {
            error_log('[La Cuillère][Register] ' . $e->getMessage());
            Flight::response()->status(409);
            $this->renderForm('auth/register', [
                'user' => ['name' => $name, 'email' => $email],
                'errors' => ['general' => 'Impossible de créer le compte. Cette adresse e-mail est peut-être déjà utilisée.'],
            ]);
            return;
        }

        $this->startSession([
            'id' => $userId,
            'name' => $name,
            'email' => $email,
            'role' => 'utilisateur',
        ]);
    }

    public function loginForm(): void
    {
        if ($this->isAuthenticated()) {
            Flight::redirect('/customers');
            return;
        }

        $this->renderForm('auth/login', ['email' => '']);
    }

    public function login(): void
    {
        if (!$this->hasValidCsrfToken()) {
            $this->forbidRequest();
            return;
        }

        $data = Flight::request()->data->getData();
        $email = strtolower(trim($this->stringValue($data['email'] ?? null)));
        $password = $this->stringValue($data['password'] ?? null);
        $user = filter_var($email, FILTER_VALIDATE_EMAIL)
            ? $this->users->findActiveByEmail($email)
            : null;

        if ($user === null || !password_verify($password, $user['password_hash'])) {
            Flight::response()->status(422);
            $this->renderForm('auth/login', [
                'email' => $email,
                'errors' => ['general' => 'Adresse e-mail ou mot de passe incorrect.'],
            ]);
            return;
        }

        $this->startSession($user);
    }

    private function startSession(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
        unset($_SESSION['csrf_token']);
        Flight::redirect('/customers');
    }

    public function logout(): void
    {
        if (!$this->hasValidCsrfToken()) {
            $this->forbidRequest();
            return;
        }

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $cookie = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $cookie['path'],
                'domain' => $cookie['domain'],
                'secure' => $cookie['secure'],
                'httponly' => $cookie['httponly'],
                'samesite' => $cookie['samesite'] ?? 'Lax',
            ]);
        }
        session_destroy();
        Flight::redirect('/login');
    }

    public function csrfToken(): string
    {
        if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    private function hasValidCsrfToken(): bool
    {
        $data = Flight::request()->data->getData();
        $token = $data['csrf_token'] ?? null;

        return is_string($token)
            && isset($_SESSION['csrf_token'])
            && is_string($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }

    private function isAuthenticated(): bool
    {
        return isset($_SESSION['user']['id']) && is_int($_SESSION['user']['id']);
    }

    private function stringValue(mixed $value): string
    {
        return is_string($value) ? $value : '';
    }

    private function forbidRequest(): void
    {
        Flight::response()
            ->status(403)
            ->write('Requête expirée ou invalide. Rechargez la page puis réessayez.');
    }

    private function renderForm(string $view, array $data = []): void
    {
        $file = __DIR__ . '/../Views/' . $view . '.php';
        if (!is_file($file)) {
            throw new RuntimeException('Vue introuvable.');
        }
        $data['csrfToken'] = $this->csrfToken();
        $data['errors'] = $data['errors'] ?? [];
        extract($data, EXTR_SKIP);
        require $file;
    }
}
