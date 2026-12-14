# TailTown

A responsive online pet and supplies store with admin management. PHP 8, MySQL (MySQLi), Tailwind CSS and plain JavaScript.

## Run it with XAMPP

1. Copy the `tailtown` folder into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open phpMyAdmin (http://localhost/phpmyadmin), choose **Import**, and import `database/schema.sql`. It creates the `tailtown` database with sample data.
4. Open http://localhost/tailtown/public/

If your MySQL user or password is not `root` with no password, change them in `config/database.php`.

## Demo logins

| Role     | Email                 | Password    |
|----------|-----------------------|-------------|
| Admin    | admin@petstore.com.mm | admin123    |
| Customer | aung@example.com      | petstore123 |

## Folder structure

```
tailtown/
├── config/database.php          MySQLi connection and query helpers
├── database/schema.sql          Tables, sample data and views
├── public/                      Web root
│   ├── index.php                Router: index.php?page=...
│   ├── assets/css/              tailwind.css (built), style.css, admin.css
│   ├── assets/js/               app.js (store), admin.js (admin)
│   ├── assets/images/           Pets, products, slides, banners
│   ├── assets/fonts/            Poppins and Inter (works offline)
│   └── uploads/pets/            Photos uploaded by the admin
├── src/
│   ├── layouts/                 header, navbar, sidebar, footer
│   ├── auth/                    login, register
│   ├── controllers/             Home, Pet, Product, Cart, Contact, Auth, Admin
│   ├── models/                  StoreItem, Pet, Product, Offer, Cart, Banner, Message, User
│   ├── helpers/                 functions, auth_guard, upload_helper
│   └── views/                   home, pets, products, items, offers, cart, contact, admin, partials
├── tailwind.config.js
└── tailwind.input.css
```

## Changing the styles

`public/assets/css/tailwind.css` is already built, so the site works without Node.js. If you add new Tailwind classes, rebuild it:

```
npm install
npm run watch
```

## Offer dates

Special offers only show between their start and end dates. To show the sample offers again after they end, run this in phpMyAdmin:

```sql
UPDATE special_offers SET end_date = DATE_ADD(CURDATE(), INTERVAL 30 DAY);
```
