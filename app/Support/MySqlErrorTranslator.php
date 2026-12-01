<?php

namespace App\Support;

use App\Exceptions\AppException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use PDOException;

/**
 * Traduce los errores de MySQL (triggers, procedimientos, restricciones) a mensajes para el usuario.
 * Los mensajes de SIGNAL SQLSTATE '45000' escritos en la base de datos se muestran tal cual.
 */
class MySqlErrorTranslator
{
    private const CHECK_MESSAGES = [
        'chk_torre_piso_habitacion' =>
            'La combinación de torre, piso y número de habitación no es válida '
            . '(Torre 1: piso 2 → 201-209, piso 3 → 301-307; Torre 2: piso 2 → 210-221, piso 3 → 310-321).',
        'chk_capacidad_tipo' =>
            'La capacidad mínima debe ser al menos 1 y la capacidad máxima no puede ser menor que la mínima.',
            'chk_temporada_fechas' => 'La fecha de fin no puede ser anterior a la fecha de inicio.',
'chk_tarifa_precio' => 'El precio por noche debe ser mayor que cero.',
'chk_tarifa_personas' => 'La cantidad de personas debe ser al menos 1.',
'chk_precio_servicio' => 'El precio del servicio debe ser mayor que cero.',
'chk_reserva_fechas' => 'La fecha de salida debe ser posterior a la fecha de entrada.',
'chk_detalle_personas' => 'La cantidad de personas debe ser al menos 1.',
'chk_cantidad_consumo' => 'La cantidad debe ser al menos 1.',
    ];

    private const UNIQUE_MESSAGES = [
        'uq_numero_habitacion' => 'Ya existe una habitación con ese número.',
        'uq_tipo_habitacion' => 'Ya existe un tipo de habitación con ese nombre.',
        'uq_trabajador_usuario' => 'Ya existe un trabajador con ese nombre de usuario.',
'uq_trabajador_correo' => 'Ya existe un trabajador con ese correo.',
'uq_rol_codigo' => 'Ya existe un rol con ese código.',
'uq_rol_nombre' => 'Ya existe un rol con ese nombre.',
'uq_nombre_temporada' => 'Ya existe una temporada con ese nombre.',
'uq_nombre_servicio' => 'Ya existe un servicio con ese nombre.',
'uq_tarifa_servicio' => 'Ya existe una tarifa para ese servicio en esa temporada.',
'uq_tarifa' => 'Ya existe una tarifa para ese tipo de habitación, temporada y cantidad de personas.',
'uq_huesped_documento' => 'Ya existe un huésped con ese tipo y número de documento.',
'uq_usuario_huesped_nombre' => 'Ya existe una cuenta con ese nombre de usuario.',
'uq_usuario_huesped_huesped' => 'Este huésped ya tiene una cuenta.',
'uq_reserva_habitacion' => 'Esa habitación ya está asignada a la reserva.',

    ];

    public static function translate(QueryException $e): AppException
    {
        $previous = $e->getPrevious();
        $info = ($previous instanceof PDOException && is_array($previous->errorInfo)) ? $previous->errorInfo : [];

        $sqlState = (string) ($info[0] ?? '');
        $driverCode = (int) ($info[1] ?? 0);
        $driverMessage = (string) ($info[2] ?? $e->getMessage());

        // Regla de negocio lanzada por un trigger o procedimiento de la base de datos.
        if ($sqlState === '45000') {
            return new AppException($driverMessage, 422);
        }

        switch ($driverCode) {
            case 1062: // duplicado en clave única
                foreach (self::UNIQUE_MESSAGES as $key => $message) {
                    if (str_contains($driverMessage, $key)) {
                        return new AppException($message, 409);
                    }
                }
                return new AppException('Ya existe un registro con ese valor único.', 409);

            case 1451: // la fila está referenciada por otras
                return new AppException(
                    'No se puede eliminar o modificar el registro porque otros registros dependen de él.',
                    409
                );

            case 1452: // la clave foránea no existe
                return new AppException('Se hace referencia a un registro que no existe.', 422);

            case 3819: // CHECK incumplido
                foreach (self::CHECK_MESSAGES as $key => $message) {
                    if (str_contains($driverMessage, $key)) {
                        return new AppException($message, 422);
                    }
                }
                return new AppException('Los datos no cumplen una regla de validación de la base de datos.', 422);

            case 1048: // NULL en columna obligatoria
            case 1264: // valor fuera de rango
            case 1406: // texto demasiado largo
            case 1366: // valor incorrecto
                return new AppException('Alguno de los valores enviados no es válido para la base de datos.', 422);
        }

        // Error inesperado: se registra en storage/logs y no se expone al usuario.
        Log::error('[MySQL] ' . $e->getMessage());
        return new AppException('Ocurrió un error al acceder a la base de datos.', 500);
    }
}
