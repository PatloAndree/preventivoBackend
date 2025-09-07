<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Revision;
use App\Models\Imagen;

use Illuminate\Support\Facades\Hash;



class MantenimientoController extends Controller
{
    public function listarrevisiones2(Request $request)
    {
        $proyecto = Proyecto::All();

        if ($user) {
            if (Hash::check($data->password, $user->password)) {
                $token = $user->createToken('example');
                $response['status'] = 1;
                $response['msg'] = 'Login exitoso';
                $response['token'] = $token->plainTextToken;
                $response['user'] = $user;
            } else {
                $response['msg'] = 'Credenciales incorrectas.';
            }
        } else {
            $response['msg'] = 'Usuario no encontrado.';
        }

        return response()->json($response);
    }

    public function listarRevisiones(Request $request)
    {
        $revisiones = Revision::with('tramo')
        ->orderBy('created_at', 'desc')
        ->get();
        // Retornar la respuesta en formato JSON
        return response()->json($revisiones);
    }

     public function listarRevisionesFiltro(Request $request)
    {
        if ($request->riesgo == 'Todos') {
            $revisiones = Revision::with(['tramo','imagenes','user'])
            ->orderBy('created_at', 'desc')
            ->get();
        }
        else{
            $revisiones = Revision::with(['tramo','imagenes','user'])
            ->where('resultado', $request->riesgo)
            ->orderBy('created_at', 'desc')
            ->get();
        }
        // Retornar la respuesta en formato JSON
        return response()->json($revisiones);
    }

    public function listarRevisionesId(Request $request)
    {
        $revisiones = Revision::with('tramo', 'imagenes') 
        ->where('id', $request->id)
        ->orderBy('created_at', 'desc')
        ->first();
        // Retornar la respuesta en formato JSON
        return response()->json($revisiones);
    }

    public function listarRevisionesId44(Request $request)
    {
        try {
            $revisiones = Revision::with('tramo', 'imagenes') 
                ->where('id', $request->id)
                ->orderBy('created_at', 'desc')
                ->first();

            return response()->json([
                'success' => true,
                'data' => $revisiones
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener la revisión: ' . $e->getMessage()
            ], 500);
        }
    }

    public function editarPrediccion(Request $request)
    {
        try {
            // Buscar la revisión por ID (ajusta si usas otro campo)
            $revisiones = Revision::where('id', $request->revisionId)->first();

            if (!$revisiones) {
                return response()->json([
                    'success' => false,
                    'message' => 'Revisión no encontrada.',
                ]);
            }

            // Actualizar campos con los nuevos valores del formulario
            $revisiones->tramo_id = $request->tramo;
            $revisiones->direccion = $request->direccion;
            $revisiones->distrito = "Lima sur";
            $revisiones->altura_elemento = $request->altura;
            $revisiones->distancia = $request->distancia;
            $revisiones->coordenada_lat = "-76.12836"; // puedes usar valores dinámicos si lo deseas
            $revisiones->coordenada_lng = "-13.419931";
            $revisiones->tipo_elemento = $request->tipoElemento;
            $revisiones->estructura = $request->estructura;
            $revisiones->material_apoyo = $request->material;
            $revisiones->nivel_tension = $request->nivelTension;
            $revisiones->estado_estructura = $request->estadoEstructura;
            $revisiones->cantidad_herraje = $request->herraje;
            $revisiones->estado_herraje = $request->estadoHerraje;
            $revisiones->cantidad_abrazadera = $request->collarin;


            $revisiones->save();

            return response()->json([
                'success' => true,
                'message' => 'Predicción editada correctamente.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Hubo un error al editar la predicción: ' . $e->getMessage(),
            ]);
        }
    }


    public function guardarPrediccion(Request $request)
    {
        // $metroc = $request->metroc;
        $tramo = $request->tramo;
        $distrito = 'Lima Sur';
        $direccion = $request->direccion;
        $altura = $request->altura;
        $distancia = $request->distancia;
        $herraje = $request->herraje;
        $collarin = $request->collarin;
        $tipoElemento = $request->tipoElemento;
        $estructura = $request->estructura;
        $estadoEstructura = $request->estadoEstructura;
        $material = $request->material;
        $nivelTension = $request->nivelTension;
        $estadoHerraje = $request->estadoHerraje;
        $codigo = $request->codigo;

        $parametros_str = implode(' ', 
        [
            $tramo,
            escapeshellarg($direccion),
            $altura,
            $distancia,
            $herraje,
            $collarin,
            escapeshellarg($tipoElemento),
            escapeshellarg($estructura),
            escapeshellarg($estadoEstructura),
            escapeshellarg($material),
            escapeshellarg($nivelTension),
            escapeshellarg($estadoHerraje),
        ]);

        $ruta_script = base_path('Mantenimiento.py');
        $ruta_script2 = '"' . $ruta_script . '"';
        $resultado = shell_exec("python $ruta_script2 $parametros_str  2>&1");
        $valores = json_decode($resultado, true);
        
        if (is_array($valores)) {
            $resultado = $valores[0];
            $riesgo = $valores[1];
            $porcentajefalla = $valores[2];
            $gasto_predicho = $valores[3];
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Error al procesar el resultado del script.',
            ]);
        }
        
        $rutaImagen = null;
        if ($request->hasFile('imagen')) {
            $file = $request->file('imagen');
            $nombreArchivo = time() . '_' . $file->getClientOriginalName();
            $rutaImagen = $file->storeAs('imagenes_revision', $nombreArchivo, 'public');
            $rutaImagen = 'storage/' . $rutaImagen; // ruta pública para acceso vía URL     
        }

        try {
            $revisiones = new Revision();
            $revisiones->user_id = 1;
            $revisiones->tramo_id = $request->tramo;
            $revisiones->id_consol = $request->codigo;
            $revisiones->fecha_revision = $request->fecha;
            $revisiones->direccion = $request->direccion;
            $revisiones->distrito = "Lima sur";
            $revisiones->altura_elemento = $request->altura;
            $revisiones->distancia = $request->distancia;
            $revisiones->coordenada_lat = $request->latitud;
            $revisiones->coordenada_lng = $request->longitud;
            $revisiones->tipo_elemento = $request->tipoElemento;
            $revisiones->estructura = $request->estructura;
            $revisiones->material_apoyo = $request->material;
            $revisiones->nivel_tension = $request->nivelTension;
            $revisiones->estado_estructura = $request->estadoEstructura;
            $revisiones->cantidad_herraje = $request->herraje;
            $revisiones->estado_herraje = $request->estadoHerraje;
            $revisiones->cantidad_abrazadera = $request->collarin;
            $revisiones->falla = $porcentajefalla;
            $revisiones->riesgo_falla = $riesgo;
            $revisiones->resultado = $resultado;
            $revisiones->gasto_predicho = $gasto_predicho;

            $revisiones->save();
            $revisionId = $revisiones->id;

            if ($rutaImagen) {
                $imagen = new Imagen();
                $imagen->revision_id = $revisionId;
                $imagen->ruta = $rutaImagen;
                $imagen->save();
            }

            return response()->json([
                'success' => true,
                'message' => 'Prediccion creada correctamente.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Hubo un error al crear la prediccion: ' . $e->getMessage(),
            ]);
        }

    }
}
