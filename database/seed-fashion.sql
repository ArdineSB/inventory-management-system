-- Seed data toko fashion (PA Inventory)
SET FOREIGN_KEY_CHECKS=0;
TRUNCATE order_items;
TRUNCATE orders;
TRUNCATE products;
TRUNCATE categories;
TRUNCATE suppliers;
SET FOREIGN_KEY_CHECKS=1;

INSERT INTO categories (category_name, created_at, updated_at) VALUES
  ('Kaos', NOW(), NOW()),
  ('Kemeja', NOW(), NOW()),
  ('Jaket', NOW(), NOW()),
  ('Celana', NOW(), NOW()),
  ('Aksesoris', NOW(), NOW());

INSERT INTO suppliers (supplier_name, supplier_contact, created_at, updated_at) VALUES
  ('Konveksi Katalis', '0812-1111-2222', NOW(), NOW()),
  ('Distro Eightynine', '0813-3333-4444', NOW(), NOW()),
  ('Garment Nusantara', '0815-5555-6666', NOW(), NOW());

INSERT INTO products (product_image, product_name, product_quantity, product_price, size, category_name, supplier_name, product_description, created_at, updated_at) VALUES
  ('kaos-senja.png',      'Kaos Oversize "Senja"',    12,  89000, 'All Size', 'Kaos',     'Konveksi Katalis',   'Katun combed 24s, potongan oversize unisex, sablon plastisol.', NOW(), NOW()),
  ('kaos-basic.png',      'Kaos Basic Monochrome',    20,  65000, 'S/M/L/XL', 'Kaos',    'Konveksi Katalis',   'Kaos basic polos, bahan cotton combed, cocok untuk daily.', NOW(), NOW()),
  ('kemeja-flanel.png',   'Kemeja Flanel Kotak',       8, 149000, 'M',        'Kemeja',   'Garment Nusantara',   'Flanel kotak klasik, double pocket, bahan tebal hangat.', NOW(), NOW()),
  ('kemeja-linen.png',    'Kemeja Linen Putih',        4, 199000, 'L',        'Kemeja',   'Garment Nusantara',   'Linen premium adem, kerah mandarin, fit regular.', NOW(), NOW()),
  ('jaket-bomber.png',    'Jaket Bomber "Ranger"',     5, 329000, 'XL',       'Jaket',    'Distro Eightynine',  'Bomber parasut water-repellent, lining rajut, zip YKK.', NOW(), NOW()),
  ('jaket-denim.png',     'Jaket Denim Classic',       2, 289000, 'M',        'Jaket',    'Distro Eightynine',  'Denim wash 12oz, kancing depan, potongan relaxed.', NOW(), NOW()),
  ('celana-chino.png',    'Celana Chino Slim',        10, 219000, '30/32',    'Celana',   'Garment Nusantara',   'Chino twill stretch, slim fit, warna earth tone.', NOW(), NOW()),
  ('celana-kargo.png',    'Celana Kargo Utility',      7, 249000, 'L',        'Celana',   'Distro Eightynine',  'Ripstop ringan, 6 kantong, drawstring hem.', NOW(), NOW()),
  ('topi-bucket.png',     'Topi Bucket Washed',       15,  79000, 'All Size', 'Aksesoris', 'Konveksi Katalis',  'Bucket hat washed denim, one size, unisex.', NOW(), NOW());

INSERT INTO orders (user_id, customer_name, phone, email, status, order_date, total, created_at, updated_at) VALUES
  (NULL, 'Rina Kartika',   '0812-9999-0001', 'rina@mail.com',   'selesai', CURDATE() - INTERVAL 6 DAY, 257000, NOW(), NOW()),
  (NULL, 'Bagas Pratama',  '0812-9999-0002', 'bagas@mail.com',  'selesai', CURDATE() - INTERVAL 5 DAY, 149000, NOW(), NOW()),
  (NULL, 'Dewi Lestari',   '0812-9999-0003', 'dewi@mail.com',   'dikirim', CURDATE() - INTERVAL 3 DAY, 414000, NOW(), NOW()),
  (NULL, 'Fajar Nugroho',  '0812-9999-0004', 'fajar@mail.com',  'selesai', CURDATE() - INTERVAL 2 DAY, 329000, NOW(), NOW()),
  (NULL, 'Intan Permata',  '0812-9999-0005', 'intan@mail.com',  'pending', CURDATE() - INTERVAL 1 DAY, 488000, NOW(), NOW()),
  (4,    'Test User',      '0899',           'testuser@gmail.com', 'pending', CURDATE(), 89000, NOW(), NOW());

INSERT INTO order_items (order_id, product_id, quantity, price, subtotal, created_at, updated_at) VALUES
  (1, 1, 2, 89000,  178000, NOW(), NOW()),
  (1, 9, 1, 79000,   79000, NOW(), NOW()),
  (2, 3, 1, 149000, 149000, NOW(), NOW()),
  (3, 2, 3, 65000,  195000, NOW(), NOW()),
  (3, 7, 1, 219000, 219000, NOW(), NOW()),
  (4, 5, 1, 329000, 329000, NOW(), NOW()),
  (5, 6, 1, 289000, 289000, NOW(), NOW()),
  (5, 4, 1, 199000, 199000, NOW(), NOW()),
  (6, 1, 1, 89000,   89000, NOW(), NOW());
