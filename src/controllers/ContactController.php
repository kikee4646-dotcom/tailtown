<?php
class ContactController
{
    public function index(): void
    {
        $user = current_user();
        $old = take_old();
        render('views/contact/index', [
            'pageTitle' => 'Contact Us',
            'activeNav' => 'contact',
            'values' => $old['values'] ?? ['name' => $user['name'] ?? '', 'email' => $user['email'] ?? '', 'subject' => '', 'message' => ''],
            'errors' => $old['errors'] ?? [],
            'sent' => !empty($_GET['sent']),
        ]);
    }
    public function send(): void
    {
        if (!is_post()) {
            redirect('contact');
        }
        verify_csrf();
        $values = [];
        foreach (['name', 'email', 'subject', 'message'] as $key) {
            $values[$key] = trim($_POST[$key] ?? '');
        }
        $errors = [];
        foreach ($values as $key => $value) {
            if ($value === '') {
                $errors[$key] = 'Required';
            }
        }
        if (!$errors && !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Enter a valid email address';
        }
        if ($errors) {
            remember_old(['values' => $values, 'errors' => $errors]);
            redirect('contact');
        }
        Message::create($values + ['user_id' => current_user()['user_id'] ?? null]);
        redirect('contact', ['sent' => 1]);
    }
}
