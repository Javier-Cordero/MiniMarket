DROP DATABASE IF EXISTS minimarket_db;
CREATE DATABASE minimarket_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE minimarket_db;

CREATE TABLE rol (
  id_rol INT NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(50) NOT NULL,
  descripcion VARCHAR(255) NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_rol),
  UNIQUE KEY uq_rol_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE usuario (
  id_usuario INT NOT NULL AUTO_INCREMENT,
  id_rol INT NOT NULL,
  nombre VARCHAR(100) NOT NULL,
  apellido VARCHAR(100) NULL,
  nombre_usuario VARCHAR(50) NOT NULL,
  correo VARCHAR(150) NULL,
  telefono VARCHAR(30) NULL,
  password_hash VARCHAR(255) NOT NULL,
  requiere_2fa TINYINT(1) NOT NULL DEFAULT 0,
  intentos_fallidos INT NOT NULL DEFAULT 0,
  bloqueado_hasta DATETIME NULL,
  ultimo_acceso DATETIME NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id_usuario),
  UNIQUE KEY uq_usuario_nombre (nombre_usuario),
  UNIQUE KEY uq_usuario_correo (correo),
  KEY idx_usuario_rol (id_rol),
  CONSTRAINT fk_usuario_rol FOREIGN KEY (id_rol) REFERENCES rol (id_rol)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE acceso (
  id_acceso BIGINT NOT NULL AUTO_INCREMENT,
  id_usuario INT NOT NULL,
  fecha_hora DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  ip VARCHAR(45) NULL,
  dispositivo VARCHAR(150) NULL,
  ubicacion VARCHAR(150) NULL,
  desde_fuera TINYINT(1) NOT NULL DEFAULT 0,
  segundo_factor TINYINT(1) NOT NULL DEFAULT 0,
  resultado ENUM('EXITOSO','FALLIDO','BLOQUEADO','CERRADO') NOT NULL DEFAULT 'EXITOSO',
  detalle VARCHAR(255) NULL,
  PRIMARY KEY (id_acceso),
  KEY idx_acceso_usuario (id_usuario),
  KEY idx_acceso_fecha (fecha_hora),
  CONSTRAINT fk_acceso_usuario FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE auditoria (
  id_auditoria BIGINT NOT NULL AUTO_INCREMENT,
  id_usuario INT NULL,
  tabla_afectada VARCHAR(60) NOT NULL,
  id_registro VARCHAR(60) NULL,
  accion VARCHAR(40) NOT NULL,
  descripcion TEXT NULL,
  datos_anteriores LONGTEXT NULL,
  datos_nuevos LONGTEXT NULL,
  ip VARCHAR(45) NULL,
  dispositivo VARCHAR(150) NULL,
  fecha_hora DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_auditoria),
  KEY idx_auditoria_usuario (id_usuario),
  KEY idx_auditoria_tabla (tabla_afectada),
  KEY idx_auditoria_fecha (fecha_hora),
  CONSTRAINT fk_auditoria_usuario FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE respaldo (
  id_respaldo INT NOT NULL AUTO_INCREMENT,
  id_usuario INT NOT NULL,
  fecha_hora DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  tipo ENUM('AUTOMATICO','MANUAL') NOT NULL DEFAULT 'MANUAL',
  ruta_archivo VARCHAR(500) NOT NULL,
  tamano_bytes BIGINT NULL,
  estado ENUM('COMPLETADO','FALLIDO','EN_PROCESO') NOT NULL DEFAULT 'EN_PROCESO',
  observacion VARCHAR(255) NULL,
  PRIMARY KEY (id_respaldo),
  KEY idx_respaldo_usuario (id_usuario),
  CONSTRAINT fk_respaldo_usuario FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categoria (
  id_categoria INT NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(100) NOT NULL,
  descripcion VARCHAR(255) NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_categoria),
  UNIQUE KEY uq_categoria_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE marca (
  id_marca INT NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(100) NOT NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_marca),
  UNIQUE KEY uq_marca_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE unidad_medida (
  id_unidad INT NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(50) NOT NULL,
  abreviatura VARCHAR(10) NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_unidad),
  UNIQUE KEY uq_unidad_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE producto (
  id_producto INT NOT NULL AUTO_INCREMENT,
  id_categoria INT NOT NULL,
  id_marca INT NULL,
  id_unidad INT NOT NULL,
  codigo VARCHAR(50) NOT NULL,
  codigo_barras VARCHAR(50) NULL,
  nombre VARCHAR(150) NOT NULL,
  descripcion VARCHAR(255) NULL,
  precio_compra DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  precio_venta DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  stock_almacen DECIMAL(12,3) NOT NULL DEFAULT 0.000,
  stock_estante DECIMAL(12,3) NOT NULL DEFAULT 0.000,
  stock_minimo DECIMAL(12,3) NOT NULL DEFAULT 0.000,
  dias_aviso_vencimiento INT NOT NULL DEFAULT 30,
  perecedero TINYINT(1) NOT NULL DEFAULT 0,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id_producto),
  UNIQUE KEY uq_producto_codigo (codigo),
  UNIQUE KEY uq_producto_barras (codigo_barras),
  KEY idx_producto_nombre (nombre),
  KEY idx_producto_categoria (id_categoria),
  KEY idx_producto_marca (id_marca),
  KEY idx_producto_unidad (id_unidad),
  CONSTRAINT fk_producto_categoria FOREIGN KEY (id_categoria) REFERENCES categoria (id_categoria)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_producto_marca FOREIGN KEY (id_marca) REFERENCES marca (id_marca)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_producto_unidad FOREIGN KEY (id_unidad) REFERENCES unidad_medida (id_unidad)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_producto_stock_almacen CHECK (stock_almacen >= 0),
  CONSTRAINT chk_producto_stock_estante CHECK (stock_estante >= 0),
  CONSTRAINT chk_producto_stock_minimo CHECK (stock_minimo >= 0),
  CONSTRAINT chk_producto_precios CHECK (precio_compra >= 0 AND precio_venta >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE historial_precio (
  id_historial BIGINT NOT NULL AUTO_INCREMENT,
  id_producto INT NOT NULL,
  id_usuario INT NULL,
  precio_compra_anterior DECIMAL(12,2) NOT NULL,
  precio_venta_anterior DECIMAL(12,2) NOT NULL,
  precio_compra_nuevo DECIMAL(12,2) NOT NULL,
  precio_venta_nuevo DECIMAL(12,2) NOT NULL,
  motivo VARCHAR(255) NULL,
  fecha_hora DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_historial),
  KEY idx_historial_producto (id_producto),
  KEY idx_historial_usuario (id_usuario),
  KEY idx_historial_fecha (fecha_hora),
  CONSTRAINT fk_historial_producto FOREIGN KEY (id_producto) REFERENCES producto (id_producto)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_historial_usuario FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE promocion (
  id_promocion INT NOT NULL AUTO_INCREMENT,
  id_usuario INT NOT NULL,
  nombre VARCHAR(100) NOT NULL,
  tipo_descuento ENUM('PORCENTAJE','MONTO') NOT NULL,
  valor DECIMAL(12,2) NOT NULL,
  fecha_inicio DATE NOT NULL,
  fecha_fin DATE NOT NULL,
  condiciones VARCHAR(255) NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_promocion),
  KEY idx_promocion_usuario (id_usuario),
  KEY idx_promocion_fechas (fecha_inicio, fecha_fin),
  CONSTRAINT fk_promocion_usuario FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_promocion_fechas CHECK (fecha_fin >= fecha_inicio),
  CONSTRAINT chk_promocion_valor CHECK (valor > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE promocion_producto (
  id_promocion INT NOT NULL,
  id_producto INT NOT NULL,
  PRIMARY KEY (id_promocion, id_producto),
  KEY idx_promoprod_producto (id_producto),
  CONSTRAINT fk_promoprod_promocion FOREIGN KEY (id_promocion) REFERENCES promocion (id_promocion)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_promoprod_producto FOREIGN KEY (id_producto) REFERENCES producto (id_producto)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE proveedor (
  id_proveedor INT NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(150) NOT NULL,
  documento VARCHAR(50) NOT NULL,
  telefono VARCHAR(30) NULL,
  correo VARCHAR(150) NULL,
  direccion VARCHAR(255) NULL,
  contacto VARCHAR(150) NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_proveedor),
  UNIQUE KEY uq_proveedor_documento (documento)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE proveedor_producto (
  id_proveedor INT NOT NULL,
  id_producto INT NOT NULL,
  codigo_proveedor VARCHAR(50) NULL,
  precio_compra DECIMAL(12,2) NULL,
  PRIMARY KEY (id_proveedor, id_producto),
  KEY idx_provprod_producto (id_producto),
  CONSTRAINT fk_provprod_proveedor FOREIGN KEY (id_proveedor) REFERENCES proveedor (id_proveedor)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_provprod_producto FOREIGN KEY (id_producto) REFERENCES producto (id_producto)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE orden_compra (
  id_orden_compra INT NOT NULL AUTO_INCREMENT,
  id_proveedor INT NOT NULL,
  id_usuario INT NOT NULL,
  numero VARCHAR(30) NOT NULL,
  fecha_emision DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  fecha_estimada DATE NULL,
  estado ENUM('PENDIENTE','ENVIADA','PARCIAL','RECIBIDA','ANULADA') NOT NULL DEFAULT 'PENDIENTE',
  total DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  observacion VARCHAR(255) NULL,
  motivo_anulacion VARCHAR(255) NULL,
  PRIMARY KEY (id_orden_compra),
  UNIQUE KEY uq_orden_numero (numero),
  KEY idx_orden_proveedor (id_proveedor),
  KEY idx_orden_usuario (id_usuario),
  KEY idx_orden_estado (estado),
  CONSTRAINT fk_orden_proveedor FOREIGN KEY (id_proveedor) REFERENCES proveedor (id_proveedor)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_orden_usuario FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE detalle_orden_compra (
  id_detalle_oc INT NOT NULL AUTO_INCREMENT,
  id_orden_compra INT NOT NULL,
  id_producto INT NOT NULL,
  cantidad DECIMAL(12,3) NOT NULL,
  precio_unitario DECIMAL(12,2) NOT NULL,
  cantidad_recibida DECIMAL(12,3) NOT NULL DEFAULT 0.000,
  subtotal DECIMAL(12,2) AS (ROUND(cantidad * precio_unitario, 2)) STORED,
  PRIMARY KEY (id_detalle_oc),
  UNIQUE KEY uq_detalle_oc (id_orden_compra, id_producto),
  KEY idx_detalle_oc_producto (id_producto),
  CONSTRAINT fk_detalle_oc_orden FOREIGN KEY (id_orden_compra) REFERENCES orden_compra (id_orden_compra)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_detalle_oc_producto FOREIGN KEY (id_producto) REFERENCES producto (id_producto)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_detalle_oc_cantidad CHECK (cantidad > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE recepcion (
  id_recepcion INT NOT NULL AUTO_INCREMENT,
  id_orden_compra INT NULL,
  id_proveedor INT NOT NULL,
  id_usuario INT NOT NULL,
  numero VARCHAR(30) NOT NULL,
  fecha_hora DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  estado ENUM('COMPLETA','PARCIAL') NOT NULL DEFAULT 'COMPLETA',
  total DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  observacion VARCHAR(255) NULL,
  PRIMARY KEY (id_recepcion),
  UNIQUE KEY uq_recepcion_numero (numero),
  KEY idx_recepcion_orden (id_orden_compra),
  KEY idx_recepcion_proveedor (id_proveedor),
  KEY idx_recepcion_usuario (id_usuario),
  CONSTRAINT fk_recepcion_orden FOREIGN KEY (id_orden_compra) REFERENCES orden_compra (id_orden_compra)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_recepcion_proveedor FOREIGN KEY (id_proveedor) REFERENCES proveedor (id_proveedor)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_recepcion_usuario FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE detalle_recepcion (
  id_detalle_recepcion INT NOT NULL AUTO_INCREMENT,
  id_recepcion INT NOT NULL,
  id_producto INT NOT NULL,
  cantidad_recibida DECIMAL(12,3) NOT NULL,
  precio_unitario DECIMAL(12,2) NOT NULL,
  numero_lote VARCHAR(50) NULL,
  fecha_vencimiento DATE NULL,
  subtotal DECIMAL(12,2) AS (ROUND(cantidad_recibida * precio_unitario, 2)) STORED,
  PRIMARY KEY (id_detalle_recepcion),
  KEY idx_detalle_recepcion_recepcion (id_recepcion),
  KEY idx_detalle_recepcion_producto (id_producto),
  CONSTRAINT fk_detalle_recepcion_recepcion FOREIGN KEY (id_recepcion) REFERENCES recepcion (id_recepcion)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_detalle_recepcion_producto FOREIGN KEY (id_producto) REFERENCES producto (id_producto)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_detalle_recepcion_cantidad CHECK (cantidad_recibida > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE lote (
  id_lote INT NOT NULL AUTO_INCREMENT,
  id_producto INT NOT NULL,
  id_recepcion INT NULL,
  numero_lote VARCHAR(50) NULL,
  fecha_ingreso DATE NOT NULL,
  fecha_vencimiento DATE NULL,
  cantidad_inicial DECIMAL(12,3) NOT NULL DEFAULT 0.000,
  cantidad_disponible DECIMAL(12,3) NOT NULL DEFAULT 0.000,
  costo_unitario DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  ubicacion ENUM('ALMACEN','ESTANTE') NOT NULL DEFAULT 'ALMACEN',
  activo TINYINT(1) NOT NULL DEFAULT 1,
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_lote),
  KEY idx_lote_producto (id_producto),
  KEY idx_lote_recepcion (id_recepcion),
  KEY idx_lote_vencimiento (fecha_vencimiento),
  CONSTRAINT fk_lote_producto FOREIGN KEY (id_producto) REFERENCES producto (id_producto)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_lote_recepcion FOREIGN KEY (id_recepcion) REFERENCES recepcion (id_recepcion)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_lote_cantidad CHECK (cantidad_disponible >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE movimiento_inventario (
  id_movimiento BIGINT NOT NULL AUTO_INCREMENT,
  id_producto INT NOT NULL,
  id_lote INT NULL,
  id_usuario INT NOT NULL,
  tipo ENUM('ENTRADA','SALIDA','AJUSTE','VENTA','REPOSICION','DEVOLUCION','BAJA','RECEPCION') NOT NULL,
  cantidad DECIMAL(12,3) NOT NULL,
  ubicacion ENUM('ALMACEN','ESTANTE') NULL,
  stock_anterior DECIMAL(12,3) NOT NULL,
  stock_nuevo DECIMAL(12,3) NOT NULL,
  motivo VARCHAR(255) NULL,
  referencia_tipo VARCHAR(40) NULL,
  id_referencia BIGINT NULL,
  fecha_hora DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_movimiento),
  KEY idx_movimiento_producto (id_producto),
  KEY idx_movimiento_lote (id_lote),
  KEY idx_movimiento_usuario (id_usuario),
  KEY idx_movimiento_fecha (fecha_hora),
  KEY idx_movimiento_tipo (tipo),
  CONSTRAINT fk_movimiento_producto FOREIGN KEY (id_producto) REFERENCES producto (id_producto)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_movimiento_lote FOREIGN KEY (id_lote) REFERENCES lote (id_lote)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_movimiento_usuario FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_movimiento_cantidad CHECK (cantidad <> 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE baja_producto (
  id_baja INT NOT NULL AUTO_INCREMENT,
  id_producto INT NOT NULL,
  id_lote INT NULL,
  id_usuario INT NOT NULL,
  cantidad DECIMAL(12,3) NOT NULL,
  motivo ENUM('VENCIDO','DANADO','OTRO') NOT NULL,
  ubicacion ENUM('ALMACEN','ESTANTE') NOT NULL DEFAULT 'ALMACEN',
  costo_unitario DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  costo_total DECIMAL(12,2) AS (ROUND(cantidad * costo_unitario, 2)) STORED,
  observacion VARCHAR(255) NULL,
  fecha_hora DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_baja),
  KEY idx_baja_producto (id_producto),
  KEY idx_baja_lote (id_lote),
  KEY idx_baja_usuario (id_usuario),
  KEY idx_baja_fecha (fecha_hora),
  CONSTRAINT fk_baja_producto FOREIGN KEY (id_producto) REFERENCES producto (id_producto)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_baja_lote FOREIGN KEY (id_lote) REFERENCES lote (id_lote)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_baja_usuario FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_baja_cantidad CHECK (cantidad > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE caja (
  id_caja INT NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(50) NOT NULL,
  ubicacion VARCHAR(100) NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_caja)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE turno_caja (
  id_turno INT NOT NULL AUTO_INCREMENT,
  id_caja INT NOT NULL,
  id_usuario INT NOT NULL,
  fecha_apertura DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  monto_inicial DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  fecha_cierre DATETIME NULL,
  monto_declarado DECIMAL(12,2) NULL,
  observacion VARCHAR(255) NULL,
  estado ENUM('ABIERTA','CERRADA') NOT NULL DEFAULT 'ABIERTA',
  PRIMARY KEY (id_turno),
  KEY idx_turno_caja (id_caja),
  KEY idx_turno_usuario (id_usuario),
  KEY idx_turno_estado (estado),
  CONSTRAINT fk_turno_caja FOREIGN KEY (id_caja) REFERENCES caja (id_caja)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_turno_usuario FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_turno_monto_inicial CHECK (monto_inicial >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE medio_pago (
  id_medio_pago INT NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(50) NOT NULL,
  codigo VARCHAR(20) NOT NULL,
  requiere_referencia TINYINT(1) NOT NULL DEFAULT 0,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id_medio_pago),
  UNIQUE KEY uq_medio_pago_nombre (nombre),
  UNIQUE KEY uq_medio_pago_codigo (codigo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE cuenta_qr (
  id_cuenta_qr INT NOT NULL AUTO_INCREMENT,
  id_medio_pago INT NOT NULL,
  banco VARCHAR(100) NOT NULL,
  numero_cuenta VARCHAR(100) NOT NULL,
  titular VARCHAR(150) NULL,
  credenciales_cifradas TEXT NULL,
  habilitado TINYINT(1) NOT NULL DEFAULT 0,
  id_usuario INT NULL,
  fecha_configuracion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id_cuenta_qr),
  KEY idx_cuenta_qr_medio (id_medio_pago),
  KEY idx_cuenta_qr_usuario (id_usuario),
  CONSTRAINT fk_cuenta_qr_medio FOREIGN KEY (id_medio_pago) REFERENCES medio_pago (id_medio_pago)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_cuenta_qr_usuario FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE cliente (
  id_cliente INT NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(150) NOT NULL,
  documento VARCHAR(50) NULL,
  telefono VARCHAR(30) NULL,
  correo VARCHAR(150) NULL,
  direccion VARCHAR(255) NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id_cliente),
  UNIQUE KEY uq_cliente_documento (documento)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE venta (
  id_venta INT NOT NULL AUTO_INCREMENT,
  id_turno INT NOT NULL,
  id_usuario INT NOT NULL,
  id_cliente INT NULL,
  numero_comprobante VARCHAR(30) NOT NULL,
  fecha_hora DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  subtotal DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  descuento DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  total DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  estado ENUM('PENDIENTE','CONFIRMADA','CANCELADA','OBSERVADA') NOT NULL DEFAULT 'PENDIENTE',
  tipo_confirmacion ENUM('AUTOMATICA','MANUAL') NULL,
  motivo_cancelacion VARCHAR(255) NULL,
  observacion VARCHAR(255) NULL,
  PRIMARY KEY (id_venta),
  UNIQUE KEY uq_venta_comprobante (numero_comprobante),
  KEY idx_venta_turno (id_turno),
  KEY idx_venta_usuario (id_usuario),
  KEY idx_venta_cliente (id_cliente),
  KEY idx_venta_fecha (fecha_hora),
  KEY idx_venta_estado (estado),
  CONSTRAINT fk_venta_turno FOREIGN KEY (id_turno) REFERENCES turno_caja (id_turno)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_venta_usuario FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_venta_cliente FOREIGN KEY (id_cliente) REFERENCES cliente (id_cliente)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT chk_venta_total CHECK (total >= 0),
  CONSTRAINT chk_venta_descuento CHECK (descuento >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE detalle_venta (
  id_detalle_venta BIGINT NOT NULL AUTO_INCREMENT,
  id_venta INT NOT NULL,
  id_producto INT NOT NULL,
  id_lote INT NULL,
  cantidad DECIMAL(12,3) NOT NULL,
  precio_unitario DECIMAL(12,2) NOT NULL,
  descuento DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  subtotal DECIMAL(12,2) AS (ROUND((cantidad * precio_unitario) - descuento, 2)) STORED,
  PRIMARY KEY (id_detalle_venta),
  KEY idx_detalle_venta_venta (id_venta),
  KEY idx_detalle_venta_producto (id_producto),
  KEY idx_detalle_venta_lote (id_lote),
  CONSTRAINT fk_detalle_venta_venta FOREIGN KEY (id_venta) REFERENCES venta (id_venta)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_detalle_venta_producto FOREIGN KEY (id_producto) REFERENCES producto (id_producto)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_detalle_venta_lote FOREIGN KEY (id_lote) REFERENCES lote (id_lote)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_detalle_venta_cantidad CHECK (cantidad > 0),
  CONSTRAINT chk_detalle_venta_precio CHECK (precio_unitario >= 0),
  CONSTRAINT chk_detalle_venta_descuento CHECK (descuento >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pago_venta (
  id_pago_venta BIGINT NOT NULL AUTO_INCREMENT,
  id_venta INT NOT NULL,
  id_medio_pago INT NOT NULL,
  monto DECIMAL(12,2) NOT NULL,
  referencia VARCHAR(100) NULL,
  estado ENUM('PENDIENTE','CONFIRMADO','ANULADO') NOT NULL DEFAULT 'CONFIRMADO',
  fecha_hora DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_pago_venta),
  KEY idx_pago_venta_venta (id_venta),
  KEY idx_pago_venta_medio (id_medio_pago),
  CONSTRAINT fk_pago_venta_venta FOREIGN KEY (id_venta) REFERENCES venta (id_venta)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_pago_venta_medio FOREIGN KEY (id_medio_pago) REFERENCES medio_pago (id_medio_pago)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_pago_venta_monto CHECK (monto > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pago_qr (
  id_pago_qr BIGINT NOT NULL AUTO_INCREMENT,
  id_venta INT NOT NULL,
  id_cuenta_qr INT NOT NULL,
  codigo_qr VARCHAR(255) NULL,
  monto_esperado DECIMAL(12,2) NOT NULL,
  monto_pagado DECIMAL(12,2) NULL,
  estado ENUM('PENDIENTE','ACREDITADO','OBSERVADO','VENCIDO','ANULADO') NOT NULL DEFAULT 'PENDIENTE',
  tipo_confirmacion ENUM('AUTOMATICA','MANUAL') NULL,
  referencia_externa VARCHAR(100) NULL,
  fecha_generacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  fecha_vencimiento DATETIME NOT NULL,
  fecha_acreditacion DATETIME NULL,
  PRIMARY KEY (id_pago_qr),
  KEY idx_pago_qr_venta (id_venta),
  KEY idx_pago_qr_cuenta (id_cuenta_qr),
  KEY idx_pago_qr_estado (estado),
  CONSTRAINT fk_pago_qr_venta FOREIGN KEY (id_venta) REFERENCES venta (id_venta)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_pago_qr_cuenta FOREIGN KEY (id_cuenta_qr) REFERENCES cuenta_qr (id_cuenta_qr)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_pago_qr_monto CHECK (monto_esperado > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE devolucion (
  id_devolucion INT NOT NULL AUTO_INCREMENT,
  id_venta INT NOT NULL,
  id_turno INT NOT NULL,
  id_medio_pago INT NOT NULL,
  id_usuario INT NOT NULL,
  id_usuario_autoriza INT NOT NULL,
  numero VARCHAR(30) NOT NULL,
  fecha_hora DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  motivo VARCHAR(255) NOT NULL,
  monto DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  reposicion_stock TINYINT(1) NOT NULL DEFAULT 1,
  estado ENUM('REGISTRADA','ANULADA') NOT NULL DEFAULT 'REGISTRADA',
  PRIMARY KEY (id_devolucion),
  UNIQUE KEY uq_devolucion_numero (numero),
  KEY idx_devolucion_venta (id_venta),
  KEY idx_devolucion_turno (id_turno),
  KEY idx_devolucion_medio (id_medio_pago),
  KEY idx_devolucion_usuario (id_usuario),
  KEY idx_devolucion_autoriza (id_usuario_autoriza),
  CONSTRAINT fk_devolucion_venta FOREIGN KEY (id_venta) REFERENCES venta (id_venta)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_devolucion_turno FOREIGN KEY (id_turno) REFERENCES turno_caja (id_turno)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_devolucion_medio FOREIGN KEY (id_medio_pago) REFERENCES medio_pago (id_medio_pago)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_devolucion_usuario FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_devolucion_autoriza FOREIGN KEY (id_usuario_autoriza) REFERENCES usuario (id_usuario)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_devolucion_monto CHECK (monto >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE detalle_devolucion (
  id_detalle_devolucion BIGINT NOT NULL AUTO_INCREMENT,
  id_devolucion INT NOT NULL,
  id_producto INT NOT NULL,
  id_lote INT NULL,
  cantidad DECIMAL(12,3) NOT NULL,
  precio_unitario DECIMAL(12,2) NOT NULL,
  estado_producto ENUM('BUENO','DANADO','VENCIDO') NOT NULL DEFAULT 'BUENO',
  subtotal DECIMAL(12,2) AS (ROUND(cantidad * precio_unitario, 2)) STORED,
  PRIMARY KEY (id_detalle_devolucion),
  KEY idx_detalle_devolucion_devolucion (id_devolucion),
  KEY idx_detalle_devolucion_producto (id_producto),
  KEY idx_detalle_devolucion_lote (id_lote),
  CONSTRAINT fk_detalle_devolucion_devolucion FOREIGN KEY (id_devolucion) REFERENCES devolucion (id_devolucion)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_detalle_devolucion_producto FOREIGN KEY (id_producto) REFERENCES producto (id_producto)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_detalle_devolucion_lote FOREIGN KEY (id_lote) REFERENCES lote (id_lote)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_detalle_devolucion_cantidad CHECK (cantidad > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE VIEW v_inventario AS
SELECT
  p.id_producto,
  p.codigo,
  p.codigo_barras,
  p.nombre,
  c.nombre AS categoria,
  m.nombre AS marca,
  u.abreviatura AS unidad,
  p.precio_compra,
  p.precio_venta,
  p.stock_almacen,
  p.stock_estante,
  (p.stock_almacen + p.stock_estante) AS stock_total,
  p.stock_minimo,
  p.dias_aviso_vencimiento,
  p.perecedero,
  p.activo,
  CASE
    WHEN (p.stock_almacen + p.stock_estante) <= 0 THEN 'AGOTADO'
    WHEN (p.stock_almacen + p.stock_estante) <= p.stock_minimo THEN 'BAJO_MINIMO'
    ELSE 'DISPONIBLE'
  END AS estado_stock,
  ROUND((p.stock_almacen + p.stock_estante) * p.precio_compra, 2) AS valor_inventario
FROM producto p
JOIN categoria c ON c.id_categoria = p.id_categoria
LEFT JOIN marca m ON m.id_marca = p.id_marca
JOIN unidad_medida u ON u.id_unidad = p.id_unidad;

CREATE VIEW v_stock_bajo AS
SELECT *
FROM v_inventario
WHERE activo = 1
  AND estado_stock IN ('AGOTADO','BAJO_MINIMO');

CREATE VIEW v_productos_por_vencer AS
SELECT
  l.id_lote,
  p.id_producto,
  p.codigo,
  p.nombre,
  l.numero_lote,
  l.fecha_vencimiento,
  DATEDIFF(l.fecha_vencimiento, CURDATE()) AS dias_para_vencer,
  l.cantidad_disponible,
  p.dias_aviso_vencimiento,
  CASE
    WHEN l.fecha_vencimiento < CURDATE() THEN 'VENCIDO'
    WHEN DATEDIFF(l.fecha_vencimiento, CURDATE()) <= p.dias_aviso_vencimiento THEN 'POR_VENCER'
    ELSE 'VIGENTE'
  END AS estado_vencimiento
FROM lote l
JOIN producto p ON p.id_producto = l.id_producto
WHERE l.fecha_vencimiento IS NOT NULL
  AND l.cantidad_disponible > 0;

CREATE VIEW v_alertas_vencimiento AS
SELECT *
FROM v_productos_por_vencer
WHERE estado_vencimiento IN ('VENCIDO','POR_VENCER');

CREATE VIEW v_ventas_por_dia AS
SELECT
  DATE(v.fecha_hora) AS fecha,
  COUNT(*) AS num_ventas,
  SUM(v.subtotal) AS total_subtotal,
  SUM(v.descuento) AS total_descuento,
  SUM(v.total) AS total_vendido
FROM venta v
WHERE v.estado = 'CONFIRMADA'
GROUP BY DATE(v.fecha_hora);

CREATE VIEW v_ventas_por_medio_pago AS
SELECT
  DATE(v.fecha_hora) AS fecha,
  mp.nombre AS medio_pago,
  COUNT(DISTINCT v.id_venta) AS num_ventas,
  SUM(pv.monto) AS total
FROM pago_venta pv
JOIN venta v ON v.id_venta = pv.id_venta
JOIN medio_pago mp ON mp.id_medio_pago = pv.id_medio_pago
WHERE v.estado = 'CONFIRMADA'
  AND pv.estado = 'CONFIRMADO'
GROUP BY DATE(v.fecha_hora), mp.nombre;

CREATE VIEW v_productos_mas_vendidos AS
SELECT
  p.id_producto,
  p.codigo,
  p.nombre,
  c.nombre AS categoria,
  SUM(dv.cantidad) AS cantidad_vendida,
  SUM(dv.subtotal) AS total_vendido
FROM detalle_venta dv
JOIN venta v ON v.id_venta = dv.id_venta
JOIN producto p ON p.id_producto = dv.id_producto
JOIN categoria c ON c.id_categoria = p.id_categoria
WHERE v.estado = 'CONFIRMADA'
GROUP BY p.id_producto, p.codigo, p.nombre, c.nombre
ORDER BY cantidad_vendida DESC;

CREATE VIEW v_perdidas AS
SELECT
  b.id_baja,
  DATE(b.fecha_hora) AS fecha,
  p.id_producto,
  p.codigo,
  p.nombre,
  b.motivo,
  b.cantidad,
  b.costo_unitario,
  b.costo_total,
  u.nombre_usuario AS responsable
FROM baja_producto b
JOIN producto p ON p.id_producto = b.id_producto
JOIN usuario u ON u.id_usuario = b.id_usuario
ORDER BY b.fecha_hora DESC;

CREATE VIEW v_perdidas_resumen AS
SELECT
  DATE(b.fecha_hora) AS fecha,
  b.motivo,
  COUNT(*) AS num_bajas,
  SUM(b.cantidad) AS cantidad_total,
  SUM(b.costo_total) AS costo_total
FROM baja_producto b
GROUP BY DATE(b.fecha_hora), b.motivo;

CREATE VIEW v_conciliacion_qr AS
SELECT
  q.id_pago_qr,
  v.id_venta,
  v.numero_comprobante,
  cu.banco,
  cu.numero_cuenta,
  q.fecha_generacion,
  q.fecha_acreditacion,
  q.monto_esperado,
  q.monto_pagado,
  q.estado,
  q.referencia_externa,
  CASE
    WHEN q.estado = 'ACREDITADO' AND (q.monto_pagado IS NULL OR q.monto_pagado <> q.monto_esperado) THEN 'DIFERENCIA'
    WHEN q.estado = 'ACREDITADO' THEN 'CONCILIADO'
    ELSE 'PENDIENTE'
  END AS conciliacion
FROM pago_qr q
JOIN venta v ON v.id_venta = q.id_venta
JOIN cuenta_qr cu ON cu.id_cuenta_qr = q.id_cuenta_qr;

CREATE VIEW v_totales_medio_pago_turno AS
SELECT
  v.id_turno,
  mp.nombre AS medio_pago,
  COUNT(DISTINCT v.id_venta) AS num_ventas,
  SUM(pv.monto) AS total
FROM pago_venta pv
JOIN venta v ON v.id_venta = pv.id_venta
JOIN medio_pago mp ON mp.id_medio_pago = pv.id_medio_pago
WHERE v.estado = 'CONFIRMADA'
  AND pv.estado = 'CONFIRMADO'
GROUP BY v.id_turno, mp.nombre;

CREATE VIEW v_cierre_caja AS
SELECT
  t.id_turno,
  t.id_caja,
  ca.nombre AS caja,
  t.id_usuario,
  u.nombre_usuario AS cajero,
  t.fecha_apertura,
  t.fecha_cierre,
  t.estado,
  t.monto_inicial,
  COALESCE(ve.total, 0) AS ventas_efectivo,
  COALESCE(de_ef.total, 0) AS devoluciones_efectivo,
  ROUND(t.monto_inicial + COALESCE(ve.total, 0) - COALESCE(de_ef.total, 0), 2) AS monto_esperado,
  t.monto_declarado,
  ROUND(COALESCE(t.monto_declarado, 0) - (t.monto_inicial + COALESCE(ve.total, 0) - COALESCE(de_ef.total, 0)), 2) AS diferencia,
  t.observacion
FROM turno_caja t
JOIN caja ca ON ca.id_caja = t.id_caja
JOIN usuario u ON u.id_usuario = t.id_usuario
LEFT JOIN (
  SELECT v.id_turno, SUM(pv.monto) AS total
  FROM pago_venta pv
  JOIN venta v ON v.id_venta = pv.id_venta
  JOIN medio_pago mp ON mp.id_medio_pago = pv.id_medio_pago
  WHERE mp.codigo = 'EFECTIVO'
    AND v.estado = 'CONFIRMADA'
    AND pv.estado = 'CONFIRMADO'
  GROUP BY v.id_turno
) ve ON ve.id_turno = t.id_turno
LEFT JOIN (
  SELECT d.id_turno, SUM(d.monto) AS total
  FROM devolucion d
  JOIN medio_pago mp ON mp.id_medio_pago = d.id_medio_pago
  WHERE mp.codigo = 'EFECTIVO'
    AND d.estado = 'REGISTRADA'
  GROUP BY d.id_turno
) de_ef ON de_ef.id_turno = t.id_turno;

DELIMITER $$

CREATE TRIGGER trg_producto_historial_precio
BEFORE UPDATE ON producto
FOR EACH ROW
BEGIN
  IF NEW.precio_compra <> OLD.precio_compra OR NEW.precio_venta <> OLD.precio_venta THEN
    INSERT INTO historial_precio (
      id_producto, id_usuario,
      precio_compra_anterior, precio_venta_anterior,
      precio_compra_nuevo, precio_venta_nuevo,
      motivo, fecha_hora
    ) VALUES (
      OLD.id_producto, @usuario_actual,
      OLD.precio_compra, OLD.precio_venta,
      NEW.precio_compra, NEW.precio_venta,
      'Cambio de precio', NOW()
    );
  END IF;
END$$

CREATE TRIGGER trg_movimiento_inventario_no_update
BEFORE UPDATE ON movimiento_inventario
FOR EACH ROW
BEGIN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'movimiento_inventario es inmutable: no se permite actualizar';
END$$

CREATE TRIGGER trg_movimiento_inventario_no_delete
BEFORE DELETE ON movimiento_inventario
FOR EACH ROW
BEGIN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'movimiento_inventario es inmutable: no se permite eliminar';
END$$

CREATE TRIGGER trg_auditoria_no_update
BEFORE UPDATE ON auditoria
FOR EACH ROW
BEGIN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'auditoria es inmutable: no se permite actualizar';
END$$

CREATE TRIGGER trg_auditoria_no_delete
BEFORE DELETE ON auditoria
FOR EACH ROW
BEGIN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'auditoria es inmutable: no se permite eliminar';
END$$

CREATE TRIGGER trg_detalle_venta_valida
BEFORE INSERT ON detalle_venta
FOR EACH ROW
BEGIN
  DECLARE v_stock DECIMAL(12,3);
  SELECT stock_estante INTO v_stock
  FROM producto
  WHERE id_producto = NEW.id_producto;
  IF NEW.cantidad <= 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La cantidad vendida debe ser mayor a cero';
  END IF;
  IF v_stock < NEW.cantidad THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stock insuficiente para el producto';
  END IF;
END$$

CREATE TRIGGER trg_detalle_venta_stock
AFTER INSERT ON detalle_venta
FOR EACH ROW
BEGIN
  DECLARE v_estado VARCHAR(20);
  DECLARE v_cajero INT;
  DECLARE v_stock_antes DECIMAL(12,3);
  SELECT estado, id_usuario INTO v_estado, v_cajero
  FROM venta
  WHERE id_venta = NEW.id_venta;
  IF v_estado = 'CONFIRMADA' THEN
    SELECT stock_estante INTO v_stock_antes
    FROM producto
    WHERE id_producto = NEW.id_producto;
    UPDATE producto
    SET stock_estante = stock_estante - NEW.cantidad
    WHERE id_producto = NEW.id_producto;
    IF NEW.id_lote IS NOT NULL THEN
      UPDATE lote
      SET cantidad_disponible = cantidad_disponible - NEW.cantidad
      WHERE id_lote = NEW.id_lote;
    END IF;
    INSERT INTO movimiento_inventario (
      id_producto, id_lote, id_usuario, tipo, cantidad, ubicacion,
      stock_anterior, stock_nuevo, motivo, referencia_tipo, id_referencia, fecha_hora
    ) VALUES (
      NEW.id_producto, NEW.id_lote, v_cajero, 'VENTA', -NEW.cantidad, 'ESTANTE',
      v_stock_antes, v_stock_antes - NEW.cantidad, 'Venta confirmada', 'VENTA', NEW.id_venta, NOW()
    );
  END IF;
END$$

CREATE TRIGGER trg_venta_confirma_stock
AFTER UPDATE ON venta
FOR EACH ROW
BEGIN
  DECLARE v_done INT DEFAULT 0;
  DECLARE v_id_producto INT;
  DECLARE v_id_lote INT;
  DECLARE v_cantidad DECIMAL(12,3);
  DECLARE v_stock_antes DECIMAL(12,3);
  DECLARE cur_detalle CURSOR FOR
    SELECT id_producto, id_lote, cantidad
    FROM detalle_venta
    WHERE id_venta = NEW.id_venta;
  DECLARE CONTINUE HANDLER FOR NOT FOUND SET v_done = 1;
  IF NEW.estado = 'CONFIRMADA' AND OLD.estado <> 'CONFIRMADA' THEN
    OPEN cur_detalle;
    bucle_detalle: LOOP
      FETCH cur_detalle INTO v_id_producto, v_id_lote, v_cantidad;
      IF v_done = 1 THEN
        LEAVE bucle_detalle;
      END IF;
      SELECT stock_estante INTO v_stock_antes
      FROM producto
      WHERE id_producto = v_id_producto;
      IF v_stock_antes < v_cantidad THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stock insuficiente al confirmar la venta';
      END IF;
      UPDATE producto
      SET stock_estante = stock_estante - v_cantidad
      WHERE id_producto = v_id_producto;
      IF v_id_lote IS NOT NULL THEN
        UPDATE lote
        SET cantidad_disponible = cantidad_disponible - v_cantidad
        WHERE id_lote = v_id_lote;
      END IF;
      INSERT INTO movimiento_inventario (
        id_producto, id_lote, id_usuario, tipo, cantidad, ubicacion,
        stock_anterior, stock_nuevo, motivo, referencia_tipo, id_referencia, fecha_hora
      ) VALUES (
        v_id_producto, v_id_lote, NEW.id_usuario, 'VENTA', -v_cantidad, 'ESTANTE',
        v_stock_antes, v_stock_antes - v_cantidad, 'Venta confirmada', 'VENTA', NEW.id_venta, NOW()
      );
    END LOOP;
    CLOSE cur_detalle;
  END IF;
END$$

CREATE TRIGGER trg_pago_qr_acreditado
AFTER UPDATE ON pago_qr
FOR EACH ROW
BEGIN
  IF NEW.estado = 'ACREDITADO' AND OLD.estado <> 'ACREDITADO' THEN
    IF NEW.monto_pagado IS NOT NULL AND NEW.monto_pagado = NEW.monto_esperado THEN
      UPDATE venta
      SET estado = 'CONFIRMADA', tipo_confirmacion = 'AUTOMATICA'
      WHERE id_venta = NEW.id_venta AND estado = 'PENDIENTE';
    ELSE
      UPDATE venta
      SET estado = 'OBSERVADA'
      WHERE id_venta = NEW.id_venta AND estado = 'PENDIENTE';
    END IF;
  END IF;
END$$

CREATE TRIGGER trg_detalle_recepcion_stock
AFTER INSERT ON detalle_recepcion
FOR EACH ROW
BEGIN
  DECLARE v_usuario INT;
  DECLARE v_stock_antes DECIMAL(12,3);
  DECLARE v_id_lote INT DEFAULT NULL;
  DECLARE v_id_orden INT DEFAULT NULL;
  SELECT id_usuario INTO v_usuario
  FROM recepcion
  WHERE id_recepcion = NEW.id_recepcion;
  SELECT stock_almacen INTO v_stock_antes
  FROM producto
  WHERE id_producto = NEW.id_producto;
  UPDATE producto
  SET stock_almacen = stock_almacen + NEW.cantidad_recibida
  WHERE id_producto = NEW.id_producto;
  IF NEW.numero_lote IS NOT NULL THEN
    SELECT id_lote INTO v_id_lote
    FROM lote
    WHERE id_producto = NEW.id_producto
      AND numero_lote = NEW.numero_lote
      AND ((fecha_vencimiento IS NULL AND NEW.fecha_vencimiento IS NULL) OR fecha_vencimiento = NEW.fecha_vencimiento)
    LIMIT 1;
    IF v_id_lote IS NULL THEN
      INSERT INTO lote (
        id_producto, id_recepcion, numero_lote, fecha_ingreso, fecha_vencimiento,
        cantidad_inicial, cantidad_disponible, costo_unitario, ubicacion, activo
      ) VALUES (
        NEW.id_producto, NEW.id_recepcion, NEW.numero_lote, CURDATE(), NEW.fecha_vencimiento,
        NEW.cantidad_recibida, NEW.cantidad_recibida, NEW.precio_unitario, 'ALMACEN', 1
      );
      SET v_id_lote = LAST_INSERT_ID();
    ELSE
      UPDATE lote
      SET cantidad_inicial = cantidad_inicial + NEW.cantidad_recibida,
          cantidad_disponible = cantidad_disponible + NEW.cantidad_recibida
      WHERE id_lote = v_id_lote;
    END IF;
  END IF;
  INSERT INTO movimiento_inventario (
    id_producto, id_lote, id_usuario, tipo, cantidad, ubicacion,
    stock_anterior, stock_nuevo, motivo, referencia_tipo, id_referencia, fecha_hora
  ) VALUES (
    NEW.id_producto, v_id_lote, v_usuario, 'RECEPCION', NEW.cantidad_recibida, 'ALMACEN',
    v_stock_antes, v_stock_antes + NEW.cantidad_recibida, 'Recepcion de mercaderia', 'RECEPCION', NEW.id_recepcion, NOW()
  );
  SELECT id_orden_compra INTO v_id_orden
  FROM recepcion
  WHERE id_recepcion = NEW.id_recepcion;
  IF v_id_orden IS NOT NULL THEN
    UPDATE detalle_orden_compra
    SET cantidad_recibida = cantidad_recibida + NEW.cantidad_recibida
    WHERE id_orden_compra = v_id_orden AND id_producto = NEW.id_producto;
  END IF;
END$$

CREATE TRIGGER trg_baja_producto_stock
AFTER INSERT ON baja_producto
FOR EACH ROW
BEGIN
  DECLARE v_stock_antes DECIMAL(12,3);
  IF NEW.ubicacion = 'ALMACEN' THEN
    SELECT stock_almacen INTO v_stock_antes
    FROM producto
    WHERE id_producto = NEW.id_producto;
    UPDATE producto
    SET stock_almacen = stock_almacen - NEW.cantidad
    WHERE id_producto = NEW.id_producto;
  ELSE
    SELECT stock_estante INTO v_stock_antes
    FROM producto
    WHERE id_producto = NEW.id_producto;
    UPDATE producto
    SET stock_estante = stock_estante - NEW.cantidad
    WHERE id_producto = NEW.id_producto;
  END IF;
  IF NEW.id_lote IS NOT NULL THEN
    UPDATE lote
    SET cantidad_disponible = cantidad_disponible - NEW.cantidad
    WHERE id_lote = NEW.id_lote;
  END IF;
  INSERT INTO movimiento_inventario (
    id_producto, id_lote, id_usuario, tipo, cantidad, ubicacion,
    stock_anterior, stock_nuevo, motivo, referencia_tipo, id_referencia, fecha_hora
  ) VALUES (
    NEW.id_producto, NEW.id_lote, NEW.id_usuario, 'BAJA', -NEW.cantidad, NEW.ubicacion,
    v_stock_antes, v_stock_antes - NEW.cantidad, CONCAT('Baja por ', NEW.motivo), 'BAJA', NEW.id_baja, NOW()
  );
END$$

CREATE TRIGGER trg_detalle_devolucion_stock
AFTER INSERT ON detalle_devolucion
FOR EACH ROW
BEGIN
  DECLARE v_reponer TINYINT DEFAULT 0;
  DECLARE v_usuario INT;
  DECLARE v_stock_antes DECIMAL(12,3);
  SELECT reposicion_stock, id_usuario INTO v_reponer, v_usuario
  FROM devolucion
  WHERE id_devolucion = NEW.id_devolucion;
  IF v_reponer = 1 AND NEW.estado_producto = 'BUENO' THEN
    SELECT stock_estante INTO v_stock_antes
    FROM producto
    WHERE id_producto = NEW.id_producto;
    UPDATE producto
    SET stock_estante = stock_estante + NEW.cantidad
    WHERE id_producto = NEW.id_producto;
    IF NEW.id_lote IS NOT NULL THEN
      UPDATE lote
      SET cantidad_disponible = cantidad_disponible + NEW.cantidad
      WHERE id_lote = NEW.id_lote;
    END IF;
    INSERT INTO movimiento_inventario (
      id_producto, id_lote, id_usuario, tipo, cantidad, ubicacion,
      stock_anterior, stock_nuevo, motivo, referencia_tipo, id_referencia, fecha_hora
    ) VALUES (
      NEW.id_producto, NEW.id_lote, v_usuario, 'DEVOLUCION', NEW.cantidad, 'ESTANTE',
      v_stock_antes, v_stock_antes + NEW.cantidad, 'Devolucion de venta', 'DEVOLUCION', NEW.id_devolucion, NOW()
    );
  END IF;
END$$

DELIMITER ;

INSERT IGNORE INTO rol (nombre, descripcion) VALUES
  ('PROPIETARIO', 'Gerente propietario del minimarket'),
  ('ADMINISTRADOR', 'Gestiona productos, precios, usuarios y configuracion'),
  ('CAJERO', 'Registra ventas, pagos y cierre de caja'),
  ('ENCARGADO_ALMACEN', 'Gestiona compras, proveedores y stock'),
  ('CONTADOR', 'Consulta reportes economicos y contables');

INSERT IGNORE INTO medio_pago (nombre, codigo, requiere_referencia) VALUES
  ('Efectivo', 'EFECTIVO', 0),
  ('Tarjeta', 'TARJETA', 1),
  ('Transferencia', 'TRANSFERENCIA', 1),
  ('QR', 'QR', 1);

INSERT INTO caja (nombre, ubicacion) VALUES ('Caja Principal', 'Tienda');

