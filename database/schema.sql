-- =====================================================================
--  TailTown – A Responsive Online Pet and Supplies Store with Admin
--  Management
--  Database script for MySQL 8.0 (also runs on MariaDB 10.6+)
--
--  Built from the project's class diagram:
--    StoreItem (abstract) -> Pet, Product      : one store_items table plus
--                                                one table per subclass
--    User (abstract)      -> Customer, Admin   : one users table plus one
--                                                table per subclass
--    PetType, Category, SpecialOffer, HomeSlide, ShoppingCart, CartItem,
--    ContactMessage                            : one table each
--
--  Sponsored banners are HomeSlide rows with is_sponsored = 1, as in the
--  class diagram (sponsorName, link_url, startDate, endDate, is_Sponsored).
--
--  Contents
--    1. Database and tables
--    2. Sample data (the same items, prices and records as the prototype)
--    3. Views used by the admin dashboard and the store pages
--
--  Demo logins (passwords are stored as PHP password_hash() bcrypt hashes)
--    Admin    : admin@petstore.com.mm   / admin123
--    Customer : aung@example.com        / petstore123
-- =====================================================================

DROP DATABASE IF EXISTS tailtown;
CREATE DATABASE tailtown
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE tailtown;

-- ---------------------------------------------------------------------
-- 1. TABLES
-- ---------------------------------------------------------------------

-- PetType: Dog, Cat, Bird, Fish, Small Animal
CREATE TABLE pet_types (
  type_id      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  type_name    VARCHAR(50)  NOT NULL,
  CONSTRAINT uq_pet_types_name UNIQUE (type_name)
) ENGINE=InnoDB;

-- Category: product categories
CREATE TABLE categories (
  category_id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_name  VARCHAR(60)  NOT NULL,
  description    VARCHAR(255) NULL,
  CONSTRAINT uq_categories_name UNIQUE (category_name)
) ENGINE=InnoDB;

