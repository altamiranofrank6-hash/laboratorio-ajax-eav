CREATE DATABASE IF NOT EXISTS laboratorio_ajax_eav CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE laboratorio_ajax_eav;

CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
);

CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    id_categoria INT NOT NULL,
    FOREIGN KEY (id_categoria) REFERENCES categorias(id)
);

CREATE TABLE atributos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
);

CREATE TABLE valores_productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_producto INT NOT NULL,
    id_atributo INT NOT NULL,
    valor VARCHAR(150) NOT NULL,
    FOREIGN KEY (id_producto) REFERENCES productos(id),
    FOREIGN KEY (id_atributo) REFERENCES atributos(id),
    UNIQUE KEY producto_atributo (id_producto, id_atributo),
    KEY indice_atributo_valor (id_atributo, valor)
);

INSERT INTO categorias (id, nombre) VALUES
    (1, 'Ropa de Hombre'),
    (2, 'Teléfonos'),
    (3, 'Zapatillas'),
    (4, 'Computadoras'),
    (5, 'Televisores'),
    (6, 'Accesorios'),
    (7, 'Lavadoras');

INSERT INTO atributos (id, nombre) VALUES
    (1, 'Marca'),
    (2, 'Color'),
    (3, 'Talla'),
    (4, 'Año'),
    (5, 'Sist. Operativo'),
    (6, 'Almacenamiento'),
    (7, 'Memoria RAM'),
    (8, 'Material'),
    (9, 'Tamaño de pantalla'),
    (10, 'Capacidad'),
    (11, 'Tipo');

INSERT INTO productos (id, nombre, id_categoria) VALUES
    (1, 'Polo Casual',1),
    (2, 'Smartphone X1',2),
    (3, 'Camisa Formal',1),
    (4, 'Pantalón Jeans',1),
    (5, 'Smartphone Galaxy',2),
    (6, 'Smartphone Redmi',2),
    (7, 'Zapatillas deportivas',3),
    (8, 'Zapatillas urbanas',3),
    (9, 'Laptop de trabajo',4),
    (10, 'Televisor inteligente',5),
    (11, 'Audífonos inalámbricos',6),
    (12, 'Lavadora automática',7);

INSERT INTO valores_productos (id_producto, id_atributo, valor) VALUES
    (1, 1, 'Lacoste'),
    (1, 2, 'Rojo'),
    (1, 3, 'L'),
    (2, 1, 'Samsung'),
    (2, 4, '2025'),
    (2, 5, 'Android 15'),
    (2, 6, '256GB'),
    (2, 2, 'Azul'),
    (3, 1, 'Lacoste'),
    (3, 2, 'Blanco'),
    (3, 3, 'M'),
    (3, 8, 'Algodón'),
    (4, 1, 'Levi''s'),
    (4, 2, 'Azul'),
    (4, 3, '32'),
    (4, 8, 'Denim'),
    (5, 1, 'Samsung'),
    (5, 2, 'Negro'),
    (5, 5, 'Android 15'),
    (5, 6, '128GB'),
    (5, 7, '8 GB'),
    (6, 1, 'Xiaomi'),
    (6, 2, 'Azul'),
    (6, 5, 'Android 14'),
    (6, 6, '256GB'),
    (6, 7, '8 GB'),
    (7, 1, 'Adidas'),
    (7, 2, 'Negro'),
    (7, 3, '40'),
    (7, 8, 'Textil'),
    (8, 1, 'Nike'),
    (8, 2, 'Blanco'),
    (8, 3, '41'),
    (8, 8, 'Cuero'),
    (9, 1, 'Lenovo'),
    (9, 5, 'Windows 11'),
    (9, 6, '512GB'),
    (9, 7, '16 GB'),
    (10, 1, 'Samsung'),
    (10, 9, '55 pulgadas'),
    (10, 4, '2025'),
    (11, 1, 'Sony'),
    (11, 2, 'Negro'),
    (11, 11, 'Inalámbrico'),
    (12, 1, 'LG'),
    (12, 10, '18 kg'),
    (12, 11, 'Carga frontal');
