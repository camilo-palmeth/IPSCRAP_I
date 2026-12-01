<?php

namespace App\Repositories;

use App\Models\Huesped;
use App\Models\UsuarioHuesped;
use Illuminate\Support\Facades\DB;

class HuespedRepository extends BaseRepository
{
    /** Máximo de filas del listado: para ver más, se afina la búsqueda. */
    public const LIMITE_LISTADO = 200;

    /**
     * Huéspedes con el estado de su cuenta (cuenta_activa es null si no tiene cuenta).
     * Busca por documento, nombres, apellidos o correo.
     *
     * @return array[]
     */
    public function buscar(?string $texto): array
    {
        return $this->guard(function () use ($texto): array {
            $consulta = DB::table('huesped as h')
                ->leftJoin('usuario_huesped as u', 'u.id_huesped', '=', 'h.id_huesped')
                ->select(
                    'h.id_huesped', 'h.tipo_documento', 'h.numero_documento', 'h.nombres',
                    'h.apellidos', 'h.telefono', 'h.correo', 'u.activo as cuenta_activa'
                );

            if ($texto !== null && $texto !== '') {
                $patron = '%' . addcslashes($texto, '%_\\') . '%';
                $consulta->where(function ($q) use ($patron) {
                    $q->where('h.numero_documento', 'like', $patron)
                        ->orWhere('h.nombres', 'like', $patron)
                        ->orWhere('h.apellidos', 'like', $patron)
                        ->orWhere('h.correo', 'like', $patron)
                        ->orWhereRaw("CONCAT(h.nombres, ' ', h.apellidos) like ?", [$patron]);
                });
            }

            return $consulta
                ->orderBy('h.apellidos')
                ->orderBy('h.nombres')
                ->limit(self::LIMITE_LISTADO)
                ->get()
                ->map(fn ($fila) => (array) $fila)
                ->all();
        });
    }

    public function findById(int $id): ?Huesped
    {
        return $this->guard(fn () => Huesped::query()->find($id));
    }

    /** Inserta y devuelve el id generado. */
    public function create(array $data): int
    {
        return $this->guard(fn () => (int) Huesped::query()->create($data)->getKey());
    }

    public function update(Huesped $huesped, array $data): void
    {
        $this->guard(fn () => $huesped->fill($data)->save());
    }

    public function findCuenta(int $idHuesped): ?UsuarioHuesped
    {
        return $this->guard(fn () => UsuarioHuesped::query()->where('id_huesped', $idHuesped)->first());
    }

    public function createCuenta(array $data): int
    {
        return $this->guard(fn () => (int) UsuarioHuesped::query()->create($data)->getKey());
    }

    public function updateCuenta(UsuarioHuesped $cuenta, array $data): void
    {
        $this->guard(fn () => $cuenta->fill($data)->save());
    }

    /** Id del rol CLIENTE activo (el único que admite una cuenta de huésped), o null. */
    public function idRolCliente(): ?int
    {
        return $this->guard(function (): ?int {
            $id = DB::table('rol')->where('codigo', 'CLIENTE')->where('activo', 1)->value('id_rol');
            return $id === null ? null : (int) $id;
        });
    }
}
