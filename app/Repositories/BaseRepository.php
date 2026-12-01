<?php

namespace App\Repositories;

use App\Support\MySqlErrorTranslator;
use Illuminate\Database\QueryException;

/** Base de los repositorios: traducción uniforme de errores de MySQL. */
abstract class BaseRepository
{
    /** Ejecuta una operación y convierte cualquier QueryException en AppException. */
    protected function guard(callable $operation): mixed
    {
        try {
            return $operation();
        } catch (QueryException $e) {
            throw MySqlErrorTranslator::translate($e);
        }
    }
}
