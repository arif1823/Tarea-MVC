CREATE DATABASE tienda;
USE tienda;

CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO productos (nombre, descripcion, precio, stock) VALUES
('Laptop', 'Laptop gamer', 1200.00, 10),
('Mouse', 'Mouse inalámbrico', 25.50, 50),
('Teclado', 'Teclado mecánico', 80.00, 30),
('Monitor', 'Monitor 24 pulgadas', 200.00, 15),
('Audífonos', 'Audífonos bluetooth', 60.00, 40);
