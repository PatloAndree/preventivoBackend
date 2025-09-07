<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class ApiController extends Controller
{

    public function login(Request $request){

        // $response = ["status"=>0,"msg"=>"","token"=>""];
        $response = ["status" => 0, "msg" => "", "token" => "", "user" => null];
        $data = json_decode($request->getContent());
        $user = User::where('email',$data->email)->first();

        if($user){

            if(Hash::check($data->password,$user->password)){

                $token = $user->createToken("example");
                $response["status"] = 1;
                $response["msg"] = "Login exitoso";
                $response["token"] = $token->plainTextToken;
                $response["user"] = $user;

            }else{
                $response["msg"] = "Credenciales incorrectas.";
            }

        }else{
            $response["msg"] = "Usuario no encontrado.";
        }

        return response()->json($response);        
    }

    public function crearUsuario(Request $request) {

        $response = ["status" => 0, "msg" => "", "user" => null];
    
        // Validar los campos del request
        $validatedData = $request->validate([
            'nombre' => 'required|string|max:255',
            'correo' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
        ]);
    
        try {
            // Crear un nuevo usuario
            $user = new User();
            $user->name = $request->nombre;
            $user->email = $request->correo;
            $user->rol = $request->rol;
            $user->password = Hash::make($request->password);  // Encriptar la contraseña
            $user->save();
    
            $response["status"] = 1;
            $response["msg"] = "Usuario creado exitosamente";
            $response["user"] = $user;
    
        } catch (\Exception $e) {
            // Manejar excepciones
            $response["msg"] = "Error al crear el usuario: " . $e->getMessage();
        }
    
        return response()->json($response);
    }
    
    public function editarUsuario(Request $request) {

        $response = ["status" => 0, "msg" => "", "user" => null];
        
        $user = User::find($request->userId); 
    
        if ($user) {
            // Actualizar los campos del usuario con los datos recibidos
            $user->name = $request->nombre ?? $user->name;
            $user->email = $request->correo ?? $user->email;
            // Si estás actualizando la contraseña, asegúrate de encriptarla
            if (isset($request->password)) {
                $user->password = Hash::make($request->password);
            }
            // Guardar los cambios
            $user->save();
    
            $response["status"] = 1;
            $response["msg"] = "Usuario actualizado exitosamente";
            $response["user"] = $user;
    
        } else {
            $response["msg"] = "Usuario no encontrado.";
        }
    
        return response()->json($response);
    }

   
    
}