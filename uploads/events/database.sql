-- Database: luxe_bar_grill
-- Create the database
CREATE DATABASE IF NOT EXISTS luxe_bar_grill;
USE luxe_bar_grill;

-- Table: admins
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: events
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    location VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table: menu_items
CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category ENUM('drinks', 'appetizers', 'mains', 'snacks') NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    description TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table: contact_messages
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('unread', 'read') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user (password: admin123)
-- Note: In production, use password_hash() function
INSERT INTO admins (username, password, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@luxebarandgrill.com');

-- Sample menu items
INSERT INTO menu_items (name, category, price, description) VALUES
('Mojito Classic', 'drinks', 12.99, 'Fresh mint, lime, white rum, soda water, and a touch of sugar'),
('Grilled Ribeye Steak', 'mains', 34.99, 'Premium 12oz ribeye grilled to perfection, served with seasonal vegetables'),
('Buffalo Wings', 'appetizers', 14.99, 'Crispy chicken wings tossed in our signature buffalo sauce'),
('Chocolate Lava Cake', 'desserts', 8.99, 'Warm chocolate cake with a molten center, served with vanilla ice cream'),
('Craft Beer Selection', 'drinks', 7.99, 'Rotating selection of local and imported craft beers'),
('Caesar Salad', 'appetizers', 9.99, 'Fresh romaine, parmesan, croutons, and house-made Caesar dressing');

-- Sample events
INSERT INTO events (title, event_date, event_time, location, description, image_path) VALUES
('Live Jazz Night', '2026-02-15', '20:00:00', 'Main Lounge', 'Enjoy smooth jazz with our resident band every Friday night', 'uploads/events/default-jazz.jpg'),
('Sunday BBQ Special', '2026-02-01', '12:00:00', 'Outdoor Patio', 'All-you-can-eat BBQ buffet with live entertainment', 'uploads/events/default-bbq.jpg');