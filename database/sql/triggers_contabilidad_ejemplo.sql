-- =============================================================================
-- FINORA - SISTEMA DE GESTIÓN COMERCIAL Y CONTABLE
-- Archivo Demostrativo: Triggers SQL para Generación Automática de Asientos
-- Motor Objetivo: MySQL 8.0+ / MariaDB 10.4+
-- Normativa Aplicada: Ley 843 de Bolivia (13% IVA, 3% IT, 87% Venta Neta)
-- =============================================================================
-- PROPÓSITO ACADÉMICO / TÉCNICO:
-- Este script muestra cómo se implementaría la contraparte en Base de Datos Pura
-- (RDBMS Triggers) del mecanismo actual de Observers de Laravel (Capa de Aplicación).
--
-- COMPARATIVA ARQUITECTÓNICA:
-- 1. Observers (Capa de Dominio en PHP):
--    - Gestiona el Costo Promedio Ponderado (CPP) dinámico recorriendo el Kardex.
--    - Obtiene la autoría del usuario autenticado en la sesión web (auth()->id()).
--    - Permite pruebas unitarias automatizadas con PHPUnit y SQLite en memoria.
-- 2. Triggers SQL (Capa de Persistencia en MySQL):
--    - Se ejecutan directamente en el motor de base de datos tras un INSERT/UPDATE.
--    - Independientes de la aplicación externa, pero fuertemente acoplados a la sintaxis del motor RDBMS.
-- =============================================================================

DELIMITER $$

-- -----------------------------------------------------------------------------
-- TRIGGER 1: Contabilización Automática de Ventas Confirmadas
-- Disparador: AFTER UPDATE ON ventas
-- Acción: Al cambiar el estado a 'CONFIRMADA', inserta el asiento y sus 5 partidas.
-- -----------------------------------------------------------------------------
DROP TRIGGER IF EXISTS tr_ventas_contabilizar_after_update$$

