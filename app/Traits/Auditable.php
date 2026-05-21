<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

/**
 * Trait de auditoría para modelos Eloquent.
 *
 * Asume que el modelo tiene las columnas:
 * activo, creado_por, creado_el, modificado_por, modificado_el,
 * eliminado_por, eliminado_el.
 *
 * @mixin Model
 *
 * @property int|bool      $activo
 * @property int|null      $creado_por
 * @property mixed         $creado_el
 * @property int|null      $modificado_por
 * @property mixed         $modificado_el
 * @property int|null      $eliminado_por
 * @property mixed         $eliminado_el
 *
 * @method static void creating(\Closure $callback)
 * @method static void updating(\Closure $callback)
 */
trait Auditable
{
    public static function bootAuditable(): void
    {
        static::creating(function (Model $model) {
            $userId = Auth::id();
            if (is_null($model->creado_por)) {
                $model->creado_por = $userId;
            }
            if (is_null($model->creado_el)) {
                $model->creado_el = now();
            }
        });

        static::updating(function (Model $model) {
            $model->modificado_por = Auth::id();
            $model->modificado_el = now();
        });
    }

    public function scopeNoEliminados(Builder $q): Builder
    {
        return $q->whereNull($q->getModel()->getTable() . '.eliminado_el');
    }

    public function scopeActivos(Builder $q): Builder
    {
        return $q->where($q->getModel()->getTable() . '.activo', 1)
                 ->whereNull($q->getModel()->getTable() . '.eliminado_el');
    }

    public function eliminarLogico(): bool
    {
        $this->activo = 0;
        $this->eliminado_por = Auth::id();
        $this->eliminado_el = now();
        return $this->save();
    }
}
