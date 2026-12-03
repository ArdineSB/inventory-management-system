-- Seed data toko fashion (PA Inventory) — v4 varian ukuran (stok per size)
-- Aset gambar produk: faithindustries.co (dipakai untuk DEMO edukasi non-komersial)
SET FOREIGN_KEY_CHECKS=0;
TRUNCATE order_items;
TRUNCATE orders;
TRUNCATE product_sizes;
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

INSERT INTO products (product_image, product_name, product_price, category_name, supplier_name, product_description, created_at, updated_at) VALUES
  ('fth-malenia.webp',     '"Malenia" Black Tshirt',           250000, 'Kaos',     'Konveksi Katalis',   'Katun combed 24s, sablon plastisol full front, potongan boxy.', NOW(), NOW()),
  ('fth-tracktop.webp',    '"Judgement Chain" Tracktop Jacket', 585000, 'Jaket',    'Distro Eightynine',  'Tracktop tang zip penuh, bahan taslan, detail chain embroidery.', NOW(), NOW()),
  ('fth-totoro.webp',      '"Totoro" Knitwear',                 385000, 'Knitwear', 'Garment Nusantara',  'Knitwear rajut premium, motif jacquard, hangat buat daily.', NOW(), NOW()),
  ('fth-halfzip.webp',     '"Blade of Miquella" Halfzip Jacket', 485000, 'Jaket',    'Distro Eightynine',  'Halfzip fleece, fit relaxed, bordir dada, kantong samping.', NOW(), NOW()),
  ('fth-deathnote.webp',   '"Death Note" Denim Jacket',         485000, 'Jaket',    'Distro Eightynine',  'Denim wash 12oz, print back, kancing depan, relaxed fit.', NOW(), NOW()),
  ('fth-lightjacket.webp', 'Lightweight Jacket Black Pockable', 350000, 'Jaket',    'Distro Eightynine',  'Jaket parasut super ringan, dilipat jadi pouch, water-repellent.', NOW(), NOW()),
  ('fth-sample.webp',      'Mystery Sample Box',                 70000, 'Aksesoris', 'Konveksi Katalis',   'Sample box isi 1 pcs acak dari koleksi lama — harga teman.', NOW(), NOW()),
  ('fth-chino.webp',       'Slim Fit Chino Pants',              150000, 'Celana',   'Garment Nusantara',  'Chino twill stretch, slim fit, cocok formal ke kasual.', NOW(), NOW());

-- Varian ukuran: stok per ukuran (id 1-17, urutan insert)
INSERT INTO product_sizes (id, product_id, size, quantity, created_at, updated_at) VALUES
  (1,  1, 'S',         3, NOW(), NOW()),   -- Malenia S
  (2,  1, 'M',         6, NOW(), NOW()),   -- Malenia M
  (3,  1, 'L',         4, NOW(), NOW()),   -- Malenia L
  (4,  1, 'XL',        0, NOW(), NOW()),   -- Malenia XL (habis — demo)
  (5,  2, 'M',         2, NOW(), NOW()),   -- Tracktop M
  (6,  2, 'L',         3, NOW(), NOW()),   -- Tracktop L
  (7,  3, 'All Size',  6, NOW(), NOW()),   -- Totoro
  (8,  4, 'M',         2, NOW(), NOW()),   -- Halfzip M
  (9,  4, 'XL',        2, NOW(), NOW()),   -- Halfzip XL
  (10, 5, 'M',         1, NOW(), NOW()),   -- Death Note M (kritis)
  (11, 5, 'L',         1, NOW(), NOW()),   -- Death Note L (kritis)
  (12, 6, 'All Size',  7, NOW(), NOW()),   -- Lightweight
  (13, 7, 'All Size', 15, NOW(), NOW()),   -- Mystery Box
  (14, 8, '28',        2, NOW(), NOW()),   -- Chino 28
  (15, 8, '30',        4, NOW(), NOW()),   -- Chino 30
  (16, 8, '32',        3, NOW(), NOW()),   -- Chino 32
  (17, 8, '34',        1, NOW(), NOW());   -- Chino 34

INSERT INTO orders (user_id, customer_name, phone, email, address, payment_method, payment_status, status, order_date, total, created_at, updated_at) VALUES
  (NULL, 'Rina Kartika',   '0812-9999-0001', 'rina@mail.com',  'Jl. Manyar Kertoarjo V No. 12, Surabaya 60115', 'transfer', 'dibayar',     'selesai',   CURDATE() - INTERVAL 6 DAY, 570000, NOW(), NOW()),
  (NULL, 'Bagas Pratama',  '0812-9999-0002', 'bagas@mail.com', 'Jl. Darmo Permai Selatan III No. 8, Surabaya 60189', 'transfer', 'dibayar',     'selesai',   CURDATE() - INTERVAL 5 DAY, 150000, NOW(), NOW()),
  (NULL, 'Dewi Lestari',   '0812-9999-0003', 'dewi@mail.com',  'Jl. Raya Darmo No. 45, Surabaya 60164', 'transfer', 'dibayar',     'dikirim',  CURDATE() - INTERVAL 3 DAY, 400000, NOW(), NOW()),
  (NULL, 'Fajar Nugroho',  '0812-9999-0004', 'fajar@mail.com', 'Jl. Klampis Jaya No. 21, Surabaya 60117', 'transfer', 'dibayar',     'disiapkan', CURDATE() - INTERVAL 2 DAY, 350000, NOW(), NOW()),
  (NULL, 'Intan Permata',  '0812-9999-0005', 'intan@mail.com', 'Jl. Pucang Anom Timur No. 5, Surabaya 60283', 'transfer', 'belum_bayar', 'pending',  CURDATE() - INTERVAL 1 DAY, 870000, NOW(), NOW()),
  (3,    'Test User',      '0899',           'testuser@gmail.com', 'Jl. Teknik Kimia No. 9, Kampus ITS Sukolilo, Surabaya 60111', 'transfer', 'belum_bayar', 'pending',  CURDATE(), 385000, NOW(), NOW());

INSERT INTO order_items (order_id, product_id, product_size_id, quantity, price, subtotal, created_at, updated_at) VALUES
  (1, 1, 2,  2, 250000, 500000, NOW(), NOW()),   -- Malenia M x2
  (1, 7, 13, 1,  70000,  70000, NOW(), NOW()),   -- Mystery Box
  (2, 8, 15, 1, 150000, 150000, NOW(), NOW()),   -- Chino 30
  (3, 1, 2,  1, 250000, 250000, NOW(), NOW()),   -- Malenia M
  (3, 8, 15, 1, 150000, 150000, NOW(), NOW()),   -- Chino 30
  (4, 6, 12, 1, 350000, 350000, NOW(), NOW()),   -- Lightweight
  (5, 5, 10, 1, 485000, 485000, NOW(), NOW()),   -- Death Note M
  (5, 3, 7,  1, 385000, 385000, NOW(), NOW()),   -- Totoro
  (6, 3, 7,  1, 385000, 385000, NOW(), NOW());   -- Totoro
