<?php
class AdminController
{
    public function __construct()
    {
        require_admin();
    }
    public function dashboard(): void
    {
        $this->view('admin/dashboard', 'admin', 'Dashboard', 'Overview of the store', [
            'stats' => db_one('SELECT * FROM v_admin_dashboard'),
            'activeBanners' => count(Banner::activeSponsors()),
            'messages' => array_slice(Message::all(), 0, 4),
        ]);
    }
    public function pets(): void
    {
        $this->view('admin/manage-pets', 'admin-pets', 'Manage Pets', 'Add, edit and remove pet records', [
            'pets' => Pet::all(),
        ]);
    }
    public function petForm(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $pet = $id ? StoreItem::find($id) : null;
        if ($id && (!$pet || $pet['item_kind'] !== 'pet')) {
            flash('error', 'Pet record not found');
            redirect('admin-pets');
        }
        $old = take_old();
        $values = $old['values'] ?? [
            'name' => $pet['name'] ?? '',
            'type_id' => $pet['type_id'] ?? '',
            'breed' => $pet['breed'] ?? '',
            'age_months' => $pet['age_months'] ?? '',
            'gender' => $pet['gender'] ?? '',
            'price' => isset($pet['price']) ? (int) $pet['price'] : '',
            'description' => $pet['description'] ?? '',
            'is_available' => $pet ? (int) $pet['is_available'] : 1,
        ];
        $this->view('admin/pet-form', 'admin-pets', $pet ? 'Edit Pet' : 'Add New Pet', $pet ? 'Update the details of ' . $pet['name'] : 'Create a new pet record', [
            'pet' => $pet,
            'values' => $values,
            'errors' => $old['errors'] ?? [],
            'types' => Pet::types(),
        ]);
    }
    public function savePet(): void
    {
        if (!is_post()) {
            redirect('admin-pets');
        }
        verify_csrf();
        $id = (int) ($_POST['item_id'] ?? 0);
        $pet = $id ? StoreItem::find($id) : null;
        $values = [
            'name' => trim($_POST['name'] ?? ''),
            'type_id' => (int) ($_POST['type_id'] ?? 0),
            'breed' => trim($_POST['breed'] ?? ''),
            'age_months' => trim($_POST['age_months'] ?? ''),
            'gender' => $_POST['gender'] ?? '',
            'price' => trim($_POST['price'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'is_available' => isset($_POST['is_available']) ? 1 : 0,
        ];
        $errors = [];
        foreach (['name' => 'Enter the pet name', 'breed' => 'Enter the breed'] as $key => $message) {
            if ($values[$key] === '') {
                $errors[$key] = $message;
            }
        }
        if (!in_array($values['type_id'], array_map('intval', array_column(Pet::types(), 'type_id')), true)) {
            $errors['type_id'] = 'Choose a pet type';
        }
        if (!ctype_digit($values['price']) || (int) $values['price'] <= 0) {
            $errors['price'] = 'Enter a price in MMK, numbers only';
        }
        if ($values['age_months'] !== '' && (!ctype_digit($values['age_months']) || (int) $values['age_months'] > 240)) {
            $errors['age_months'] = 'Enter the age in months, numbers only';
        }
        if (!in_array($values['gender'], ['', 'Male', 'Female'], true)) {
            $errors['gender'] = 'Choose a gender';
        }
        $imagePath = $pet['image_path'] ?? null;
        if (!$errors) {
            try {
                $uploaded = upload_image('photo', 'pets');
                if ($uploaded) {
                    delete_upload($imagePath);
                    $imagePath = $uploaded;
                }
            } catch (RuntimeException $e) {
                $errors['photo'] = $e->getMessage();
            }
        }
        if ($errors) {
            remember_old(['values' => $values, 'errors' => $errors]);
            redirect('admin-pet-form', $id ? ['id' => $id] : []);
        }
        $data = [
            'name' => $values['name'],
            'type_id' => $values['type_id'],
            'breed' => $values['breed'],
            'age_months' => $values['age_months'] === '' ? null : (int) $values['age_months'],
            'gender' => $values['gender'] === '' ? null : $values['gender'],
            'price' => (float) $values['price'],
            'description' => $values['description'],
            'image_path' => $imagePath,
            'is_available' => $values['is_available'],
        ];
        if ($pet) {
            Pet::update($id, $data);
            flash('success', 'Pet record updated');
        } else {
            Pet::create($data);
            flash('success', 'Pet record added');
        }
        redirect('admin-pets');
    }
    public function deletePet(): void
    {
        if (is_post()) {
            verify_csrf();
            $pet = StoreItem::find((int) ($_POST['item_id'] ?? 0));
            if ($pet && $pet['item_kind'] === 'pet') {
                Pet::delete((int) $pet['item_id']);
                delete_upload($pet['image_path']);
                flash('success', 'Pet record deleted');
            }
        }
        redirect('admin-pets');
    }
    public function products(): void
    {
        $this->view('admin/products', 'admin-products', 'Products', 'Food, toys and supplies in the store', [
            'products' => Product::all(),
        ]);
    }
    public function offers(): void
    {
        $this->view('admin/offers', 'admin-offers', 'Special Offers', 'Discounts and the dates they run', [
            'offers' => Offer::all(),
        ]);
    }
    public function banners(): void
    {
        $this->view('admin/banners', 'admin-banners', 'Sponsored Banners', 'Brands shown on the home page and the dates they run', [
            'banners' => Banner::all(),
        ]);
    }
    public function messages(): void
    {
        $this->view('admin/messages', 'admin-messages', 'Contact Messages', 'Messages sent from the Contact page', [
            'messages' => Message::all(),
        ]);
    }
    public function markRead(): void
    {
        if (is_post()) {
            verify_csrf();
            Message::markRead((int) ($_POST['message_id'] ?? 0));
            flash('success', 'Message marked as read');
        }
        redirect('admin-messages');
    }
    private function view(string $file, string $active, string $title, string $sub, array $data): void
    {
        render('views/' . $file, $data + ['activeNav' => $active, 'pageTitle' => $title, 'pageSub' => $sub], 'admin');
    }
}
