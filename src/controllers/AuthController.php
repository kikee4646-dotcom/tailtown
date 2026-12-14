<?php
class AuthController
{
    public function login(): void
    {
        if (is_logged_in()) {
            redirect(is_admin() ? 'admin' : 'home');
        }
        $email = '';
        $error = false;
        if (is_post()) {
            verify_csrf();
            $email = trim($_POST['email'] ?? '');
            $user = $email !== '' ? User::findByEmail($email) : null;
            if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
                $guestSession = session_id();
                session_regenerate_id(true);
                $_SESSION['user'] = ['user_id' => (int) $user['user_id'], 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role']];
                if ($user['role'] === 'admin') {
                    User::recordAdminLogin((int) $user['user_id']);
                    flash('success', 'Welcome back, ' . first_name());
                    redirect('admin');
                }
                $this->mergeCart($guestSession, (int) $user['user_id']);
                flash('success', 'Welcome back, ' . first_name());
                redirect('home');
            }
            $error = true;
        }
        render('auth/login', ['pageTitle' => 'Sign In', 'email' => $email, 'error' => $error]);
    }
    public function register(): void
    {
        if (is_logged_in()) {
            redirect('home');
        }
        $values = ['name' => '', 'email' => '', 'phone' => '', 'address' => ''];
        $errors = [];
        if (is_post()) {
            verify_csrf();
            foreach ($values as $key => $_) {
                $values[$key] = trim($_POST[$key] ?? '');
            }
            $password = $_POST['password'] ?? '';
            $confirm = $_POST['confirm'] ?? '';
            foreach ($values + ['password' => $password, 'confirm' => $confirm] as $key => $value) {
                if ($value === '') {
                    $errors[$key] = 'Required';
                }
            }
            if (!$errors) {
                if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
                    $errors['email'] = 'Enter a valid email address';
                } elseif (User::emailExists($values['email'])) {
                    $errors['email'] = 'This email is already registered';
                }
                if (strlen($password) < 8) {
                    $errors['password'] = 'Use at least 8 characters';
                } elseif ($password !== $confirm) {
                    $errors['confirm'] = 'Passwords do not match';
                }
            }
            if (!$errors) {
                $id = User::createCustomer($values + ['password' => $password]);
                $guestSession = session_id();
                session_regenerate_id(true);
                $_SESSION['user'] = ['user_id' => $id, 'name' => $values['name'], 'email' => $values['email'], 'role' => 'customer'];
                $this->mergeCart($guestSession, $id);
                flash('success', 'Account created');
                redirect('home');
            }
        }
        render('auth/register', ['pageTitle' => 'Create Account', 'values' => $values, 'errors' => $errors]);
    }
    public function logout(): void
    {
        if (is_post()) {
            verify_csrf();
            $_SESSION = [];
            session_regenerate_id(true);
            flash('success', 'You have logged out');
        }
        redirect('home');
    }
    private function mergeCart(?string $guestSession, int $customerId): void
    {
        $current = session_id();
        if ($guestSession && $guestSession !== $current) {
            db_run('UPDATE shopping_carts SET session_id = ? WHERE session_id = ? AND customer_id IS NULL', 'ss', [$current, $guestSession]);
        }
        Cart::mergeGuestCart($customerId);
    }
}