CREATE TRIGGER tr_ventas_contabilizar_after_update
AFTER UPDATE ON ventas
FOR EACH ROW
BEGIN
    -- Variables para identificadores de cuentas contables
    DECLARE v_cuenta_debe_id BIGINT UNSIGNED;
    DECLARE v_cuenta_it_gasto_id BIGINT UNSIGNED;
    DECLARE v_cuenta_venta_neta_id BIGINT UNSIGNED;
    DECLARE v_cuenta_debito_iva_id BIGINT UNSIGNED;
    DECLARE v_cuenta_it_pagar_id BIGINT UNSIGNED;
    
    -- Variables para montos tributarios desglosados
    DECLARE v_total DECIMAL(12, 2);
    DECLARE v_neto DECIMAL(12, 2);
    DECLARE v_iva DECIMAL(12, 2);
    DECLARE v_it DECIMAL(12, 2);
    
    -- Variables de control de comprobante
    DECLARE v_tipo_comprobante VARCHAR(10);
    DECLARE v_prefijo VARCHAR(5);
    DECLARE v_anio INT;
    DECLARE v_correlativo INT;
    DECLARE v_numero_comprobante VARCHAR(30);
    DECLARE v_asiento_id BIGINT UNSIGNED;
    DECLARE v_glosa VARCHAR(255);

    -- Solo ejecutar si el estado cambia a 'CONFIRMADA' y antes no lo estaba
    IF NEW.estado = 'CONFIRMADA' AND (OLD.estado IS NULL OR OLD.estado <> 'CONFIRMADA') THEN
        
        -- 1. Determinar tipo de comprobante y cuenta deudora según Forma de Pago
        IF NEW.forma_pago = 'CONTADO' THEN
            SET v_tipo_comprobante = 'ING';
            SET v_prefijo = 'CI';
            -- Si el método es bancario (QR, Transferencia, Tarjeta) va a Bancos (1.1.1.02.01), si no a Caja (1.1.1.01.01)
        SELECT id INTO v_cuenta_debe_id FROM cuentas_contables WHERE codigo = '1.1.1.01.01' LIMIT 1;
        ELSE
            SET v_tipo_comprobante = 'TRS';
            SET v_prefijo = 'CT';
            -- A Crédito: Cuentas por Cobrar Clientes (1.1.2.01.01)
        SELECT id INTO v_cuenta_debe_id FROM cuentas_contables WHERE codigo = '1.1.2.01.01' LIMIT 1;
        END IF;

        -- 2. Obtener IDs de cuentas contables según normativa de Bolivia
        SELECT id INTO v_cuenta_it_gasto_id   FROM cuentas_contables WHERE codigo = '6.1.1.01.01' LIMIT 1; -- IT Gasto (3%)
        SELECT id INTO v_cuenta_venta_neta_id FROM cuentas_contables WHERE codigo = '4.1.1.01.01' LIMIT 1; -- Ventas Netas (87%)
        SELECT id INTO v_cuenta_debito_iva_id FROM cuentas_contables WHERE codigo = '2.1.2.01.01' LIMIT 1; -- Débito Fiscal IVA (13%)
        SELECT id INTO v_cuenta_it_pagar_id   FROM cuentas_contables WHERE codigo = '2.1.2.02.01' LIMIT 1; -- IT por Pagar (3%)

        -- 3. Calcular importes con redondeo a 2 decimales
        SET v_total = ROUND(NEW.total, 2);
        SET v_neto  = ROUND(v_total * 0.87, 2);
        SET v_iva   = ROUND(v_total - v_neto, 2); -- Garantiza que Neto + IVA = Total exacto
        SET v_it    = ROUND(v_total * 0.03, 2);

        -- 4. Generar correlativo oficial (ej. CI-2026-00001)
        SET v_anio = YEAR(COALESCE(NEW.fecha, NOW()));
        SELECT COALESCE(MAX(CAST(SUBSTRING_INDEX(numero, '-', -1) AS UNSIGNED)), 0) + 1 
          INTO v_correlativo
          FROM asientos 
         WHERE tipo_comprobante = v_tipo_comprobante AND YEAR(fecha) = v_anio;

        SET v_numero_comprobante = CONCAT(v_prefijo, '-', v_anio, '-', LPAD(v_correlativo, 5, '0'));
        SET v_glosa = CONCAT('Venta #', NEW.id, ' [', NEW.forma_pago, '] - Facturación Ley 843 por Bs ', FORMAT(v_total, 2));

        -- 5. Insertar Cabecera del Asiento Contable
        INSERT INTO asientos (
            tipo_comprobante,
            numero,
            fecha,
            glosa,
            estado,
            contabilizable_type,
            contabilizable_id,
            total_debe,
            total_haber,
            usuario_id,
            created_at,
            updated_at
        ) VALUES (
            v_tipo_comprobante,
            v_numero_comprobante,
            COALESCE(NEW.fecha, CURRENT_DATE()),
            v_glosa,
            'APROBADO',
            'App\\Models\\Venta',
            NEW.id,
            v_total + v_it,
            v_total + v_it,
            NEW.registrado_por_usuario_id,
            NOW(),
            NOW()
        );

        SET v_asiento_id = LAST_INSERT_ID();

        -- 6. Insertar Partidas del Asiento (Partida Doble)
        -- Línea 1: Ingreso a Caja/Banco o Cuenta por Cobrar (Debe 100%)
        INSERT INTO detalles_asiento (asiento_id, cuenta_contable_id, glosa_detalle, debe, haber, created_at, updated_at)
        VALUES (v_asiento_id, v_cuenta_debe_id, 'Cobro / Ingreso por venta de mercaderías', v_total, 0.00, NOW(), NOW());

        -- Línea 2: Impuesto a las Transacciones (Debe 3% Gasto)
        INSERT INTO detalles_asiento (asiento_id, cuenta_contable_id, glosa_detalle, debe, haber, created_at, updated_at)
        VALUES (v_asiento_id, v_cuenta_it_gasto_id, 'Impuesto a las Transacciones (3%) Ley 843', v_it, 0.00, NOW(), NOW());

        -- Línea 3: Ventas Netas (Haber 87% Ingreso Operativo)
        INSERT INTO detalles_asiento (asiento_id, cuenta_contable_id, glosa_detalle, debe, haber, created_at, updated_at)
        VALUES (v_asiento_id, v_cuenta_venta_neta_id, 'Ventas de mercaderías netas facturadas (87%)', 0.00, v_neto, NOW(), NOW());

        -- Línea 4: Débito Fiscal IVA (Haber 13% Pasivo Fiscal)
        INSERT INTO detalles_asiento (asiento_id, cuenta_contable_id, glosa_detalle, debe, haber, created_at, updated_at)
        VALUES (v_asiento_id, v_cuenta_debito_iva_id, 'Débito Fiscal IVA (13%) s/ venta', 0.00, v_iva, NOW(), NOW());

        -- Línea 5: Impuesto a las Transacciones por Pagar (Haber 3% Pasivo Fiscal)
        INSERT INTO detalles_asiento (asiento_id, cuenta_contable_id, glosa_detalle, debe, haber, created_at, updated_at)
        VALUES (v_asiento_id, v_cuenta_it_pagar_id, 'IT por pagar a Impuestos Nacionales (3%)', 0.00, v_it, NOW(), NOW());

    END IF;
END$$

-- -----------------------------------------------------------------------------
-- TRIGGER 2: Contabilización Automática de Compras Recibidas
-- Disparador: AFTER UPDATE ON compras
-- Acción: Al cambiar a 'RECIBIDA', ingresa 87% a Inventario y 13% a Crédito Fiscal.
-- -----------------------------------------------------------------------------
DROP TRIGGER IF EXISTS tr_compras_contabilizar_after_update$$

