<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller; //Creo que esta es otra solucion
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class PerfilController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('perfil.index');
    }

    public function store(Request $request)
    {

        $request->request->add(['username' => Str::slug($request->username)]);

        $request->validate([
            'username' => ['required', 'string', 'max:20', 'min:3', 'unique:users', 'alpha_dash'],
        ]);

        if ($request->imagen) {
            // Importar la librería de Gd usando el Driver
            $manager = new ImageManager(new Driver());

            // Leer el archivo enviado desde el formulario
            $imagen = $request->file('imagen');

            // Generar un id único para las imagenes
            $nombreImagen = Str::uuid() . "." . $imagen->extension();

            // Guardar la imagen al servidor
            $imagenServidor = $manager->read($imagen);

            // Redimencionamos la imagen con intervention
            $imagenServidor->scale(1000, 1000);

            if (!file_exists(public_path('perfiles'))) {
                mkdir(public_path('perfiles'), 0777, true);
            }

            // Agregamos la imagen a la  carpeta en public donde se guardaran las imagenes
            $imagenesPath = public_path('perfiles') . '/' . $nombreImagen;

            // Una vez procesada la imagen entonces guardamos la imagen en la carpeta que creamos
            $imagenServidor->save($imagenesPath);
        }

        //Guardar cambios

        $usuario = User::find(Auth()->user()->id);

        $usuario->username = $request->username;
        $usuario->imagen = $nombreImagen ?? auth()->user()->imagen ?? '';
        $usuario->save();

        //Redireccionar usario
        return redirect()->route('posts.index', $usuario->username);
    }
}
