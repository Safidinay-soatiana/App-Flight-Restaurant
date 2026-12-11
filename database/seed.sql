PRAGMA foreign_keys = ON;

-- Mot de passe pour tous les comptes de démo : password123
INSERT INTO users (name, email, password_hash, role) VALUES
('Admin La Cuillère', 'admin@lacuillere.mg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Gestionnaire Solo', 'gestion@lacuillere.mg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'gestionnaire'),
('Serveur Jean', 'jean@lacuillere.mg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilisateur');

INSERT INTO customers (name, phone, email) VALUES
('Rakoto Jean', '034 12 345 67', 'rakoto@example.mg'),
('Rabe Marie', '033 98 765 43', 'rabe.marie@example.mg'),
('Randria Paul', '032 11 222 33', 'paul.randria@example.mg');

INSERT INTO categories (name) VALUES
('Entrées'),
('Plats'),
('Boissons'),
('Desserts');

INSERT INTO products (category_id, name, price, stock) VALUES
(1, 'Salade composée', 8000, 20),
(2, 'Ravitoto sy henakisoa', 15000, 15),
(2, 'Poulet rôti frites', 18000, 12),
(3, 'Jus naturel de mangue', 5000, 30),
(4, 'Salade de fruits', 6000, 18);

INSERT INTO orders (customer_id, user_id, status, total) VALUES
(1, 3, 'validated', 28000);

INSERT INTO order_lines (order_id, product_id, quantity, unit_price) VALUES
(1, 2, 1, 15000),
(1, 3, 1, 18000);