CREATE TRIGGER tr_compras_contabilizar_after_update
AFTER UPDATE ON compras
FOR EACH ROW
BEGIN
    DECLARE v_cuenta_inventario_id BIGINT UNSIGNED;
    DECLARE v_cuenta_credito_iva_id BIGINT UNSIGNED;
    DECLARE v_cuenta_haber_id BIGINT UNSIGNED;
    
    DECLARE v_total DECIMAL(12, 2);
    DECLARE v_neto DECIMAL(12, 2);
    DECLARE v_iva DECIMAL(12, 2);
    
    DECLARE v_tipo_comprobante VARCHAR(10);
    DECLARE v_prefijo VARCHAR(5);
    DECLARE v_anio INT;
    DECLARE v_correlativo INT;
    DECLARE v_numero_comprobante VARCHAR(30);
    DECLARE v_asiento_id BIGINT UNSIGNED;

    IF NEW.estado = 'RECIBIDA' AND (OLD.estado IS NULL OR OLD.estado <> 'RECIBIDA') THEN
        
        -- Cuentas deudoras (87% inventario y 13% crédito fiscal)
        SELECT id INTO v_cuenta_inventario_id  FROM cuentas_contables WHERE codigo = '1.1.3.01.01' LIMIT 1;
        SELECT id INTO v_cuenta_credito_iva_id FROM cuentas_contables WHERE codigo = '1.1.2.03.01' LIMIT 1;
        
        -- Cuenta acreedora según forma de pago
        IF NEW.forma_pago = 'CREDITO' THEN
            SET v_tipo_comprobante = 'TRS';
            SET v_prefijo = 'CT';
            SELECT id INTO v_cuenta_haber_id FROM cuentas_contables WHERE codigo = '2.1.1.01.01' LIMIT 1; -- Cuentas por Pagar
        ELSE
            SET v_tipo_comprobante = 'EGR';
            SET v_prefijo = 'CE';
            SELECT id INTO v_cuenta_haber_id FROM cuentas_contables WHERE codigo = '1.1.1.01.01' LIMIT 1; -- Caja M/N
        END IF;

        SET v_total = ROUND(NEW.total, 2);
        SET v_neto  = ROUND(v_total * 0.87, 2);
        SET v_iva   = ROUND(v_total - v_neto, 2);

        SET v_anio = YEAR(COALESCE(NEW.fecha_recepcion, NOW()));
        SELECT COALESCE(MAX(CAST(SUBSTRING_INDEX(numero, '-', -1) AS UNSIGNED)), 0) + 1 
          INTO v_correlativo
          FROM asientos 
         WHERE tipo_comprobante = v_tipo_comprobante AND YEAR(fecha) = v_anio;

        SET v_numero_comprobante = CONCAT(v_prefijo, '-', v_anio, '-', LPAD(v_correlativo, 5, '0'));

        INSERT INTO asientos (
            tipo_comprobante, numero, fecha, glosa, estado, contabilizable_type, contabilizable_id,
            total_debe, total_haber, usuario_id, created_at, updated_at
        ) VALUES (
            v_tipo_comprobante, v_numero_comprobante, COALESCE(NEW.fecha_recepcion, CURRENT_DATE()),
            CONCAT('Compra #', NEW.id, ' recibida de proveedor - Total Bs ', FORMAT(v_total, 2)),
            'APROBADO', 'App\\Models\\Compra', NEW.id, v_total, v_total, NEW.registrado_por_usuario_id, NOW(), NOW()
        );

        SET v_asiento_id = LAST_INSERT_ID();

        -- Partidas
        INSERT INTO detalles_asiento (asiento_id, cuenta_contable_id, glosa_detalle, debe, haber, created_at, updated_at)
        VALUES (v_asiento_id, v_cuenta_inventario_id, 'Ingreso a almacén de mercaderías (87% neto)', v_neto, 0.00, NOW(), NOW());

        INSERT INTO detalles_asiento (asiento_id, cuenta_contable_id, glosa_detalle, debe, haber, created_at, updated_at)
        VALUES (v_asiento_id, v_cuenta_credito_iva_id, 'Crédito Fiscal IVA (13%) s/ factura proveedor', v_iva, 0.00, NOW(), NOW());

        INSERT INTO detalles_asiento (asiento_id, cuenta_contable_id, glosa_detalle, debe, haber, created_at, updated_at)
        VALUES (v_asiento_id, v_cuenta_haber_id, 'Desembolso o compromiso de pago por compra', 0.00, v_total, NOW(), NOW());

    END IF;
END$$

DELIMITER ;
