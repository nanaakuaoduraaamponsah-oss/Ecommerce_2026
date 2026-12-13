<?php
declare(strict_types=1);

class AuthController
{
    private const MAX_ATTEMPTS = 5;
    private const LOCKOUT_SECONDS = 900; // 15 minutes

    public function showRegister(): void
    {
        if (current_user()) {
            redirect('/');
        }
        view('register', ['title' => 'Create account', 'error' => null, 'form' => []]);
    }

    public function register(): void
    {
        csrf_verify();

        $name     = trim($_POST['name'] ?? '');
        $email    = strtolower(trim($_POST['email'] ?? ''));
        $phone    = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';
        $form     = ['name' => $name, 'email' => $email, 'phone' => $phone];

        $error = $this->validateRegistration($name, $email, $phone, $password, $confirm);

        if ($error === null && User::findByEmail($email)) {
            $error = 'An account with this email already exists.';
        }

        if ($error !== null) {
            http_response_code(400);
            view('register', ['title' => 'Create account', 'error' => $error, 'form' => $form]);
            return;
        }

        User::create($name, $email, $phone, $password);
        // Don't log them in automatically - send them to the login page.
        // (return_to is left in the session, so after logging in they still land where they were.)
        flash('success', 'Account created! Please log in to continue, ' . explode(' ', $name)[0] . '.');
        redirect('/login');
    }

    public function showLogin(): void
    {
        if (current_user()) {
            redirect('/');
        }
        view('login', ['title' => 'Log in', 'error' => null, 'form' => []]);
    }

    public function login(): void
    {
        csrf_verify();

        // Simple brute-force protection
        $lockedUntil = $_SESSION['locked_until'] ?? 0;
        if ($lockedUntil > time()) {
            http_response_code(429);
            view('login', [
                'title' => 'Log in',
                'error' => 'Too many failed attempts. Please try again in a few minutes.',
                'form'  => [],
            ]);
            return;
        }

        $email    = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $user     = User::verifyLogin($email, $password);

        if (!$user) {
            $_SESSION['attempts'] = ($_SESSION['attempts'] ?? 0) + 1;
            if ($_SESSION['attempts'] >= self::MAX_ATTEMPTS) {
                $_SESSION['locked_until'] = time() + self::LOCKOUT_SECONDS;
                $_SESSION['attempts'] = 0;
            }
            http_response_code(401);
            // Same message whether the email or the password is wrong
            view('login', [
                'title' => 'Log in',
                'error' => 'Invalid email or password.',
                'form'  => ['email' => $email],
            ]);
            return;
        }

        unset($_SESSION['attempts'], $_SESSION['locked_until']);
        $this->startSession([
            'id' => (int) $user['id'], 'name' => $user['name'],
            'email' => $user['email'], 'role' => $user['role'],
        ]);
        redirect(pull_return());
    }

    public function logout(): void
    {
        csrf_verify();
        $_SESSION = [];
        session_destroy();
        redirect('/');
    }

    private function startSession(array $user): void
    {
        session_regenerate_id(true); // prevents session fixation
        $_SESSION['user'] = $user;
    }

    private function validateRegistration(
        string $name, string $email, string $phone, string $password, string $confirm
    ): ?string {
        if ($name === '' || $email === '' || $password === '') {
            return 'Please fill in all required fields.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Please enter a valid email address.';
        }
        if ($phone !== '' && !preg_match('/^[0-9+\s-]{9,15}$/', $phone)) {
            return 'Please enter a valid phone number.';
        }
        if (strlen($password) < 8) {
            return 'Password must be at least 8 characters.';
        }
        if (strlen($password) > 72) {
            return 'Password must be 72 characters or fewer.';
        }
        if (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
            return 'Password must contain at least one letter and one number.';
        }
        if ($password !== $confirm) {
            return 'Passwords do not match.';
        }
        return null;
    }
}
