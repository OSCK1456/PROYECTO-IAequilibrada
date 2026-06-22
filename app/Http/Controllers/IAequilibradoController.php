<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IAequilibradoController extends Controller
{
    public function registrarActividad(Request $request) {
        $usuario_id = 1; 

        DB::table('actividades')->insert([
            'usuario_id' => $usuario_id,
            'tipo' => $request->tipo,
            'duracion' => $request->duracion,
            'created_at' => now()
        ]);

        return response()->json([
            'colorAlerta' => 'verde',
            'mensaje' => '¡Tu actividad de ' . $request->tipo . ' (' . $request->duracion . ' min) se guardó con éxito en la Base de Datos!'
        ]);
    }

    public function obtenerProgreso($id) {
        $actividades = DB::table('actividades')->where('usuario_id', $id)->count();
        $porcentaje = min($actividades * 20, 100); 

        return response()->json([
            'progresoSemanal' => $porcentaje . '%',
            'actividadesCompletadas' => $actividades,
            'mensaje' => '¡Sigue así! Estás mejorando tus hábitos.'
        ]);
    }

public function actualizarPerfil(Request $request, $id) {
        // 1. Ejecutar el algoritmo del IMC con el peso y estatura que manda el usuario
        $imcData = $this->calcularEIntegrarIMC($request->peso, $request->estatura);
        
        // 2. Guardar absolutamente todo en la Base de Datos (incluyendo el IMC calculado)
        DB::table('usuarios')->where('id', $id)->update([
            'nombre' => $request->nombre,
            'peso' => $request->peso,
            'estatura' => $request->estatura,
            'imc' => $imcData ? $imcData['imc_numerico'] : null,
            'preferencias' => $request->preferencias,
            'updated_at' => now()
        ]);

        return response()->json([
            'mensaje' => '¡Datos y cálculo de IMC actualizados y guardados con éxito en la BD!',
            'imc_calculado' => $imcData
        ]);
    }
    public function eliminarCuenta($id) {
        DB::table('usuarios')->where('id', $id)->delete();
        return response()->json(['mensaje' => 'Cuenta eliminada permanentemente.']);
    }

    // ALGORITMO INTEGRADO: CÁLCULO DEL IMC
    public function calcularEIntegrarIMC($peso, $estatura) {
        if ($estatura <= 0) return null;
        
        $imc = $peso / ($estatura * $estatura); 
        $clasificacion = '';
        
        if ($imc < 18.5) $clasificacion = 'Bajo peso';
        elseif ($imc >= 18.5 && $imc <= 24.9) $clasificacion = 'Peso normal';
        elseif ($imc >= 25 && $imc <= 29.9) $clasificacion = 'Sobrepeso';
        else $clasificacion = 'Obesidad';

        return [
            'imc_numerico' => round($imc, 2),
            'clasificacion_nutricional' => $clasificacion
        ];
    }
}