-- StoreItem (abstract parent of Pet and Product)
-- item_kind says which subclass table holds the rest of the row.
-- type_id links a pet to its type (PetType 1 -- 0..* StoreItem); a
-- product may also name the pet type it is for, or leave it empty.
CREATE TABLE store_items (
  item_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  item_kind     ENUM('pet','product') NOT NULL,
  type_id       INT UNSIGNED NULL,
  name          VARCHAR(100) NOT NULL,
  price         DECIMAL(12,2) NOT NULL,            -- Myanmar kyat (MMK)
  description   TEXT NULL,
  image_path    VARCHAR(255) NULL,
  is_available  BOOLEAN NOT NULL DEFAULT TRUE,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_items_type FOREIGN KEY (type_id)
    REFERENCES pet_types (type_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_items_price CHECK (price >= 0),
  INDEX idx_items_kind (item_kind),
  INDEX idx_items_name (name)
) ENGINE=InnoDB;

-- Pet (subclass of StoreItem)
CREATE TABLE pets (
  item_id     INT UNSIGNED PRIMARY KEY,
  breed       VARCHAR(80)  NOT NULL,
  age_months  INT UNSIGNED NULL,                   -- NULL = not specified
  gender      ENUM('Male','Female') NULL,          -- NULL = not specified
  CONSTRAINT fk_pets_item FOREIGN KEY (item_id)
    REFERENCES store_items (item_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Product (subclass of StoreItem)
CREATE TABLE products (
  item_id         INT UNSIGNED PRIMARY KEY,
  category_id     INT UNSIGNED NOT NULL,
  brand           VARCHAR(80) NULL,
  stock_quantity  INT UNSIGNED NOT NULL DEFAULT 0,
  weight          VARCHAR(30) NULL,                -- e.g. '5kg', '500ml'
  CONSTRAINT fk_products_item FOREIGN KEY (item_id)
    REFERENCES store_items (item_id) ON DELETE CASCADE,
  CONSTRAINT fk_products_category FOREIGN KEY (category_id)
    REFERENCES categories (category_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- SpecialOffer (StoreItem 1 -- 0..* SpecialOffer)
CREATE TABLE special_offers (
  offer_id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  item_id           INT UNSIGNED NOT NULL,
  title             VARCHAR(120) NOT NULL,
  discount_percent  DECIMAL(5,2) NOT NULL,
  start_date        DATE NOT NULL,
  end_date          DATE NOT NULL,
  CONSTRAINT fk_offers_item FOREIGN KEY (item_id)
    REFERENCES store_items (item_id) ON DELETE CASCADE,
  CONSTRAINT chk_offers_discount CHECK (discount_percent > 0 AND discount_percent < 100),
  CONSTRAINT chk_offers_dates CHECK (end_date >= start_date),
  INDEX idx_offers_dates (start_date, end_date)
) ENGINE=InnoDB;

-- HomeSlide: home-page slideshow slides and sponsored banners
-- (SpecialOffer 0..1 -- 0..* HomeSlide)
CREATE TABLE home_slides (
  slide_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  offer_id       INT UNSIGNED NULL,
  caption        VARCHAR(160) NOT NULL,
  image_path     VARCHAR(255) NULL,
  display_order  INT UNSIGNED NOT NULL DEFAULT 1,
  sponsor_name   VARCHAR(100) NULL,
  link_url       VARCHAR(255) NULL,
  start_date     DATETIME NULL,                    -- NULL = always shown
  end_date       DATETIME NULL,
  is_sponsored   BOOLEAN NOT NULL DEFAULT FALSE,
  CONSTRAINT fk_slides_offer FOREIGN KEY (offer_id)
    REFERENCES special_offers (offer_id) ON DELETE SET NULL,
  CONSTRAINT chk_slides_dates CHECK (end_date IS NULL OR start_date IS NULL OR end_date >= start_date),
  CONSTRAINT chk_slides_sponsor CHECK (is_sponsored = FALSE OR sponsor_name IS NOT NULL),
  INDEX idx_slides_order (display_order)
) ENGINE=InnoDB;

-- User (abstract parent of Customer and Admin)
CREATE TABLE users (
  user_id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name           VARCHAR(100) NOT NULL,
  email          VARCHAR(150) NOT NULL,
  password_hash  VARCHAR(255) NOT NULL,            -- PHP password_hash()
  role           ENUM('customer','admin') NOT NULL DEFAULT 'customer',
  created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT uq_users_email UNIQUE (email)
) ENGINE=InnoDB;

-- Customer (subclass of User)
CREATE TABLE customers (
  user_id  INT UNSIGNED PRIMARY KEY,
  phone    VARCHAR(30)  NOT NULL,
  address  VARCHAR(255) NOT NULL,
  CONSTRAINT fk_customers_user FOREIGN KEY (user_id)
    REFERENCES users (user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Admin (subclass of User)
CREATE TABLE admins (
  admin_id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id     INT UNSIGNED NOT NULL,
  last_login  DATETIME NULL,
  CONSTRAINT uq_admins_user UNIQUE (user_id),
  CONSTRAINT fk_admins_user FOREIGN KEY (user_id)
    REFERENCES users (user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ShoppingCart (Customer 1 -- 0..1 ShoppingCart)
-- A guest cart has only a session_id; a signed-in customer's cart also
-- has customer_id, and each customer has at most one cart.
CREATE TABLE shopping_carts (
  cart_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_id   INT UNSIGNED NULL,
  session_id    VARCHAR(128) NOT NULL,
  date_created  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT uq_carts_customer UNIQUE (customer_id),
  CONSTRAINT uq_carts_session UNIQUE (session_id),
  CONSTRAINT fk_carts_customer FOREIGN KEY (customer_id)
    REFERENCES customers (user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- CartItem (ShoppingCart 1 -- 0..* CartItem, StoreItem 1 -- 0..* CartItem)
-- unit_price keeps the price at the time the item was added, so an
-- offer price stays in the cart even if the offer later ends.
CREATE TABLE cart_items (
  cart_item_id  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  cart_id       INT UNSIGNED NOT NULL,
  item_id       INT UNSIGNED NOT NULL,
  quantity      INT UNSIGNED NOT NULL DEFAULT 1,
  unit_price    DECIMAL(12,2) NOT NULL,
  CONSTRAINT uq_cart_item UNIQUE (cart_id, item_id),
  CONSTRAINT fk_cartitems_cart FOREIGN KEY (cart_id)
    REFERENCES shopping_carts (cart_id) ON DELETE CASCADE,
  CONSTRAINT fk_cartitems_item FOREIGN KEY (item_id)
    REFERENCES store_items (item_id) ON DELETE CASCADE,
  CONSTRAINT chk_cartitems_qty CHECK (quantity BETWEEN 1 AND 99)
) ENGINE=InnoDB;

-- ContactMessage (User 1 -- 0..* ContactMessage)
-- user_id is empty when a visitor who is not signed in sends a message.
-- status is not in the class diagram; the admin's "Mark as Read" needs it.
CREATE TABLE contact_messages (
  message_id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id       INT UNSIGNED NULL,
  sender_name   VARCHAR(100) NOT NULL,
  email         VARCHAR(150) NOT NULL,
  subject       VARCHAR(150) NOT NULL,
  message_text  TEXT NOT NULL,
  date_sent     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  status        ENUM('New','Read') NOT NULL DEFAULT 'New',
  CONSTRAINT fk_messages_user FOREIGN KEY (user_id)
    REFERENCES users (user_id) ON DELETE SET NULL,
  INDEX idx_messages_status (status, date_sent)
) ENGINE=InnoDB;


-- ---------------------------------------------------------------------
-- 2. SAMPLE DATA (matches the clickable prototype)
-- ---------------------------------------------------------------------

INSERT INTO pet_types (type_id, type_name) VALUES
  (1,'Dog'), (2,'Cat'), (3,'Bird'), (4,'Fish'), (5,'Small Animal');

INSERT INTO categories (category_id, category_name, description) VALUES
  (1,'Food',                'Dry food and seed mixes'),
  (2,'Toys',                'Chew toys and scratching posts'),
  (3,'Cages',               'Cages and carriers'),
  (4,'Collars and Leashes', 'Collars, leashes and harnesses'),
  (5,'Accessories',         'Filters, litter, shampoo and other supplies');

-- Pets (items 1-10)
INSERT INTO store_items (item_id, item_kind, type_id, name, price, description, image_path, is_available) VALUES
  (1,'pet',1,'Golden Retriever Puppy', 1500000,'A cheerful, gentle Golden Retriever puppy who loves to play and be around people.','images/pets/golden-retriever.jpg',TRUE),
  (2,'pet',1,'Beagle Puppy',           1200000,'A curious, friendly Beagle puppy with a big nose for adventure.','images/pets/beagle.jpg',TRUE),
  (3,'pet',1,'Shih Tzu Puppy',          900000,'A small, affectionate Shih Tzu puppy with a soft coat.','images/pets/shih-tzu.jpg',TRUE),
  (4,'pet',2,'Persian Kitten',          700000,'A quiet, fluffy Persian kitten with a long, silky coat.','images/pets/persian.jpg',FALSE),
  (5,'pet',2,'Local Short-hair Kitten', 150000,'A playful local short-hair kitten: easy to care for and full of personality.','images/pets/shorthair.jpg',TRUE),
  (6,'pet',3,'Budgerigar',               25000,'A bright, chatty Budgerigar that enjoys company and toys.','images/pets/budgerigar.jpg',TRUE),
  (7,'pet',3,'Java Sparrow',             40000,'A gentle Java Sparrow with soft grey feathers and a pink beak.','images/pets/java-sparrow.jpg',TRUE),
  (8,'pet',4,'Goldfish',                  5000,'A classic Goldfish with bright orange scales.','images/pets/goldfish.jpg',TRUE),
  (9,'pet',5,'Syrian Hamster',           20000,'A friendly Syrian Hamster that enjoys tunnels and evening play.','images/pets/hamster.jpg',TRUE),
  (10,'pet',5,'Holland Lop Rabbit',      65000,'A gentle Holland Lop Rabbit with soft fur.','images/pets/rabbit.jpg',TRUE);

INSERT INTO pets (item_id, breed, age_months, gender) VALUES
  (1,'Golden Retriever',3,'Male'),
  (2,'Beagle',4,'Female'),
  (3,'Shih Tzu',2,'Male'),
  (4,'Persian',5,'Female'),
  (5,'Local Short-hair',3,'Male'),
  (6,'Budgerigar',4,NULL),
  (7,'Java Sparrow',6,NULL),
  (8,'Goldfish',NULL,NULL),
  (9,'Syrian Hamster',2,NULL),
  (10,'Holland Lop',3,NULL);

-- Products (items 11-22)
INSERT INTO store_items (item_id, item_kind, type_id, name, price, description, image_path, is_available) VALUES
  (11,'product',1,   'Premium Dog Food 5kg',  65000,'Complete daily dry food for dogs, in a 5kg bag.','images/products/dog-food.jpg',TRUE),
  (12,'product',2,   'Cat Dry Food 2kg',      32000,'Crunchy dry food for cats, in a 2kg bag.','images/products/cat-food.jpg',TRUE),
  (13,'product',3,   'Bird Seed Mix 1kg',      9000,'A seed mix for budgies, finches and other small birds.','images/products/bird-seed.jpg',TRUE),
  (14,'product',2,   'Cat Scratching Post',   45000,'A sturdy scratching post with a hanging toy.','images/products/scratching-post.jpg',TRUE),
  (15,'product',1,   'Rubber Chew Toy',        6000,'A tough rubber chew toy for dogs who love to chew.','images/products/chew-toy.jpg',TRUE),
  (16,'product',3,   'Large Bird Cage',      120000,'A spacious cage for small and medium birds, with a perch and a feeding cup.','images/products/bird-cage.jpg',TRUE),
  (17,'product',NULL,'Pet Carrier Box',       75000,'A ventilated carrier box for safe trips to the vet or travel.','images/products/pet-carrier.jpg',TRUE),
  (18,'product',1,   'Leather Dog Leash',     18000,'A leather dog leash with a strong metal clip.','images/products/dog-leash.jpg',TRUE),
  (19,'product',2,   'Adjustable Cat Collar',  8000,'An adjustable collar with a small bell, sized for cats.','images/products/cat-collar.jpg',TRUE),
  (20,'product',4,   'Fish Tank Filter',      35000,'A filter that keeps aquarium water clean and clear.','images/products/tank-filter.jpg',TRUE),
  (21,'product',2,   'Cat Litter 10L',        25000,'Absorbent cat litter in a 10L tub.','images/products/cat-litter.jpg',TRUE),
  (22,'product',NULL,'Pet Shampoo 500ml',     12000,'Gentle shampoo for dogs and cats, 500ml.','images/products/pet-shampoo.jpg',TRUE);

INSERT INTO products (item_id, category_id, brand, stock_quantity, weight) VALUES
  (11,1,NULL,18,'5kg'),
  (12,1,NULL,24,'2kg'),
  (13,1,NULL,30,'1kg'),
  (14,2,NULL, 6,NULL),
  (15,2,NULL,40,NULL),
  (16,3,NULL, 4,NULL),
  (17,3,NULL, 9,NULL),
  (18,4,NULL,15,NULL),
  (19,4,NULL,22,NULL),
  (20,5,NULL, 7,NULL),
  (21,5,NULL,20,'10L'),
  (22,5,NULL,16,'500ml');

-- Special offers (end dates from the brief; start dates are sample values)
INSERT INTO special_offers (offer_id, item_id, title, discount_percent, start_date, end_date) VALUES
  (1,11,'20% off Premium Dog Food 5kg', 20.00,'2026-10-01','2026-11-30'),
  (2,14,'20% off Cat Scratching Post',  20.00,'2026-10-01','2026-11-30'),
  (3,16,'20% off Large Bird Cage',      20.00,'2026-10-01','2026-12-15'),
  (4,22,'25% off Pet Shampoo 500ml',    25.00,'2026-10-01','2026-12-15');

-- Home slides: the three slideshow slides, then the sponsored banners
-- (sponsor names are sample brands, not real companies)
INSERT INTO home_slides (slide_id, offer_id, caption, image_path, display_order, sponsor_name, link_url, start_date, end_date, is_sponsored) VALUES
  (1,NULL,'Puppies looking for a loving home','images/slides/puppies.jpg',1,NULL,NULL,NULL,NULL,FALSE),
  (2,NULL,'Kittens ready for cuddles','images/slides/kittens.jpg',2,NULL,NULL,NULL,NULL,FALSE),
  (3,1,   'Up to 25% off pet essentials','images/slides/offers.jpg',3,NULL,NULL,NULL,NULL,FALSE),
  (4,NULL,'Premium dog food launch','images/banners/golden-bowl.jpg',4,'Golden Bowl','https://example.com/golden-bowl','2026-10-01 00:00:00','2027-03-31 23:59:59',TRUE),
  (5,NULL,'Cat care essentials','images/banners/whisker-co.jpg',5,'Whisker & Co.','https://example.com/whisker-co','2026-09-15 00:00:00','2027-02-28 23:59:59',TRUE),
  (6,NULL,'Aquarium starter kits','images/banners/bluefin.jpg',6,'BlueFin Aquatics','https://example.com/bluefin','2026-10-05 00:00:00','2027-06-30 23:59:59',TRUE),
  (7,NULL,'Pet shampoo week','images/banners/happy-paws.jpg',7,'Happy Paws Grooming','https://example.com/happy-paws','2026-07-01 00:00:00','2026-09-30 23:59:59',TRUE),
  (8,NULL,'Bird cages and perches','images/banners/feather-nest.jpg',8,'Feather Nest','https://example.com/feather-nest','2026-06-01 00:00:00','2026-08-31 23:59:59',TRUE),
  (9,NULL,'Small animal bedding','images/banners/bunny-burrow.jpg',9,'Bunny Burrow','https://example.com/bunny-burrow','2026-03-01 00:00:00','2026-05-31 23:59:59',TRUE);

-- Users: one admin and the sample customer "Aung"
INSERT INTO users (user_id, name, email, password_hash, role) VALUES
  (1,'Store Admin','admin@petstore.com.mm','$2y$10$hVE4R5wbtiDxbKbcHTPHyetOIrg4XKw3P2RL/zukesPl6issrTHdK','admin'),
  (2,'Aung Kyaw','aung@example.com','$2y$10$M1NbtR9Vq7zpLpvqMH0Fl.hc48UtCUTPavvXFbbdIg2VofzKqcEy2','customer');

INSERT INTO admins (admin_id, user_id, last_login) VALUES
  (1,1,NULL);

INSERT INTO customers (user_id, phone, address) VALUES
  (2,'09 123 456 789','No. 8, Pyay Road, Kamayut, Yangon');

-- Aung's cart: the three items shown on the prototype's Shopping Cart page
INSERT INTO shopping_carts (cart_id, customer_id, session_id) VALUES
  (1,2,'sample-session-aung');

INSERT INTO cart_items (cart_id, item_id, quantity, unit_price) VALUES
  (1, 1,1,1500000),   -- Golden Retriever Puppy
  (1,15,2,   6000),   -- Rubber Chew Toy
  (1,12,2,  32000);   -- Cat Dry Food 2kg

-- Contact messages (sample visitors, so user_id is empty)
INSERT INTO contact_messages (user_id, sender_name, email, subject, message_text, date_sent, status) VALUES
  (NULL,'Thandar Win','thandar.win@example.com','Is the Beagle Puppy still available?','Hello, I would like to visit this weekend to meet the Beagle Puppy. Is she still available?','2026-10-01 10:15:00','New'),
  (NULL,'Zaw Min','zaw.min@example.com','Question about the Large Bird Cage','Is the Large Bird Cage big enough for two budgies?','2026-09-30 16:40:00','New'),
  (NULL,'Su Myat','su.myat@example.com','Visiting the Persian Kitten','Can I come to see the Persian Kitten even though it shows as not available?','2026-09-29 09:05:00','New'),
  (NULL,'Nyi Nyi','nyi.nyi@example.com','Opening hours on Sunday','What time does the store close on Sunday?','2026-09-25 18:20:00','Read'),
  (NULL,'Hnin Ei','hnin.ei@example.com','Cat food for a kitten','Is the Cat Dry Food suitable for a three-month-old kitten?','2026-09-22 11:30:00','Read');


-- ---------------------------------------------------------------------
-- 3. VIEWS
-- ---------------------------------------------------------------------

-- Every pet with its type and details (Pets for Sale page)
CREATE VIEW v_pets AS
SELECT  si.item_id, si.name, pt.type_name AS pet_type, p.breed,
        p.age_months, p.gender, si.price, si.description,
        si.image_path, si.is_available
FROM    store_items si
JOIN    pets p        ON p.item_id = si.item_id
JOIN    pet_types pt  ON pt.type_id = si.type_id;

-- Every product with its category and stock (Pet Products page)
CREATE VIEW v_products AS
SELECT  si.item_id, si.name, c.category_name AS category, pr.brand,
        pr.stock_quantity, pr.weight, si.price, si.description,
        si.image_path, si.is_available
FROM    store_items si
JOIN    products pr   ON pr.item_id = si.item_id
JOIN    categories c  ON c.category_id = pr.category_id;

-- Offers running today, with the reduced price (Special Offers page)
CREATE VIEW v_active_offers AS
SELECT  o.offer_id, o.title, si.item_id, si.name,
        si.price AS old_price,
        ROUND(si.price * (100 - o.discount_percent) / 100, 0) AS offer_price,
        o.discount_percent, o.start_date, o.end_date
FROM    special_offers o
JOIN    store_items si ON si.item_id = o.item_id
WHERE   CURDATE() BETWEEN o.start_date AND o.end_date;

-- Sponsored banners with Active or Expired worked out from today's date
-- (admin Sponsored Banners page)
CREATE VIEW v_sponsored_banners AS
SELECT  slide_id, sponsor_name AS brand, caption AS banner,
        DATE(start_date) AS start_date, DATE(end_date) AS end_date,
        CASE WHEN NOW() BETWEEN start_date AND end_date
             THEN 'Active' ELSE 'Expired' END AS status,
        link_url, image_path
FROM    home_slides
WHERE   is_sponsored = TRUE;

-- Slides to show on the home page right now: the slideshow plus any
-- sponsored banner that is running today
CREATE VIEW v_home_slides_today AS
SELECT  slide_id, caption, image_path, display_order, sponsor_name,
        link_url, is_sponsored
FROM    home_slides
WHERE   (start_date IS NULL OR start_date <= NOW())
  AND   (end_date   IS NULL OR end_date   >= NOW());

-- Cart lines with subtotals, and one total per cart (Shopping Cart page)
CREATE VIEW v_cart_lines AS
SELECT  ci.cart_id, ci.cart_item_id, si.item_id, si.name, ci.unit_price,
        ci.quantity, ci.unit_price * ci.quantity AS subtotal
FROM    cart_items ci
JOIN    store_items si ON si.item_id = ci.item_id;

CREATE VIEW v_cart_totals AS
SELECT  cart_id, COUNT(*) AS items, SUM(subtotal) AS total
FROM    v_cart_lines
GROUP BY cart_id;

-- The four numbers on the admin dashboard
CREATE VIEW v_admin_dashboard AS
SELECT
  (SELECT COUNT(*) FROM pets)                                        AS total_pets,
  (SELECT COUNT(*) FROM products)                                    AS total_products,
  (SELECT COUNT(*) FROM special_offers
     WHERE CURDATE() BETWEEN start_date AND end_date)                AS active_offers,
  (SELECT COUNT(*) FROM contact_messages WHERE status = 'New')       AS new_messages;

-- End of script
