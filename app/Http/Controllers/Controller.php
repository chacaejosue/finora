<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

abstract class Controller
{
    /**
     * Guarda en sesión la URL de listado previa (incluyendo ?page=N y filtros)
     * para volver al mismo punto tras editar un registro.
     */
    protected function recordarRetorno(string $clave, string $rutaBase): void
    {
        $anterior = url()->previous();
        $pathAnterior = parse_url($anterior, PHP_URL_PATH) ?: '';
        $pathEsperado = parse_url(route($rutaBase), PHP_URL_PATH) ?: '';

        if ($pathAnterior === $pathEsperado) {
            session()->put("finora.retorno.{$clave}", $anterior);
        }
    }

    /**
     * Redirige a la URL de listado guardada (conservando página y filtros)
     * o a la ruta base si no existe retorno previo.
     */
    protected function redirigirRetorno(string $clave, string $rutaBase): RedirectResponse
    {
        $url = session()->pull("finora.retorno.{$clave}");
        if (is_string($url) && $url !== '') {
            return redirect()->to($url);
        }

        return redirect()->route($rutaBase);
    }
}
