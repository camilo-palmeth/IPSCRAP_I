DROP DATABASE IF EXISTS hotel_san_jose;
CREATE DATABASE hotel_san_jose
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE hotel_san_jose;

SET SESSION sql_mode = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

CREATE TABLE tipo_habitacion (
    id_tipo_habitacion INT AUTO_INCREMENT PRIMARY KEY,
    tipo_habitacion VARCHAR(30) NOT NULL,
    descripcion VARCHAR(255) NOT NULL,
    capacidad_min TINYINT UNSIGNED NOT NULL DEFAULT 1,
    capacidad_max TINYINT UNSIGNED NOT NULL,
    CONSTRAINT uq_tipo_habitacion UNIQUE (tipo_habitacion),
    CONSTRAINT chk_capacidad_tipo
        CHECK (capacidad_min >= 1 AND capacidad_max >= capacidad_min)
) ENGINE=InnoDB;

INSERT INTO tipo_habitacion
    (tipo_habitacion, descripcion, capacidad_min, capacidad_max)
VALUES
    ('Individual', 'Habitacion individual', 1, 2),
    ('Multiple', 'Habitacion multiple', 1, 8),
    ('Matrimonial', 'Habitacion matrimonial', 1, 3),
    ('Matrimonial PLUS', 'Habitacion matrimonial PLUS', 1, 3);


CREATE TABLE estado_habitacion (
    id_estado_habitacion INT AUTO_INCREMENT PRIMARY KEY,
    estado_habitacion VARCHAR(30) NOT NULL,
    descripcion VARCHAR(255),
    CONSTRAINT uq_estado_habitacion UNIQUE (estado_habitacion)
) ENGINE=InnoDB;

INSERT INTO estado_habitacion (estado_habitacion, descripcion)
VALUES
    ('Disponible', 'Lista para ser asignada'),
    ('Ocupada', 'Con huespedes alojados'),
    ('Fuera de servicio', 'No se puede asignar por mantenimiento u otra causa');


CREATE TABLE habitacion (
    id_habitacion INT AUTO_INCREMENT PRIMARY KEY,
    id_tipo_habitacion INT NOT NULL,
    id_estado_habitacion INT NOT NULL,
    torre TINYINT UNSIGNED NOT NULL,
    piso TINYINT UNSIGNED NOT NULL,
    numero_habitacion SMALLINT UNSIGNED NOT NULL,

    CONSTRAINT uq_numero_habitacion UNIQUE (numero_habitacion),

    CONSTRAINT chk_torre_piso_habitacion CHECK (
        (torre = 1 AND piso = 2 AND numero_habitacion BETWEEN 201 AND 209) OR
        (torre = 1 AND piso = 3 AND numero_habitacion BETWEEN 301 AND 307) OR
        (torre = 2 AND piso = 2 AND numero_habitacion BETWEEN 210 AND 221) OR
        (torre = 2 AND piso = 3 AND numero_habitacion BETWEEN 310 AND 321)
    ),

    CONSTRAINT fk_habitacion_tipo
        FOREIGN KEY (id_tipo_habitacion)
        REFERENCES tipo_habitacion(id_tipo_habitacion),

    CONSTRAINT fk_habitacion_estado
        FOREIGN KEY (id_estado_habitacion)
        REFERENCES estado_habitacion(id_estado_habitacion)
) ENGINE=InnoDB;

CREATE TABLE control_temporadas (
    id_control TINYINT UNSIGNED PRIMARY KEY
) ENGINE=InnoDB;

INSERT INTO control_temporadas (id_control) VALUES (1);

CREATE TABLE temporada (
    id_temporada INT AUTO_INCREMENT PRIMARY KEY,
    nombre_temporada VARCHAR(50) NOT NULL,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL,

    CONSTRAINT uq_nombre_temporada UNIQUE (nombre_temporada),
    CONSTRAINT chk_temporada_fechas CHECK (fecha_fin >= fecha_inicio)
) ENGINE=InnoDB;

CREATE TABLE tarifa (
    id_tarifa INT AUTO_INCREMENT PRIMARY KEY,
    id_tipo_habitacion INT NOT NULL,
    id_temporada INT NOT NULL,
    cantidad_personas TINYINT UNSIGNED NOT NULL,
    precio_noche DECIMAL(10,2) NOT NULL,

    CONSTRAINT uq_tarifa
        UNIQUE (id_tipo_habitacion, id_temporada, cantidad_personas),

    CONSTRAINT chk_tarifa_personas CHECK (cantidad_personas >= 1),
    CONSTRAINT chk_tarifa_precio CHECK (precio_noche > 0),

    CONSTRAINT fk_tarifa_tipo
        FOREIGN KEY (id_tipo_habitacion)
        REFERENCES tipo_habitacion(id_tipo_habitacion),

    CONSTRAINT fk_tarifa_temporada
        FOREIGN KEY (id_temporada)
        REFERENCES temporada(id_temporada)
) ENGINE=InnoDB;

CREATE TABLE huesped (
    id_huesped INT AUTO_INCREMENT PRIMARY KEY,
    tipo_documento VARCHAR(20) NOT NULL,
    numero_documento VARCHAR(30) NOT NULL,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    telefono VARCHAR(20) not null,
    correo VARCHAR(100) not null,

    CONSTRAINT uq_huesped_documento
        UNIQUE (tipo_documento, numero_documento)
) ENGINE=InnoDB;

CREATE TABLE rol (
    id_rol INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) NOT NULL,
    nombre_rol VARCHAR(50) NOT NULL,
    nivel_acceso SMALLINT UNSIGNED NOT NULL,
    tipo_actor ENUM('INTERNO', 'CLIENTE', 'SISTEMA') NOT NULL,
    descripcion VARCHAR(255),
    activo BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT uq_rol_codigo UNIQUE (codigo),
    CONSTRAINT uq_rol_nombre UNIQUE (nombre_rol)
) ENGINE=InnoDB;

CREATE TABLE permiso (
    id_permiso INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(60) NOT NULL,
    descripcion VARCHAR(255) NOT NULL,
    CONSTRAINT uq_permiso_codigo UNIQUE (codigo)
) ENGINE=InnoDB;

