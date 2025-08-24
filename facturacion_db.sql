
-- 1. Tabla de Categorías de Productos
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) UNIQUE NOT NULL,
    descripcion TEXT
) ENGINE=InnoDB;

-- 2. Tabla de Clientes
CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(50),
    email VARCHAR(255)
) ENGINE=InnoDB;

-- 3. Tabla de Suplidores (Proveedores)
CREATE TABLE suplidores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company VARCHAR(255) NOT NULL,
    contact VARCHAR(255),
    phone VARCHAR(50)
) ENGINE=InnoDB;

-- 4. Tabla de Usuarios del Sistema
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    role VARCHAR(20) NOT NULL CHECK (role IN ('admin', 'vendedor')),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reset_token VARCHAR(255) NULL,
    reset_token_expires DATETIME NULL,
    email VARCHAR(255) NULL
) ENGINE=InnoDB;

-- 5. Tabla de Productos
CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    categoria_id INT NULL,
    imagen_url TEXT NULL,
    CONSTRAINT fk_categoria FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 6. Tabla de Compras a Suplidores
CREATE TABLE compras (
    id INT AUTO_INCREMENT PRIMARY KEY,
    suplidor_id INT,
    fecha DATE NOT NULL,
    referencia_factura VARCHAR(100),
    total DECIMAL(12, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (suplidor_id) REFERENCES suplidores(id)
) ENGINE=InnoDB;

-- 7. Tabla de Items de Compras
CREATE TABLE compra_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    compra_id INT NOT NULL,
    producto_id INT,
    quantity INT NOT NULL,
    costo_unitario DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(12, 2) NOT NULL,
    FOREIGN KEY (compra_id) REFERENCES compras(id) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES productos(id)
) ENGINE=InnoDB;

-- 8. Tabla de Facturas de Venta
CREATE TABLE facturas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT,
    fecha DATE NOT NULL,
    subtotal DECIMAL(12, 2) NOT NULL,
    tax DECIMAL(12, 2) NOT NULL,
    total DECIMAL(12, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id)
) ENGINE=InnoDB;

-- 9. Tabla de Items de Facturas de Venta
CREATE TABLE factura_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    factura_id INT NOT NULL,
    producto_id INT,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    total DECIMAL(12, 2) NOT NULL,
    FOREIGN KEY (factura_id) REFERENCES facturas(id) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES productos(id)
) ENGINE=InnoDB;

-- 10. Tabla para rastrear IMEIs individuales
CREATE TABLE producto_imeis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto_id INT NOT NULL,
    compra_id INT,
    factura_id INT,
    imei VARCHAR(25) UNIQUE NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'disponible', -- Valores: disponible, vendido
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE,
    FOREIGN KEY (compra_id) REFERENCES compras(id) ON DELETE SET NULL,
    FOREIGN KEY (factura_id) REFERENCES facturas(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 11. Tabla para la Configuración General de la Empresa
CREATE TABLE empresa_config (
    id INT PRIMARY KEY DEFAULT 1,
    nombre_empresa VARCHAR(255),
    direccion TEXT,
    telefono VARCHAR(50),
    email VARCHAR(255),
    rnc VARCHAR(50),
    logo_url TEXT NULL,
    CONSTRAINT single_row_check CHECK (id = 1)
) ENGINE=InnoDB;

-- 12. Tabla para almacenar los tokens de seguridad de la API
CREATE TABLE api_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token VARCHAR(255) UNIQUE NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- --- INSERCIONES INICIALES ---

-- Insertar la fila de configuración por defecto (vacía)
INSERT INTO empresa_config (id) VALUES (1);

-- Insertar un usuario administrador por defecto
-- Usuario: admin
-- Contraseña: admin123
INSERT INTO usuarios (username, password_hash, full_name, role) VALUES 
('admin', '$2y$10$zfesyyxDDVHNWXSO/LcSwO2.G2L1MTcrZOFpNeIcwsv2TwVM537VO', 'Administrador Principal', 'admin');
-- Nota: El hash es un ejemplo, la API lo generará correctamente.

-- Insertar algunas categorías de ejemplo
INSERT INTO categorias (nombre, descripcion) VALUES ('Telefono', 'Dispositivos móviles smartphone');
INSERT INTO categorias (nombre, descripcion) VALUES ('Accesorio', 'Cargadores, audífonos, forros, etc.');

-- Mensaje de finalización
-- -----------------------------------------
-- Base de datos creada exitosamente.
-- Usuario por defecto: admin
-- Contraseña por defecto: 1234
-- -----------------------------------------

ALTER TABLE empresa_config
ADD COLUMN IF NOT EXISTS comentario_factura TEXT NULL;