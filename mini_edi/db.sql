CREATE DATABASE IF NOT EXISTS mini_edi
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE mini_edi;

CREATE TABLE usuarios (
  id_usuario INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  usuario VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  rol ENUM('admin','operador') DEFAULT 'admin'
);

INSERT INTO usuarios (nombre, usuario, password, rol)
VALUES ('Administrador', 'admin', '1234', 'admin');


CREATE TABLE empresas (
  id_empresa INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(150) NOT NULL,
  tipo ENUM('cliente','proveedor') NOT NULL
);


CREATE TABLE productos (
  id_producto INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(150) NOT NULL,
  sku VARCHAR(50),
  unidad VARCHAR(20),
  precio DECIMAL(10,2) DEFAULT 0
);


CREATE TABLE pedidos (
  id_pedido INT AUTO_INCREMENT PRIMARY KEY,
  id_empresa_cliente INT NOT NULL,
  id_empresa_proveedor INT NOT NULL,
  fecha_pedido DATE NOT NULL,
  estatus ENUM('SOLICITADO','CONFIRMADO','ENVIADO','RECIBIDO') DEFAULT 'SOLICITADO',
  FOREIGN KEY (id_empresa_cliente) REFERENCES empresas(id_empresa),
  FOREIGN KEY (id_empresa_proveedor) REFERENCES empresas(id_empresa)
);


CREATE TABLE detalle_pedido (
  id_detalle INT AUTO_INCREMENT PRIMARY KEY,
  id_pedido INT NOT NULL,
  id_producto INT NOT NULL,
  cantidad INT NOT NULL,
  FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido) ON DELETE CASCADE,
  FOREIGN KEY (id_producto) REFERENCES productos(id_producto)
);


CREATE TABLE envios (
  id_envio INT AUTO_INCREMENT PRIMARY KEY,
  id_pedido INT NOT NULL,
  fecha_envio DATE NOT NULL,
  fecha_estimada_entrega DATE,
  transportista VARCHAR(100),
  estatus_envio ENUM('EN_TRANSITO','ENTREGADO','RETRASADO') DEFAULT 'EN_TRANSITO',
  FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido) ON DELETE CASCADE
);
