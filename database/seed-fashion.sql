-- Seed data toko fashion (PA Inventory) — v2 streetwear
-- Aset gambar produk: faithindustries.co (dipakai untuk DEMO edukasi non-komersial)
SET FOREIGN_KEY_CHECKS=0;
TRUNCATE order_items;
TRUNCATE orders;
TRUNCATE products;
TRUNCATE categories;
TRUNCATE suppliers;
SET FOREIGN_KEY_CHECKS=1;

INSERT INTO categories (category_name, created_at, updated_at) VALUES
  ('Kaos', NOW(), NOW()),
  ('Knitwear', NOW(), NOW()),
  ('Jaket', NOW(), NOW()),
  ('Celana', NOW(), NOW()),
  ('Aksesoris', NOW(), NOW());

INSERT INTO suppliers (supplier_name, supplier_contact, created_at, updated_at) VALUES
  ('Konveksi Katalis', '0812-1111-2222', NOW(), NOW()),
  ('Distro Eightynine', '0813-3333-4444', NOW(), NOW()),
  ('Garment Nusantara', '0815-5555-6666', NOW(), NOW());

INSERT INTO products (product_image, product_name, product_quantity, product_price, size, category_name, supplier_name, product_description, created_at, updated_at) VALUES
  ('fth-malenia.webp',     '"Malenia" Black Tshirt',          12, 250000, 'M',        'Kaos',     'Konveksi Katalis',   'Katun combed 24s, sablon plastisol full front, potongan boxy.', NOW(), NOW()),
  ('fth-tracktop.webp',    '"Judgement Chain" Tracktop Jacket', 5, 585000, 'L',       'Jaket',    'Distro Eightynine',  'Tracktop tang zip penuh, bahan taslan, detail chain embroidery.', NOW(), NOW()),
  ('fth-totoro.webp',      '"Totoro" Knitwear',                 6, 385000, 'All Size', 'Knitwear', 'Garment Nusantara',  'Knitwear rajut premium, motif jacquard, hangat buat daily.', NOW(), NOW()),
  ('fth-halfzip.webp',     '"Blade of Miquella" Halfzip Jacket', 4, 485000, 'XL',      'Jaket',    'Distro Eightynine',  'Halfzip fleece, fit relaxed, bordir dada, kantong samping.', NOW(), NOW()),
  ('fth-deathnote.webp',   '"Death Note" Denim Jacket',         2, 485000, 'M',        'Jaket',    'Distro Eightynine',  'Denim wash 12oz, print back, kancing depan, relaxed fit.', NOW(), NOW()),
  ('fth-lightjacket.webp', 'Lightweight Jacket Black Pockable', 7, 350000, 'All Size', 'Jaket',    'Distro Eightynine',  'Jaket parasut super ringan, dilipat jadi pouch, water-repellent.', NOW(), NOW()),
  ('fth-sample.webp',      'Mystery Sample Box',               15,  70000, 'All Size', 'Aksesoris', 'Konveksi Katalis',   'Sample box isi 1 pcs acak dari koleksi lama — harga teman.', NOW(), NOW()),
  ('fth-chino.webp',       'Slim Fit Chino Pants',            10, 150000, '30/32',    'Celana',   'Garment Nusantara',  'Chino twill stretch, slim fit, cocok formal ke kasual.', NOW(), NOW());

INSERT INTO orders (user_id, customer_name, phone, email, address, payment_method, payment_status, status, order_date, total, created_at, updated_at) VALUES
  (NULL, 'Rina Kartika',   '0812-9999-0001', 'rina@mail.com',  'Jl. Manyar Kertoarjo V No. 12, Surabaya 60115', 'transfer', 'dibayar',     'selesai',   CURDATE() - INTERVAL 6 DAY, 570000, NOW(), NOW()),
  (NULL, 'Bagas Pratama',  '0812-9999-0002', 'bagas@mail.com', 'Jl. Darmo Permai Selatan III No. 8, Surabaya 60189', 'transfer', 'dibayar',     'selesai',   CURDATE() - INTERVAL 5 DAY, 150000, NOW(), NOW()),
  (NULL, 'Dewi Lestari',   '0812-9999-0003', 'dewi@mail.com',  'Jl. Raya Darmo No. 45, Surabaya 60164', 'transfer', 'dibayar',     'dikirim',  CURDATE() - INTERVAL 3 DAY, 400000, NOW(), NOW()),
  (NULL, 'Fajar Nugroho',  '0812-9999-0004', 'fajar@mail.com', 'Jl. Klampis Jaya No. 21, Surabaya 60117', 'transfer', 'dibayar',     'disiapkan', CURDATE() - INTERVAL 2 DAY, 350000, NOW(), NOW()),
  (NULL, 'Intan Permata',  '0812-9999-0005', 'intan@mail.com', 'Jl. Pucang Anom Timur No. 5, Surabaya 60283', 'transfer', 'belum_bayar', 'pending',  CURDATE() - INTERVAL 1 DAY, 870000, NOW(), NOW()),
  (3,    'Test User',      '0899',           'testuser@gmail.com', 'Jl. Teknik Kimia No. 9, Kampus ITS Sukolilo, Surabaya 60111', 'transfer', 'belum_bayar', 'pending',  CURDATE(), 385000, NOW(), NOW());

INSERT INTO order_items (order_id, product_id, quantity, price, subtotal, created_at, updated_at) VALUES
  (1, 1, 2, 250000, 500000, NOW(), NOW()),
  (1, 7, 1,  70000,  70000, NOW(), NOW()),
  (2, 8, 1, 150000, 150000, NOW(), NOW()),
  (3, 1, 1, 250000, 250000, NOW(), NOW()),
  (3, 8, 1, 150000, 150000, NOW(), NOW()),
  (4, 6, 1, 350000, 350000, NOW(), NOW()),
  (5, 5, 1, 485000, 485000, NOW(), NOW()),
  (5, 3, 1, 385000, 385000, NOW(), NOW()),
  (6, 3, 1, 385000, 385000, NOW(), NOW());