CREATE TABLE rol_permiso (
    id_rol INT NOT NULL,
    id_permiso INT NOT NULL,
    PRIMARY KEY (id_rol, id_permiso),
    CONSTRAINT fk_rol_permiso_rol FOREIGN KEY (id_rol)
        REFERENCES rol(id_rol) ON UPDATE RESTRICT ON DELETE RESTRICT,
    CONSTRAINT fk_rol_permiso_permiso FOREIGN KEY (id_permiso)
        REFERENCES permiso(id_permiso) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO rol (codigo, nombre_rol, nivel_acceso, tipo_actor, descripcion) VALUES
('ADMIN', 'Administrador', 100, 'INTERNO', 'Administracion integral del hotel'),
('RECEP', 'Recepcionista', 50, 'INTERNO', 'Operaciones de recepcion'),
('CLIENTE', 'Cliente', 10, 'CLIENTE', 'Autogestion de datos personales propios'),
('APP_WEB', 'Aplicacion web', 5, 'SISTEMA', 'Cuenta tecnica de la aplicacion web');

INSERT INTO permiso (codigo, descripcion) VALUES
('TRABAJADOR_GESTIONAR', 'Administrar trabajadores'),
('ROL_GESTIONAR', 'Administrar roles y permisos'),
('CATALOGOS_GESTIONAR', 'Administrar catalogos'),
('TARIFAS_GESTIONAR', 'Administrar tarifas y temporadas'),
('HUESPED_CONSULTAR', 'Consultar datos de huespedes'),
('HUESPED_GESTIONAR', 'Administrar datos de huespedes'),
('HUESPED_AUTOGESTION', 'Modificar datos personales propios'),
('RESERVA_PRESENCIAL_CREAR', 'Crear reservas presenciales'),
('RESERVA_WEB_CREAR', 'Crear reservas web'),
('RESERVA_ESTADO_CAMBIAR', 'Actualizar estados de reservas'),
('HABITACION_ESTADO_CAMBIAR', 'Actualizar estados de habitaciones'),
('SERVICIO_CONSUMO_CREAR', 'Registrar servicios adicionales'),
('FACTURA_GENERAR', 'Generar facturas'),
('FACTURA_CONSULTAR', 'Consultar facturas'),
('CUENTA_CONSULTAR', 'Consultar estados de cuenta'),
('CLIENTE_DATOS_ANONIMIZAR', 'Solicitar anonimización de datos propios');

INSERT INTO rol_permiso (id_rol, id_permiso)
SELECT r.id_rol, p.id_permiso FROM rol r CROSS JOIN permiso p
WHERE r.codigo = 'ADMIN';

INSERT INTO rol_permiso (id_rol, id_permiso)
SELECT r.id_rol, p.id_permiso FROM rol r JOIN permiso p
ON p.codigo IN ('HUESPED_CONSULTAR','RESERVA_PRESENCIAL_CREAR',
'RESERVA_ESTADO_CAMBIAR','HABITACION_ESTADO_CAMBIAR',
'SERVICIO_CONSUMO_CREAR','FACTURA_GENERAR','FACTURA_CONSULTAR','CUENTA_CONSULTAR')
WHERE r.codigo = 'RECEP';

INSERT INTO rol_permiso (id_rol, id_permiso)
SELECT r.id_rol, p.id_permiso FROM rol r JOIN permiso p
ON p.codigo IN ('HUESPED_AUTOGESTION','CLIENTE_DATOS_ANONIMIZAR')
WHERE r.codigo = 'CLIENTE';

INSERT INTO rol_permiso (id_rol, id_permiso)
SELECT r.id_rol, p.id_permiso FROM rol r JOIN permiso p
ON p.codigo = 'RESERVA_WEB_CREAR'
WHERE r.codigo = 'APP_WEB';

CREATE TABLE usuario_huesped (
    id_usuario_huesped INT AUTO_INCREMENT PRIMARY KEY,
    id_huesped INT NOT NULL,
    id_rol INT NOT NULL,
    nombre_usuario VARCHAR(60) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    activo BOOLEAN NOT NULL DEFAULT TRUE,
    fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT uq_usuario_huesped_huesped UNIQUE (id_huesped),
    CONSTRAINT uq_usuario_huesped_nombre UNIQUE (nombre_usuario),
    CONSTRAINT fk_usuario_huesped_huesped FOREIGN KEY (id_huesped)
        REFERENCES huesped(id_huesped) ON UPDATE RESTRICT ON DELETE RESTRICT,
    CONSTRAINT fk_usuario_huesped_rol FOREIGN KEY (id_rol)
        REFERENCES rol(id_rol) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE trabajador (
    id_trabajador INT AUTO_INCREMENT PRIMARY KEY,
    id_rol INT NOT NULL,
    nombre_usuario VARCHAR(50) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL,
    activo BOOLEAN NOT NULL DEFAULT TRUE,
    fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT uq_trabajador_usuario UNIQUE (nombre_usuario),
    CONSTRAINT uq_trabajador_correo UNIQUE (correo),
    CONSTRAINT fk_trabajador_rol FOREIGN KEY (id_rol)
        REFERENCES rol(id_rol) ON UPDATE RESTRICT ON DELETE RESTRICT,
    INDEX idx_trabajador_rol_activo (id_rol, activo)
) ENGINE=InnoDB;

CREATE TABLE estado_reserva (
    id_estado_reserva INT AUTO_INCREMENT PRIMARY KEY,
    nombre_estado VARCHAR(30) NOT NULL,
    CONSTRAINT uq_estado_reserva UNIQUE (nombre_estado)
) ENGINE=InnoDB;

INSERT INTO estado_reserva (nombre_estado)
VALUES
    ('Pendiente'),
    ('Confirmada'),
    ('Check-in'),
    ('Check-out'),
    ('Cancelada');


CREATE TABLE canal_reserva (
    id_canal_reserva INT AUTO_INCREMENT PRIMARY KEY,
    nombre_canal VARCHAR(30) NOT NULL,
    CONSTRAINT uq_canal_reserva UNIQUE (nombre_canal)
) ENGINE=InnoDB;

INSERT INTO canal_reserva (nombre_canal)
VALUES
    ('Presencial'),
    ('Pagina web');


CREATE TABLE reserva (
    id_reserva INT AUTO_INCREMENT PRIMARY KEY,
    id_estado_reserva INT NOT NULL,
    id_huesped INT NOT NULL,
    id_canal_reserva INT NOT NULL,
    id_trabajador INT NULL,
    fecha_reserva DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_entrada DATE NOT NULL,
    fecha_salida DATE NOT NULL,

    CONSTRAINT chk_reserva_fechas CHECK (fecha_salida > fecha_entrada),

    CONSTRAINT fk_reserva_estado
        FOREIGN KEY (id_estado_reserva)
        REFERENCES estado_reserva(id_estado_reserva),

    CONSTRAINT fk_reserva_huesped
        FOREIGN KEY (id_huesped)
        REFERENCES huesped(id_huesped),

    CONSTRAINT fk_reserva_canal
        FOREIGN KEY (id_canal_reserva)
        REFERENCES canal_reserva(id_canal_reserva),

    CONSTRAINT fk_reserva_trabajador
        FOREIGN KEY (id_trabajador)
        REFERENCES trabajador(id_trabajador)
        ON UPDATE RESTRICT ON DELETE RESTRICT,

    INDEX idx_reserva_trabajador_fecha (id_trabajador, fecha_reserva),
    INDEX idx_reserva_fechas_estado (fecha_entrada, fecha_salida, id_estado_reserva)
) ENGINE=InnoDB;

CREATE TABLE reserva_online (
    id_reserva INT PRIMARY KEY,
    clave_idempotencia CHAR(64) NOT NULL,
    referencia_externa VARCHAR(100) NULL,
    correo_confirmacion VARCHAR(100) NOT NULL,
    fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_reserva_online_idempotencia UNIQUE (clave_idempotencia),
    CONSTRAINT uq_reserva_online_referencia UNIQUE (referencia_externa),
    CONSTRAINT fk_reserva_online_reserva
        FOREIGN KEY (id_reserva)
        REFERENCES reserva(id_reserva)
        ON UPDATE RESTRICT ON DELETE RESTRICT,
    INDEX idx_reserva_online_fecha (fecha_registro)
) ENGINE=InnoDB;

CREATE TABLE detalle_reserva (
    id_detalle_reserva INT AUTO_INCREMENT PRIMARY KEY,
    id_reserva INT NOT NULL,
    id_habitacion INT NOT NULL,
    cantidad_personas TINYINT UNSIGNED NOT NULL,
    precio_noche DECIMAL(10,2) NOT NULL DEFAULT 0,
    cantidad_noches SMALLINT UNSIGNED NOT NULL DEFAULT 1,

    subtotal DECIMAL(12,2)
        GENERATED ALWAYS AS (precio_noche * cantidad_noches) STORED,

    CONSTRAINT uq_reserva_habitacion UNIQUE (id_reserva, id_habitacion),
    CONSTRAINT chk_detalle_personas CHECK (cantidad_personas >= 1),
    CONSTRAINT chk_detalle_precio CHECK (precio_noche >= 0),
    CONSTRAINT chk_detalle_noches CHECK (cantidad_noches >= 1),

    CONSTRAINT fk_detalle_reserva
        FOREIGN KEY (id_reserva)
        REFERENCES reserva(id_reserva),

    CONSTRAINT fk_detalle_habitacion
        FOREIGN KEY (id_habitacion)
        REFERENCES habitacion(id_habitacion),

    INDEX idx_detalle_habitacion_reserva (id_habitacion, id_reserva)
) ENGINE=InnoDB;

CREATE TABLE comprobante_reserva (
    id_comprobante INT AUTO_INCREMENT PRIMARY KEY,
    id_reserva INT NOT NULL,
    correo_destino VARCHAR(100) NOT NULL,
    estado_envio VARCHAR(20) NOT NULL DEFAULT 'Pendiente',
    fecha_envio DATETIME NULL,

    CONSTRAINT chk_estado_envio
        CHECK (estado_envio IN ('Pendiente', 'Enviado', 'Error')),

    CONSTRAINT fk_comprobante_reserva
        FOREIGN KEY (id_reserva)
        REFERENCES reserva(id_reserva)
) ENGINE=InnoDB;

CREATE TABLE servicio (
    id_servicio INT AUTO_INCREMENT PRIMARY KEY,
    nombre_servicio VARCHAR(80) NOT NULL,
    descripcion_servicio VARCHAR(255),
    estado BOOLEAN NOT NULL DEFAULT TRUE,

    CONSTRAINT uq_nombre_servicio UNIQUE (nombre_servicio)
) ENGINE=InnoDB;

INSERT INTO servicio (nombre_servicio, descripcion_servicio)
VALUES
    ('Jacuzzi', 'Servicio de acceso al jacuzzi'),
    ('Desayuno', 'Servicio de desayuno para el huesped'),
    ('Excedente por mascotas', 'Cargo adicional por alojamiento de mascotas'),
    ('Golosinas', 'Consumo de golosinas durante la estadia');


CREATE TABLE tarifa_servicio (
    id_tarifa_servicio INT AUTO_INCREMENT PRIMARY KEY,
    id_servicio INT NOT NULL,
    id_temporada INT NOT NULL,
    precio_servicio DECIMAL(10,2) NOT NULL,

    CONSTRAINT uq_tarifa_servicio UNIQUE (id_servicio, id_temporada),
    CONSTRAINT chk_precio_servicio CHECK (precio_servicio > 0),

    CONSTRAINT fk_tarifa_servicio
        FOREIGN KEY (id_servicio)
        REFERENCES servicio(id_servicio),

    CONSTRAINT fk_tarifa_servicio_temporada
        FOREIGN KEY (id_temporada)
        REFERENCES temporada(id_temporada)
) ENGINE=InnoDB;

CREATE TABLE consumo_servicio (
    id_consumo INT AUTO_INCREMENT PRIMARY KEY,
    id_reserva INT NOT NULL,
    id_servicio INT NOT NULL,
    cantidad INT UNSIGNED NOT NULL DEFAULT 1,
    precio_unitario DECIMAL(10,2) NOT NULL DEFAULT 0,
    fecha_consumo DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    subtotal DECIMAL(12,2)
        GENERATED ALWAYS AS (cantidad * precio_unitario) STORED,

    CONSTRAINT chk_cantidad_consumo CHECK (cantidad >= 1),
    CONSTRAINT chk_precio_consumo CHECK (precio_unitario >= 0),

    CONSTRAINT fk_consumo_reserva
        FOREIGN KEY (id_reserva)
        REFERENCES reserva(id_reserva),

    CONSTRAINT fk_consumo_servicio
        FOREIGN KEY (id_servicio)
        REFERENCES servicio(id_servicio),

    INDEX idx_consumo_reserva_fecha (id_reserva, fecha_consumo)
) ENGINE=InnoDB;

CREATE TABLE metodo_pago (
    id_metodo_pago INT AUTO_INCREMENT PRIMARY KEY,
    nombre_metodo VARCHAR(50) NOT NULL,
    CONSTRAINT uq_metodo_pago UNIQUE (nombre_metodo)
) ENGINE=InnoDB;

INSERT INTO metodo_pago (nombre_metodo)
VALUES
    ('Efectivo'),
    ('Transferencia bancaria'),
    ('Tarjeta debito'),
    ('Tarjeta credito'),
    ('Nequi'),
    ('Daviplata');


CREATE TABLE concepto_pago (
    id_concepto_pago INT AUTO_INCREMENT PRIMARY KEY,
    nombre_concepto VARCHAR(50) NOT NULL,
    descripcion VARCHAR(255),
    CONSTRAINT uq_concepto_pago UNIQUE (nombre_concepto)
) ENGINE=InnoDB;

INSERT INTO concepto_pago (nombre_concepto, descripcion)
VALUES
    ('Abono', 'Pago parcial de una reserva'),
    ('Pago de saldo', 'Pago del saldo pendiente'),
    ('Pago de servicios', 'Pago de consumos adicionales'),
    ('Pago total', 'Pago completo de la cuenta');


CREATE TABLE pago (
    id_pago INT AUTO_INCREMENT PRIMARY KEY,
    id_reserva INT NOT NULL,
    id_metodo_pago INT NOT NULL,
    id_concepto_pago INT NOT NULL,
    fecha_pago DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    valor DECIMAL(10,2) NOT NULL,
    referencia VARCHAR(100),

    CONSTRAINT chk_valor_pago CHECK (valor > 0),

    CONSTRAINT fk_pago_reserva
        FOREIGN KEY (id_reserva)
        REFERENCES reserva(id_reserva),

    CONSTRAINT fk_pago_metodo
        FOREIGN KEY (id_metodo_pago)
        REFERENCES metodo_pago(id_metodo_pago),

    CONSTRAINT fk_pago_concepto
        FOREIGN KEY (id_concepto_pago)
        REFERENCES concepto_pago(id_concepto_pago),

    INDEX idx_pago_reserva_fecha (id_reserva, fecha_pago)
) ENGINE=InnoDB;


CREATE TABLE devolucion (
    id_devolucion INT AUTO_INCREMENT PRIMARY KEY,
    id_reserva INT NOT NULL,
    id_metodo_pago INT NOT NULL,
    fecha_devolucion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    valor_devolucion DECIMAL(10,2) NOT NULL,
    motivo VARCHAR(255),

    CONSTRAINT chk_valor_devolucion CHECK (valor_devolucion > 0),

    CONSTRAINT fk_devolucion_reserva
        FOREIGN KEY (id_reserva)
        REFERENCES reserva(id_reserva),

    CONSTRAINT fk_devolucion_metodo
        FOREIGN KEY (id_metodo_pago)
        REFERENCES metodo_pago(id_metodo_pago),

    INDEX idx_devolucion_reserva_fecha (id_reserva, fecha_devolucion)
) ENGINE=InnoDB;

CREATE TABLE factura (
    id_factura INT AUTO_INCREMENT PRIMARY KEY,
    id_reserva INT NOT NULL,
    numero_factura VARCHAR(30) NOT NULL,
    fecha_emision DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    tipo_documento_cliente VARCHAR(20) NOT NULL,
    numero_documento_cliente VARCHAR(30) NOT NULL,
    nombre_cliente VARCHAR(200) NOT NULL,
    correo_cliente VARCHAR(100),

    subtotal DECIMAL(12,2) NOT NULL DEFAULT 0,
    impuestos DECIMAL(12,2) NOT NULL DEFAULT 0,
    total DECIMAL(12,2) NOT NULL DEFAULT 0,
    estado_factura VARCHAR(20) NOT NULL DEFAULT 'Emitida',
    fecha_entrega DATETIME NULL,

    id_reserva_activa INT
        GENERATED ALWAYS AS (
            CASE WHEN estado_factura = 'Emitida' THEN id_reserva ELSE NULL END
        ) STORED,

    CONSTRAINT uq_numero_factura UNIQUE (numero_factura),
    CONSTRAINT uq_factura_activa UNIQUE (id_reserva_activa),
    CONSTRAINT chk_factura_valores
        CHECK (subtotal >= 0 AND impuestos >= 0 AND total >= 0),
    CONSTRAINT chk_factura_estado
        CHECK (estado_factura IN ('Emitida', 'Anulada')),

    CONSTRAINT fk_factura_reserva
        FOREIGN KEY (id_reserva)
        REFERENCES reserva(id_reserva)
) ENGINE=InnoDB;


CREATE TABLE detalle_factura (
    id_detalle_factura INT AUTO_INCREMENT PRIMARY KEY,
    id_factura INT NOT NULL,
    descripcion VARCHAR(255) NOT NULL,
    cantidad INT UNSIGNED NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,

    subtotal DECIMAL(12,2)
        GENERATED ALWAYS AS (cantidad * precio_unitario) STORED,

    CONSTRAINT chk_detalle_factura_cantidad CHECK (cantidad >= 1),
    CONSTRAINT chk_detalle_factura_precio CHECK (precio_unitario >= 0),

    CONSTRAINT fk_detalle_factura
        FOREIGN KEY (id_factura)
        REFERENCES factura(id_factura)
) ENGINE=InnoDB;


DELIMITER $$

CREATE TRIGGER trg_temporada_bi
BEFORE INSERT ON temporada
FOR EACH ROW
BEGIN
    DECLARE v_cruces INT DEFAULT 0;
    DECLARE v_bloqueo TINYINT UNSIGNED;

    SELECT id_control INTO v_bloqueo
    FROM control_temporadas
    WHERE id_control = 1
    FOR UPDATE;

    SELECT COUNT(*) INTO v_cruces
    FROM temporada t
    WHERE NEW.fecha_inicio <= t.fecha_fin
      AND NEW.fecha_fin >= t.fecha_inicio;

    IF v_cruces > 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Las fechas se cruzan con otra temporada';
    END IF;
END$$

CREATE TRIGGER trg_temporada_bu
BEFORE UPDATE ON temporada
FOR EACH ROW
BEGIN
    DECLARE v_cruces INT DEFAULT 0;
    DECLARE v_bloqueo TINYINT UNSIGNED;

    SELECT id_control INTO v_bloqueo
    FROM control_temporadas
    WHERE id_control = 1
    FOR UPDATE;

    SELECT COUNT(*) INTO v_cruces
    FROM temporada t
    WHERE t.id_temporada <> NEW.id_temporada
      AND NEW.fecha_inicio <= t.fecha_fin
      AND NEW.fecha_fin >= t.fecha_inicio;

    IF v_cruces > 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Las fechas se cruzan con otra temporada';
    END IF;
END$$


CREATE PROCEDURE sp_validar_detalle_reserva(
    IN  p_id_detalle INT,
    IN  p_id_reserva INT,
    IN  p_id_habitacion INT,
    IN  p_personas TINYINT UNSIGNED,
    OUT p_precio_noche DECIMAL(10,2),
    OUT p_noches SMALLINT UNSIGNED
)
BEGIN
    DECLARE v_entrada DATE;
    DECLARE v_salida DATE;
    DECLARE v_estado_reserva VARCHAR(30);
    DECLARE v_id_tipo INT;
    DECLARE v_estado_hab VARCHAR(30);
    DECLARE v_cap_min TINYINT UNSIGNED;
    DECLARE v_cap_max TINYINT UNSIGNED;
    DECLARE v_cruces INT DEFAULT 0;
    DECLARE v_facturas INT DEFAULT 0;
    DECLARE v_habitacion_bloqueada INT;

    SELECT h.id_habitacion INTO v_habitacion_bloqueada
    FROM habitacion h
    WHERE h.id_habitacion = p_id_habitacion
    FOR UPDATE;

    SELECT r.fecha_entrada, r.fecha_salida, er.nombre_estado
      INTO v_entrada, v_salida, v_estado_reserva
    FROM reserva r
    INNER JOIN estado_reserva er
        ON er.id_estado_reserva = r.id_estado_reserva
    WHERE r.id_reserva = p_id_reserva;

    IF v_entrada IS NULL THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La reserva no existe';
    END IF;

    IF v_estado_reserva = 'Cancelada' THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'No se pueden asignar habitaciones a una reserva cancelada';
    END IF;

    SELECT COUNT(*) INTO v_facturas
    FROM factura
    WHERE id_reserva = p_id_reserva
      AND estado_factura = 'Emitida';

    IF v_facturas > 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La reserva ya esta facturada';
    END IF;

    SELECT h.id_tipo_habitacion, eh.estado_habitacion,
           th.capacidad_min, th.capacidad_max
      INTO v_id_tipo, v_estado_hab, v_cap_min, v_cap_max
    FROM habitacion h
    INNER JOIN estado_habitacion eh
        ON eh.id_estado_habitacion = h.id_estado_habitacion
    INNER JOIN tipo_habitacion th
        ON th.id_tipo_habitacion = h.id_tipo_habitacion
    WHERE h.id_habitacion = p_id_habitacion;

    IF v_id_tipo IS NULL THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La habitacion no existe';
    END IF;

    IF v_estado_hab = 'Fuera de servicio' THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La habitacion esta fuera de servicio';
    END IF;

    IF p_personas < v_cap_min OR p_personas > v_cap_max THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La cantidad de personas no cumple la capacidad del tipo de habitacion';
    END IF;

    SELECT COUNT(*) INTO v_cruces
    FROM detalle_reserva d
    INNER JOIN reserva r2
        ON r2.id_reserva = d.id_reserva
    INNER JOIN estado_reserva er2
        ON er2.id_estado_reserva = r2.id_estado_reserva
    WHERE d.id_habitacion = p_id_habitacion
      AND d.id_detalle_reserva <> p_id_detalle
      AND er2.nombre_estado <> 'Cancelada'
      AND r2.fecha_entrada < v_salida
      AND r2.fecha_salida > v_entrada;

    IF v_cruces > 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La habitacion ya esta reservada en esas fechas';
    END IF;

    SELECT ta.precio_noche INTO p_precio_noche
    FROM tarifa ta
    INNER JOIN temporada te
        ON te.id_temporada = ta.id_temporada
    WHERE ta.id_tipo_habitacion = v_id_tipo
      AND ta.cantidad_personas = p_personas
      AND v_entrada BETWEEN te.fecha_inicio AND te.fecha_fin
    LIMIT 1;

    IF p_precio_noche IS NULL THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'No hay tarifa para ese tipo de habitacion, personas y fecha de entrada';
    END IF;

    SET p_noches = DATEDIFF(v_salida, v_entrada);
END$$

CREATE TRIGGER trg_detalle_reserva_bi
BEFORE INSERT ON detalle_reserva
FOR EACH ROW
BEGIN
    DECLARE v_precio DECIMAL(10,2);
    DECLARE v_noches SMALLINT UNSIGNED;
    DECLARE v_reserva_bloqueada INT;

    SELECT id_reserva INTO v_reserva_bloqueada
    FROM reserva
    WHERE id_reserva = NEW.id_reserva
    FOR UPDATE;

    CALL sp_validar_detalle_reserva(
        0, NEW.id_reserva, NEW.id_habitacion, NEW.cantidad_personas,
        v_precio, v_noches
    );

    SET NEW.precio_noche = v_precio;
    SET NEW.cantidad_noches = v_noches;
END$$

CREATE TRIGGER trg_detalle_reserva_bu
BEFORE UPDATE ON detalle_reserva
FOR EACH ROW
BEGIN
    SIGNAL SQLSTATE '45000'
    SET MESSAGE_TEXT = 'El detalle no se modifica: eliminalo y crealo de nuevo';
END$$

CREATE TRIGGER trg_detalle_reserva_bd
BEFORE DELETE ON detalle_reserva
FOR EACH ROW
BEGIN
    DECLARE v_facturas INT DEFAULT 0;

    SELECT COUNT(*) INTO v_facturas
    FROM factura
    WHERE id_reserva = OLD.id_reserva
      AND estado_factura = 'Emitida';

    IF v_facturas > 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La reserva ya esta facturada';
    END IF;
END$$

CREATE TRIGGER trg_reserva_origen_bi
BEFORE INSERT ON reserva
FOR EACH ROW
BEGIN
    DECLARE v_canal VARCHAR(30) DEFAULT NULL;
    DECLARE v_activo BOOLEAN DEFAULT NULL;
    DECLARE v_rol VARCHAR(20) DEFAULT NULL;

    SELECT nombre_canal INTO v_canal
    FROM canal_reserva WHERE id_canal_reserva = NEW.id_canal_reserva;

    IF v_canal = 'Presencial' THEN
        IF NEW.id_trabajador IS NULL THEN
            SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Una reserva presencial debe identificar al trabajador que la registra';
        END IF;

        SELECT t.activo, r.codigo INTO v_activo, v_rol
        FROM trabajador t INNER JOIN rol r ON r.id_rol = t.id_rol
        WHERE t.id_trabajador = NEW.id_trabajador;

        IF v_activo IS NULL OR v_activo = FALSE OR v_rol NOT IN ('ADMIN','RECEP') THEN
            SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'El trabajador no existe, esta inactivo o no tiene un rol autorizado';
        END IF;
    ELSEIF v_canal = 'Pagina web' THEN
        IF NEW.id_trabajador IS NOT NULL THEN
            SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Una reserva web automatica no debe tener trabajador asignado';
        END IF;
    ELSE
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'El canal de reserva no es valido';
    END IF;
END$$

CREATE TRIGGER trg_reserva_origen_bu
BEFORE UPDATE ON reserva
FOR EACH ROW
BEGIN
    IF NOT (NEW.id_canal_reserva <=> OLD.id_canal_reserva)
       OR NOT (NEW.id_trabajador <=> OLD.id_trabajador) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'El canal y el trabajador que originaron la reserva no se pueden cambiar';
    END IF;
END$$

CREATE TRIGGER trg_reserva_online_bi
BEFORE INSERT ON reserva_online
FOR EACH ROW
BEGIN
    DECLARE v_canal VARCHAR(30) DEFAULT NULL;
    DECLARE v_correo VARCHAR(100) DEFAULT NULL;

    SELECT cr.nombre_canal, h.correo
      INTO v_canal, v_correo
    FROM reserva r
    INNER JOIN canal_reserva cr
        ON cr.id_canal_reserva = r.id_canal_reserva
    INNER JOIN huesped h
        ON h.id_huesped = r.id_huesped
    WHERE r.id_reserva = NEW.id_reserva;

    IF v_canal IS NULL OR v_canal <> 'Pagina web' THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Solo una reserva del canal web puede registrarse en reserva_online';
    END IF;

    IF v_correo IS NULL OR v_correo = '' THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'El huésped debe tener correo para una reserva en línea';
    END IF;

    IF NEW.correo_confirmacion <> v_correo THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'El correo de confirmación debe coincidir con el correo del huésped';
    END IF;

    IF NEW.clave_idempotencia IS NULL OR CHAR_LENGTH(NEW.clave_idempotencia) <> 64 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La clave de idempotencia debe tener exactamente 64 caracteres';
    END IF;
END$$

CREATE TRIGGER trg_reserva_ai
AFTER INSERT ON reserva
FOR EACH ROW
BEGIN
    DECLARE v_canal VARCHAR(30);
    DECLARE v_correo VARCHAR(100);

    SELECT nombre_canal INTO v_canal
    FROM canal_reserva
    WHERE id_canal_reserva = NEW.id_canal_reserva;

    IF v_canal = 'Pagina web' THEN
        SELECT correo INTO v_correo
        FROM huesped
        WHERE id_huesped = NEW.id_huesped;

        IF v_correo IS NULL THEN
            SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'El huesped necesita un correo para recibir el comprobante';
        END IF;

        INSERT INTO comprobante_reserva (id_reserva, correo_destino)
        VALUES (NEW.id_reserva, v_correo);
    END IF;
END$$

CREATE TRIGGER trg_reserva_bu
BEFORE UPDATE ON reserva
FOR EACH ROW
BEGIN
    DECLARE v_detalles INT DEFAULT 0;

    IF NEW.fecha_reserva <> OLD.fecha_reserva THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La fecha de la reserva no se puede modificar';
    END IF;

    IF NEW.fecha_entrada <> OLD.fecha_entrada
       OR NEW.fecha_salida <> OLD.fecha_salida THEN

        SELECT COUNT(*) INTO v_detalles
        FROM detalle_reserva
        WHERE id_reserva = OLD.id_reserva;

        IF v_detalles > 0 THEN
            SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Para cambiar las fechas elimina las habitaciones asignadas y asignalas de nuevo';
        END IF;
    END IF;
END$$

CREATE TRIGGER trg_consumo_servicio_bi
BEFORE INSERT ON consumo_servicio
FOR EACH ROW
BEGIN
    DECLARE v_precio DECIMAL(10,2);
    DECLARE v_activo BOOLEAN;
    DECLARE v_estado_reserva VARCHAR(30);
    DECLARE v_facturas INT DEFAULT 0;
    DECLARE v_reserva_bloqueada INT;

    SELECT id_reserva INTO v_reserva_bloqueada
    FROM reserva
    WHERE id_reserva = NEW.id_reserva
    FOR UPDATE;

    SELECT er.nombre_estado INTO v_estado_reserva
    FROM reserva r
    INNER JOIN estado_reserva er
        ON er.id_estado_reserva = r.id_estado_reserva
    WHERE r.id_reserva = NEW.id_reserva;

    IF v_estado_reserva IS NULL THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La reserva no existe';
    END IF;

    IF v_estado_reserva = 'Cancelada' THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'No se pueden cargar servicios a una reserva cancelada';
    END IF;

    SELECT COUNT(*) INTO v_facturas
    FROM factura
    WHERE id_reserva = NEW.id_reserva
      AND estado_factura = 'Emitida';

    IF v_facturas > 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La reserva ya esta facturada';
    END IF;

    SELECT estado INTO v_activo
    FROM servicio
    WHERE id_servicio = NEW.id_servicio;

    IF v_activo IS NULL OR v_activo = 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'El servicio no existe o esta inactivo';
    END IF;

    SELECT ts.precio_servicio INTO v_precio
    FROM tarifa_servicio ts
    INNER JOIN temporada te
        ON te.id_temporada = ts.id_temporada
    WHERE ts.id_servicio = NEW.id_servicio
      AND DATE(NEW.fecha_consumo) BETWEEN te.fecha_inicio AND te.fecha_fin
    LIMIT 1;

    IF v_precio IS NULL THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'No hay tarifa de servicio para la fecha de consumo';
    END IF;

    SET NEW.precio_unitario = v_precio;
END$$

CREATE TRIGGER trg_consumo_servicio_bu
BEFORE UPDATE ON consumo_servicio
FOR EACH ROW
BEGIN
    SIGNAL SQLSTATE '45000'
    SET MESSAGE_TEXT = 'Un consumo no se modifica: eliminalo y registralo de nuevo';
END$$

CREATE TRIGGER trg_consumo_servicio_bd
BEFORE DELETE ON consumo_servicio
FOR EACH ROW
BEGIN
    DECLARE v_facturas INT DEFAULT 0;

    SELECT COUNT(*) INTO v_facturas
    FROM factura
    WHERE id_reserva = OLD.id_reserva
      AND estado_factura = 'Emitida';

    IF v_facturas > 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La reserva ya esta facturada';
    END IF;
END$$

CREATE TRIGGER trg_pago_bi
BEFORE INSERT ON pago
FOR EACH ROW
BEGIN
    DECLARE v_reserva_bloqueada INT;
    DECLARE v_total_cargos DECIMAL(12,2) DEFAULT 0;
    DECLARE v_total_pagado DECIMAL(12,2) DEFAULT 0;
    DECLARE v_total_devuelto DECIMAL(12,2) DEFAULT 0;

    SELECT id_reserva INTO v_reserva_bloqueada
    FROM reserva
    WHERE id_reserva = NEW.id_reserva
    FOR UPDATE;

    IF v_reserva_bloqueada IS NULL THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La reserva no existe';
    END IF;

    SELECT
        COALESCE((SELECT SUM(subtotal) FROM detalle_reserva WHERE id_reserva = NEW.id_reserva), 0)
        +
        COALESCE((SELECT SUM(subtotal) FROM consumo_servicio WHERE id_reserva = NEW.id_reserva), 0)
    INTO v_total_cargos;

    SELECT COALESCE(SUM(valor), 0) INTO v_total_pagado
    FROM pago
    WHERE id_reserva = NEW.id_reserva;

    SELECT COALESCE(SUM(valor_devolucion), 0) INTO v_total_devuelto
    FROM devolucion
    WHERE id_reserva = NEW.id_reserva;

    IF v_total_pagado - v_total_devuelto + NEW.valor > v_total_cargos THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'El pago supera el saldo actualmente exigible de la reserva';
    END IF;
END$$

CREATE TRIGGER trg_pago_bu
BEFORE UPDATE ON pago
FOR EACH ROW
BEGIN
    SIGNAL SQLSTATE '45000'
    SET MESSAGE_TEXT = 'Los pagos no se modifican';
END$$

CREATE TRIGGER trg_pago_bd
BEFORE DELETE ON pago
FOR EACH ROW
BEGIN
    SIGNAL SQLSTATE '45000'
    SET MESSAGE_TEXT = 'Los pagos no se eliminan';
END$$

CREATE TRIGGER trg_devolucion_bi
BEFORE INSERT ON devolucion
FOR EACH ROW
BEGIN
    DECLARE v_fecha_reserva DATETIME;
    DECLARE v_total_pagado DECIMAL(12,2) DEFAULT 0;
    DECLARE v_total_devuelto DECIMAL(12,2) DEFAULT 0;
    DECLARE v_reserva_bloqueada INT;

    SELECT id_reserva INTO v_reserva_bloqueada
    FROM reserva
    WHERE id_reserva = NEW.id_reserva
    FOR UPDATE;

    IF v_reserva_bloqueada IS NULL THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La reserva no existe';
    END IF;

    SET NEW.fecha_devolucion = NOW();

    SELECT fecha_reserva INTO v_fecha_reserva
    FROM reserva
    WHERE id_reserva = NEW.id_reserva;

    IF v_fecha_reserva IS NULL THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La reserva no existe';
    END IF;

    IF NEW.fecha_devolucion > DATE_ADD(v_fecha_reserva, INTERVAL 48 HOUR) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'No se permiten devoluciones despues de las primeras 48 horas de la reserva';
    END IF;

    SELECT COALESCE(SUM(valor), 0) INTO v_total_pagado
    FROM pago
    WHERE id_reserva = NEW.id_reserva;

    SELECT COALESCE(SUM(valor_devolucion), 0) INTO v_total_devuelto
    FROM devolucion
    WHERE id_reserva = NEW.id_reserva;

    IF v_total_devuelto + NEW.valor_devolucion > v_total_pagado THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La devolucion supera el dinero que el hotel ha recibido';
    END IF;
END$$

CREATE TRIGGER trg_devolucion_bu
BEFORE UPDATE ON devolucion
FOR EACH ROW
BEGIN
    SIGNAL SQLSTATE '45000'
    SET MESSAGE_TEXT = 'Las devoluciones no se modifican';
END$$

CREATE TRIGGER trg_devolucion_bd
BEFORE DELETE ON devolucion
FOR EACH ROW
BEGIN
    SIGNAL SQLSTATE '45000'
    SET MESSAGE_TEXT = 'Las devoluciones no se eliminan';
END$$

CREATE TRIGGER trg_factura_bu
BEFORE UPDATE ON factura
FOR EACH ROW
BEGIN
    IF NEW.id_reserva <> OLD.id_reserva
       OR NEW.numero_factura <> OLD.numero_factura
       OR NEW.fecha_emision <> OLD.fecha_emision
       OR NEW.tipo_documento_cliente <> OLD.tipo_documento_cliente
       OR NEW.numero_documento_cliente <> OLD.numero_documento_cliente
       OR NEW.nombre_cliente <> OLD.nombre_cliente
       OR NOT (NEW.correo_cliente <=> OLD.correo_cliente)
       OR NEW.subtotal <> OLD.subtotal
       OR NEW.impuestos <> OLD.impuestos
       OR NEW.total <> OLD.total THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Una factura emitida no se modifica; solo se anula o se registra su entrega';
    END IF;

    IF OLD.estado_factura = 'Anulada' AND NEW.estado_factura <> 'Anulada' THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Una factura anulada no se puede reactivar';
    END IF;
END$$

CREATE TRIGGER trg_factura_bd
BEFORE DELETE ON factura
FOR EACH ROW
BEGIN
    SIGNAL SQLSTATE '45000'
    SET MESSAGE_TEXT = 'Las facturas no se eliminan; se anulan';
END$$

CREATE TRIGGER trg_detalle_factura_bu
BEFORE UPDATE ON detalle_factura
FOR EACH ROW
BEGIN
    SIGNAL SQLSTATE '45000'
    SET MESSAGE_TEXT = 'El detalle de una factura no se modifica';
END$$

CREATE TRIGGER trg_detalle_factura_bd
BEFORE DELETE ON detalle_factura
FOR EACH ROW
BEGIN
    SIGNAL SQLSTATE '45000'
    SET MESSAGE_TEXT = 'El detalle de una factura no se elimina';
END$$

CREATE PROCEDURE sp_generar_factura(
    IN p_id_reserva INT,
    IN p_numero_factura VARCHAR(30),
    IN p_impuestos DECIMAL(12,2)
)
SQL SECURITY DEFINER
BEGIN
    DECLARE v_id_factura INT;
    DECLARE v_estado_reserva VARCHAR(30);
    DECLARE v_tipo_documento VARCHAR(20);
    DECLARE v_numero_documento VARCHAR(30);
    DECLARE v_nombre_cliente VARCHAR(200);
    DECLARE v_correo VARCHAR(100);
    DECLARE v_total_habitaciones DECIMAL(12,2) DEFAULT 0;
    DECLARE v_total_servicios DECIMAL(12,2) DEFAULT 0;
    DECLARE v_total_pagado DECIMAL(12,2) DEFAULT 0;
    DECLARE v_total_devuelto DECIMAL(12,2) DEFAULT 0;
    DECLARE v_subtotal DECIMAL(12,2) DEFAULT 0;

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;

    IF p_numero_factura IS NULL OR TRIM(p_numero_factura) = '' THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'El numero de factura es obligatorio';
    END IF;

    IF p_impuestos IS NULL OR p_impuestos < 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Los impuestos no pueden ser nulos ni negativos';
    END IF;

    SELECT id_reserva INTO v_id_factura
    FROM reserva
    WHERE id_reserva = p_id_reserva
    FOR UPDATE;

    IF v_id_factura IS NULL THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La reserva no existe';
    END IF;

    SELECT er.nombre_estado,
           h.tipo_documento,
           h.numero_documento,
           CONCAT(h.nombres, ' ', h.apellidos),
           h.correo
      INTO v_estado_reserva,
           v_tipo_documento,
           v_numero_documento,
           v_nombre_cliente,
           v_correo
    FROM reserva r
    INNER JOIN estado_reserva er
        ON er.id_estado_reserva = r.id_estado_reserva
    INNER JOIN huesped h
        ON h.id_huesped = r.id_huesped
    WHERE r.id_reserva = p_id_reserva;

    IF v_estado_reserva IS NULL THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La reserva no existe';
    END IF;

    IF v_estado_reserva <> 'Check-out' THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La factura solo se genera al finalizar la estadia (Check-out)';
    END IF;

    SELECT COALESCE(SUM(subtotal), 0) INTO v_total_habitaciones
    FROM detalle_reserva
    WHERE id_reserva = p_id_reserva;

    SELECT COALESCE(SUM(subtotal), 0) INTO v_total_servicios
    FROM consumo_servicio
    WHERE id_reserva = p_id_reserva;

    SELECT COALESCE(SUM(valor), 0) INTO v_total_pagado
    FROM pago
    WHERE id_reserva = p_id_reserva;

    SELECT COALESCE(SUM(valor_devolucion), 0) INTO v_total_devuelto
    FROM devolucion
    WHERE id_reserva = p_id_reserva;

    SET v_subtotal = v_total_habitaciones + v_total_servicios;

    IF v_total_habitaciones = 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La reserva no tiene habitaciones asignadas';
    END IF;

    IF v_subtotal + p_impuestos - v_total_pagado + v_total_devuelto > 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La cuenta, incluidos los impuestos, tiene saldo pendiente: registra el pago antes de facturar';
    END IF;

    IF v_total_pagado - v_total_devuelto > v_subtotal + p_impuestos THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Los pagos netos superan el total de la factura';
    END IF;

    INSERT INTO factura (
        id_reserva, numero_factura,
        tipo_documento_cliente, numero_documento_cliente,
        nombre_cliente, correo_cliente,
        subtotal, impuestos, total
    )
    VALUES (
        p_id_reserva, p_numero_factura,
        v_tipo_documento, v_numero_documento,
        v_nombre_cliente, v_correo,
        v_subtotal, p_impuestos, v_subtotal + p_impuestos
    );

    SET v_id_factura = LAST_INSERT_ID();

    INSERT INTO detalle_factura (id_factura, descripcion, cantidad, precio_unitario)
    SELECT v_id_factura,
           CONCAT('Habitacion ', hab.numero_habitacion),
           dr.cantidad_noches,
           dr.precio_noche
    FROM detalle_reserva dr
    INNER JOIN habitacion hab
        ON hab.id_habitacion = dr.id_habitacion
    WHERE dr.id_reserva = p_id_reserva;

    INSERT INTO detalle_factura (id_factura, descripcion, cantidad, precio_unitario)
    SELECT v_id_factura,
           s.nombre_servicio,
           cs.cantidad,
           cs.precio_unitario
    FROM consumo_servicio cs
    INNER JOIN servicio s
        ON s.id_servicio = cs.id_servicio
    WHERE cs.id_reserva = p_id_reserva;

    COMMIT;
END$$


CREATE PROCEDURE sp_crear_reserva_presencial(
    IN p_id_huesped INT,
    IN p_id_trabajador INT,
    IN p_fecha_entrada DATE,
    IN p_fecha_salida DATE,
    IN p_id_habitacion INT,
    IN p_cantidad_personas TINYINT UNSIGNED,
    OUT p_id_reserva INT
)
SQL SECURITY DEFINER
BEGIN
    DECLARE v_estado_pendiente INT;
    DECLARE v_canal_presencial INT;

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;

    SELECT id_estado_reserva INTO v_estado_pendiente
    FROM estado_reserva WHERE nombre_estado = 'Pendiente';

    SELECT id_canal_reserva INTO v_canal_presencial
    FROM canal_reserva WHERE nombre_canal = 'Presencial';

    IF p_fecha_entrada IS NULL OR p_fecha_salida IS NULL
       OR p_fecha_salida <= p_fecha_entrada THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Las fechas de la reserva no son válidas';
    END IF;

    IF NOT EXISTS (
        SELECT 1 FROM trabajador t
        INNER JOIN rol ro ON ro.id_rol = t.id_rol
        WHERE t.id_trabajador = p_id_trabajador
          AND t.activo = TRUE AND ro.activo = TRUE
          AND ro.codigo IN ('ADMIN', 'RECEP')
    ) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'El trabajador no esta autorizado para registrar reservas presenciales';
    END IF;

    INSERT INTO reserva (
        id_estado_reserva, id_huesped, id_canal_reserva,
        id_trabajador, fecha_entrada, fecha_salida
    )
    VALUES (
        v_estado_pendiente, p_id_huesped, v_canal_presencial,
        p_id_trabajador, p_fecha_entrada, p_fecha_salida
    );

    SET p_id_reserva = LAST_INSERT_ID();

    INSERT INTO detalle_reserva (
        id_reserva, id_habitacion, cantidad_personas
    )
    VALUES (
        p_id_reserva, p_id_habitacion, p_cantidad_personas
    );

    COMMIT;
END$$


CREATE PROCEDURE sp_crear_reserva_online(
    IN p_id_huesped INT,
    IN p_clave_idempotencia CHAR(64),
    IN p_referencia_externa VARCHAR(100),
    IN p_fecha_entrada DATE,
    IN p_fecha_salida DATE,
    IN p_id_habitacion INT,
    IN p_cantidad_personas TINYINT UNSIGNED,
    OUT p_id_reserva INT
)
SQL SECURITY DEFINER
BEGIN
    DECLARE v_estado_pendiente INT;
    DECLARE v_canal_web INT;
    DECLARE v_correo VARCHAR(100);

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;

    IF p_clave_idempotencia IS NULL OR CHAR_LENGTH(p_clave_idempotencia) <> 64 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La clave de idempotencia debe tener 64 caracteres';
    END IF;

    SELECT id_estado_reserva INTO v_estado_pendiente
    FROM estado_reserva WHERE nombre_estado = 'Pendiente';

    SELECT id_canal_reserva INTO v_canal_web
    FROM canal_reserva WHERE nombre_canal = 'Pagina web';

    SELECT correo INTO v_correo
    FROM huesped
    WHERE id_huesped = p_id_huesped;

    IF v_correo IS NULL OR v_correo = '' THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'El huésped debe tener correo para reservar en línea';
    END IF;

    INSERT INTO reserva (
        id_estado_reserva, id_huesped, id_canal_reserva,
        id_trabajador, fecha_entrada, fecha_salida
    )
    VALUES (
        v_estado_pendiente, p_id_huesped, v_canal_web,
        NULL, p_fecha_entrada, p_fecha_salida
    );

    SET p_id_reserva = LAST_INSERT_ID();

    INSERT INTO reserva_online (
        id_reserva, clave_idempotencia,
        referencia_externa, correo_confirmacion
    )
    VALUES (
        p_id_reserva, p_clave_idempotencia,
        p_referencia_externa, v_correo
    );

    INSERT INTO detalle_reserva (
        id_reserva, id_habitacion, cantidad_personas
    )
    VALUES (
        p_id_reserva, p_id_habitacion, p_cantidad_personas
    );

    COMMIT;
END$$

CREATE PROCEDURE sp_actualizar_estado_habitacion(
    IN p_id_habitacion INT,
    IN p_estado VARCHAR(30)
)
SQL SECURITY DEFINER
BEGIN
    DECLARE v_id_estado INT DEFAULT NULL;

    IF p_estado NOT IN ('Disponible','Ocupada','Fuera de servicio') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Estado de habitacion no permitido';
    END IF;

    SELECT id_estado_habitacion INTO v_id_estado
    FROM estado_habitacion WHERE estado_habitacion = p_estado;

    IF v_id_estado IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El estado indicado no existe';
    END IF;

    UPDATE habitacion SET id_estado_habitacion = v_id_estado
    WHERE id_habitacion = p_id_habitacion;

    IF ROW_COUNT() = 0 AND NOT EXISTS (
        SELECT 1 FROM habitacion WHERE id_habitacion = p_id_habitacion
    ) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La habitacion no existe';
    END IF;
END$$

CREATE PROCEDURE sp_actualizar_estado_reserva(
    IN p_id_reserva INT,
    IN p_estado VARCHAR(30)
)
SQL SECURITY DEFINER
BEGIN
    DECLARE v_id_estado INT DEFAULT NULL;
    DECLARE v_estado_actual VARCHAR(30) DEFAULT NULL;

    IF p_estado NOT IN ('Pendiente','Confirmada','Check-in','Check-out','Cancelada') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Estado de reserva no permitido';
    END IF;

    SELECT er.nombre_estado INTO v_estado_actual
    FROM reserva r INNER JOIN estado_reserva er
      ON er.id_estado_reserva = r.id_estado_reserva
    WHERE r.id_reserva = p_id_reserva FOR UPDATE;

    IF v_estado_actual IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La reserva no existe';
    END IF;

    SELECT id_estado_reserva INTO v_id_estado
    FROM estado_reserva WHERE nombre_estado = p_estado;

    IF v_id_estado IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El estado solicitado no existe';
    END IF;

    IF v_estado_actual = 'Cancelada' AND p_estado <> 'Cancelada' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Una reserva cancelada no puede reactivarse';
    END IF;

    UPDATE reserva SET id_estado_reserva = v_id_estado
    WHERE id_reserva = p_id_reserva;
END$$

CREATE PROCEDURE sp_agregar_servicio_reserva(
    IN p_id_reserva INT,
    IN p_id_servicio INT,
    IN p_cantidad INT
)
SQL SECURITY DEFINER
BEGIN
    IF p_cantidad IS NULL OR p_cantidad < 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La cantidad debe ser mayor que cero';
    END IF;

    INSERT INTO consumo_servicio (id_reserva, id_servicio, cantidad)
    VALUES (p_id_reserva, p_id_servicio, p_cantidad);
END$$

CREATE PROCEDURE sp_actualizar_mis_datos(
    IN p_id_huesped INT,
    IN p_nombres VARCHAR(100),
    IN p_apellidos VARCHAR(100),
    IN p_telefono VARCHAR(20),
    IN p_correo VARCHAR(100)
)
SQL SECURITY DEFINER
BEGIN
    IF @id_huesped_autenticado IS NULL
       OR @id_huesped_autenticado <> p_id_huesped THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'No esta autorizado para modificar este huesped';
    END IF;

    IF p_nombres IS NULL OR TRIM(p_nombres) = ''
       OR p_apellidos IS NULL OR TRIM(p_apellidos) = '' THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Nombres y apellidos son obligatorios';
    END IF;

    UPDATE huesped SET nombres = p_nombres, apellidos = p_apellidos,
        telefono = p_telefono, correo = p_correo
    WHERE id_huesped = p_id_huesped;
END$$

CREATE PROCEDURE sp_solicitar_borrado_mis_datos(IN p_id_huesped INT)
SQL SECURITY DEFINER
BEGIN
    DECLARE v_id_usuario INT DEFAULT NULL;

    IF @id_huesped_autenticado IS NULL
       OR @id_huesped_autenticado <> p_id_huesped THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Solo puede solicitar el borrado de sus propios datos';
    END IF;

    SELECT id_usuario_huesped INTO v_id_usuario
    FROM usuario_huesped
    WHERE id_huesped = p_id_huesped AND activo = TRUE;

    IF v_id_usuario IS NULL THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'No existe una cuenta activa para este huesped';
    END IF;

    START TRANSACTION;
    UPDATE usuario_huesped
    SET activo = FALSE, password_hash = 'CUENTA_DESACTIVADA'
    WHERE id_huesped = p_id_huesped;

    UPDATE huesped
    SET tipo_documento = 'ANON',
        numero_documento = CONCAT('ANON-', id_huesped),
        nombres = 'Datos', apellidos = 'Anonimizados',
        telefono = NULL, correo = NULL
    WHERE id_huesped = p_id_huesped;
    COMMIT;

    SET @id_huesped_autenticado = NULL;
END$$

DELIMITER ;

CREATE VIEW vw_habitaciones AS
SELECT
    h.id_habitacion,
    h.numero_habitacion,
    CONCAT('Torre ', h.torre) AS torre,
    h.piso,
    th.tipo_habitacion,
    th.capacidad_min,
    th.capacidad_max,
    eh.estado_habitacion
FROM habitacion h
INNER JOIN tipo_habitacion th
    ON th.id_tipo_habitacion = h.id_tipo_habitacion
INNER JOIN estado_habitacion eh
    ON eh.id_estado_habitacion = h.id_estado_habitacion;


CREATE VIEW vw_estado_cuenta_reserva AS
SELECT
    r.id_reserva,
    CONCAT(h.nombres, ' ', h.apellidos) AS huesped,
    COALESCE(habitaciones.total_habitaciones, 0) AS total_habitaciones,
    COALESCE(servicios.total_servicios, 0) AS total_servicios,
    COALESCE(pagos.total_pagado, 0) AS total_pagado,
    COALESCE(devoluciones.total_devuelto, 0) AS total_devuelto,

    COALESCE(habitaciones.total_habitaciones, 0)
      + COALESCE(servicios.total_servicios, 0) AS total_cuenta,

    COALESCE(habitaciones.total_habitaciones, 0)
      + COALESCE(servicios.total_servicios, 0)
      - COALESCE(pagos.total_pagado, 0)
      + COALESCE(devoluciones.total_devuelto, 0) AS saldo_pendiente

FROM reserva r
INNER JOIN huesped h
    ON h.id_huesped = r.id_huesped

LEFT JOIN (
    SELECT id_reserva, SUM(subtotal) AS total_habitaciones
    FROM detalle_reserva
    GROUP BY id_reserva
) habitaciones ON habitaciones.id_reserva = r.id_reserva

LEFT JOIN (
    SELECT id_reserva, SUM(subtotal) AS total_servicios
    FROM consumo_servicio
    GROUP BY id_reserva
) servicios ON servicios.id_reserva = r.id_reserva

LEFT JOIN (
    SELECT id_reserva, SUM(valor) AS total_pagado
    FROM pago
    GROUP BY id_reserva
) pagos ON pagos.id_reserva = r.id_reserva

LEFT JOIN (
    SELECT id_reserva, SUM(valor_devolucion) AS total_devuelto
    FROM devolucion
    GROUP BY id_reserva
) devoluciones ON devoluciones.id_reserva = r.id_reserva;

DELIMITER $$

CREATE TRIGGER trg_trabajador_rol_bi
BEFORE INSERT ON trabajador
FOR EACH ROW
BEGIN
    DECLARE v_codigo VARCHAR(20);
    DECLARE v_tipo VARCHAR(20);

    SELECT codigo, tipo_actor INTO v_codigo, v_tipo
    FROM rol WHERE id_rol = NEW.id_rol AND activo = TRUE;

    IF v_tipo IS NULL OR v_codigo IS NULL OR v_tipo <> 'INTERNO' OR v_codigo NOT IN ('ADMIN','RECEP') THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Un trabajador solo puede tener rol ADMIN o RECEP activo';
    END IF;
END$$

CREATE TRIGGER trg_trabajador_rol_bu
BEFORE UPDATE ON trabajador
FOR EACH ROW
BEGIN
    DECLARE v_codigo VARCHAR(20);
    DECLARE v_tipo VARCHAR(20);

    SELECT codigo, tipo_actor INTO v_codigo, v_tipo
    FROM rol WHERE id_rol = NEW.id_rol AND activo = TRUE;

    IF v_tipo IS NULL OR v_codigo IS NULL OR v_tipo <> 'INTERNO' OR v_codigo NOT IN ('ADMIN','RECEP') THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Un trabajador solo puede tener rol ADMIN o RECEP activo';
    END IF;
END$$

CREATE TRIGGER trg_usuario_huesped_rol_bi
BEFORE INSERT ON usuario_huesped
FOR EACH ROW
BEGIN
    DECLARE v_codigo VARCHAR(20);
    DECLARE v_tipo VARCHAR(20);

    SELECT codigo, tipo_actor INTO v_codigo, v_tipo
    FROM rol WHERE id_rol = NEW.id_rol AND activo = TRUE;

    IF v_codigo IS NULL OR v_tipo IS NULL OR v_codigo <> 'CLIENTE' OR v_tipo <> 'CLIENTE' THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La cuenta de huesped debe tener exclusivamente el rol CLIENTE';
    END IF;
END$$

CREATE TRIGGER trg_usuario_huesped_rol_bu
BEFORE UPDATE ON usuario_huesped
FOR EACH ROW
BEGIN
    DECLARE v_codigo VARCHAR(20);
    DECLARE v_tipo VARCHAR(20);

    SELECT codigo, tipo_actor INTO v_codigo, v_tipo
    FROM rol WHERE id_rol = NEW.id_rol AND activo = TRUE;

    IF v_codigo IS NULL OR v_tipo IS NULL OR v_codigo <> 'CLIENTE' OR v_tipo <> 'CLIENTE' THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La cuenta de huesped debe tener exclusivamente el rol CLIENTE';
    END IF;
END$$

DELIMITER ;

INSERT INTO trabajador
    (id_rol, nombre_usuario, password_hash, nombres, apellidos, correo)
SELECT r.id_rol, 'admin_demo', 'REEMPLAZAR_POR_HASH_GENERADO_EN_PHP',
       'Administrador', 'Demo', 'admin.demo@hotel.local'
FROM rol r WHERE r.codigo = 'ADMIN';

INSERT INTO trabajador
    (id_rol, nombre_usuario, password_hash, nombres, apellidos, correo)
SELECT r.id_rol, 'recepcion_demo', 'REEMPLAZAR_POR_HASH_GENERADO_EN_PHP',
       'Recepcionista', 'Demo', 'recepcion.demo@hotel.local'
FROM rol r WHERE r.codigo = 'RECEP';

INSERT INTO huesped
    (tipo_documento, numero_documento, nombres, apellidos, telefono, correo)
VALUES
    ('CC', '1000000001', 'Huésped', 'De Prueba', '3000000000', 'huesped.demo@correo.test');

INSERT INTO usuario_huesped (id_huesped, id_rol, nombre_usuario, password_hash)
SELECT h.id_huesped, r.id_rol, 'huesped_demo', 'REEMPLAZAR_POR_HASH_GENERADO_EN_PHP'
FROM huesped h CROSS JOIN rol r
WHERE h.tipo_documento = 'CC' AND h.numero_documento = '1000000001'
  AND r.codigo = 'CLIENTE';

INSERT INTO temporada (nombre_temporada, fecha_inicio, fecha_fin)
VALUES ('Temporada de prueba', '2020-01-01', '2099-12-31');

INSERT INTO habitacion
    (id_tipo_habitacion, id_estado_habitacion, torre, piso, numero_habitacion)
SELECT th.id_tipo_habitacion, eh.id_estado_habitacion, 1, 2, 201
FROM tipo_habitacion th
CROSS JOIN estado_habitacion eh
WHERE th.tipo_habitacion = 'Individual'
  AND eh.estado_habitacion = 'Disponible';

INSERT INTO habitacion
    (id_tipo_habitacion, id_estado_habitacion, torre, piso, numero_habitacion)
SELECT th.id_tipo_habitacion, eh.id_estado_habitacion, 1, 2, 202
FROM tipo_habitacion th
CROSS JOIN estado_habitacion eh
WHERE th.tipo_habitacion = 'Multiple'
  AND eh.estado_habitacion = 'Disponible';

INSERT INTO tarifa
    (id_tipo_habitacion, id_temporada, cantidad_personas, precio_noche)
SELECT
    th.id_tipo_habitacion,
    te.id_temporada,
    nums.personas,
    100000 + (th.id_tipo_habitacion * 10000) + (nums.personas * 5000)
FROM tipo_habitacion th
CROSS JOIN temporada te
CROSS JOIN (
    SELECT 1 AS personas UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL
    SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL
    SELECT 7 UNION ALL SELECT 8
) nums
WHERE nums.personas BETWEEN th.capacidad_min AND th.capacidad_max
  AND te.nombre_temporada = 'Temporada de prueba';

SET @id_huesped_demo = (
    SELECT id_huesped FROM huesped
    WHERE tipo_documento = 'CC' AND numero_documento = '1000000001'
);
SET @id_recepcionista_demo = (
    SELECT id_trabajador FROM trabajador
    WHERE nombre_usuario = 'recepcion_demo'
);
SET @fecha_entrada_demo = DATE_ADD(CURDATE(), INTERVAL 30 DAY);
SET @fecha_salida_demo = DATE_ADD(CURDATE(), INTERVAL 32 DAY);
SET @id_habitacion_presencial = (
    SELECT id_habitacion FROM habitacion WHERE numero_habitacion = 201
);
SET @id_habitacion_online = (
    SELECT id_habitacion FROM habitacion WHERE numero_habitacion = 202
);

CALL sp_crear_reserva_presencial(
    @id_huesped_demo,
    @id_recepcionista_demo,
    @fecha_entrada_demo,
    @fecha_salida_demo,
    @id_habitacion_presencial,
    1,
    @id_reserva_presencial
);

SET @clave_web_demo = SHA2('solicitud-web-demo-unica-0001', 256);

CALL sp_crear_reserva_online(
    @id_huesped_demo,
    @clave_web_demo,
    'WEB-DEMO-0001',
    @fecha_entrada_demo,
    @fecha_salida_demo,
    @id_habitacion_online,
    2,
    @id_reserva_online
);

SELECT
    r.id_reserva,
    cr.nombre_canal AS canal,
    er.nombre_estado AS estado,
    CONCAT(h.nombres, ' ', h.apellidos) AS huesped,
    t.nombre_usuario AS trabajador,
    r.fecha_entrada,
    r.fecha_salida
FROM reserva r
INNER JOIN canal_reserva cr ON cr.id_canal_reserva = r.id_canal_reserva
INNER JOIN estado_reserva er ON er.id_estado_reserva = r.id_estado_reserva
INNER JOIN huesped h ON h.id_huesped = r.id_huesped
LEFT JOIN trabajador t ON t.id_trabajador = r.id_trabajador
WHERE r.id_reserva IN (@id_reserva_presencial, @id_reserva_online);

SELECT
    ro.id_reserva,
    ro.clave_idempotencia,
    ro.correo_confirmacion,
    cr.estado_envio,
    cr.fecha_envio
FROM reserva_online ro
INNER JOIN comprobante_reserva cr ON cr.id_reserva = ro.id_reserva
WHERE ro.id_reserva = @id_reserva_online;

SELECT * FROM vw_estado_cuenta_reserva
WHERE id_reserva IN (@id_reserva_presencial, @id_reserva_online);

CREATE ROLE IF NOT EXISTS 'rol_hotel_admin'@'%';
CREATE ROLE IF NOT EXISTS 'rol_recepcionista'@'%';
CREATE ROLE IF NOT EXISTS 'rol_app_web'@'%';

GRANT ALL PRIVILEGES ON hotel_san_jose.* TO 'rol_hotel_admin'@'%';

GRANT SELECT ON hotel_san_jose.huesped TO 'rol_recepcionista'@'%';
GRANT SELECT ON hotel_san_jose.reserva TO 'rol_recepcionista'@'%';
GRANT SELECT ON hotel_san_jose.detalle_reserva TO 'rol_recepcionista'@'%';
GRANT SELECT ON hotel_san_jose.estado_reserva TO 'rol_recepcionista'@'%';
GRANT SELECT ON hotel_san_jose.canal_reserva TO 'rol_recepcionista'@'%';
GRANT SELECT ON hotel_san_jose.habitacion TO 'rol_recepcionista'@'%';
GRANT SELECT ON hotel_san_jose.tipo_habitacion TO 'rol_recepcionista'@'%';
GRANT SELECT ON hotel_san_jose.estado_habitacion TO 'rol_recepcionista'@'%';
GRANT SELECT ON hotel_san_jose.vw_habitaciones TO 'rol_recepcionista'@'%';
GRANT SELECT ON hotel_san_jose.vw_estado_cuenta_reserva TO 'rol_recepcionista'@'%';
GRANT EXECUTE ON PROCEDURE hotel_san_jose.sp_crear_reserva_presencial TO 'rol_recepcionista'@'%';
GRANT EXECUTE ON PROCEDURE hotel_san_jose.sp_actualizar_estado_reserva TO 'rol_recepcionista'@'%';
GRANT EXECUTE ON PROCEDURE hotel_san_jose.sp_actualizar_estado_habitacion TO 'rol_recepcionista'@'%';
GRANT EXECUTE ON PROCEDURE hotel_san_jose.sp_agregar_servicio_reserva TO 'rol_recepcionista'@'%';
GRANT EXECUTE ON PROCEDURE hotel_san_jose.sp_generar_factura TO 'rol_recepcionista'@'%';

GRANT SELECT ON hotel_san_jose.vw_habitaciones TO 'rol_app_web'@'%';
GRANT EXECUTE ON PROCEDURE hotel_san_jose.sp_crear_reserva_online TO 'rol_app_web'@'%';
GRANT EXECUTE ON PROCEDURE hotel_san_jose.sp_actualizar_mis_datos TO 'rol_app_web'@'%';
GRANT EXECUTE ON PROCEDURE hotel_san_jose.sp_solicitar_borrado_mis_datos TO 'rol_app_web'@'%';

CREATE USER IF NOT EXISTS 'hotel_admin'@'localhost'
    IDENTIFIED BY 'CAMBIAR_PASSWORD_ADMIN_UNICA';
CREATE USER IF NOT EXISTS 'hotel_recepcion'@'localhost'
    IDENTIFIED BY 'CAMBIAR_PASSWORD_RECEPCION_UNICA';
CREATE USER IF NOT EXISTS 'hotel_web'@'localhost'
    IDENTIFIED BY 'CAMBIAR_PASSWORD_WEB_UNICA';

GRANT 'rol_hotel_admin'@'%' TO 'hotel_admin'@'localhost';
GRANT 'rol_recepcionista'@'%' TO 'hotel_recepcion'@'localhost';
GRANT 'rol_app_web'@'%' TO 'hotel_web'@'localhost';

SET DEFAULT ROLE 'rol_hotel_admin'@'%' TO 'hotel_admin'@'localhost';
SET DEFAULT ROLE 'rol_recepcionista'@'%' TO 'hotel_recepcion'@'localhost';
SET DEFAULT ROLE 'rol_app_web'@'%' TO 'hotel_web'@'localhost';

