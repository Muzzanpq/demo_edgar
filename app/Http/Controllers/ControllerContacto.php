<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contacto;

class ControllerContacto extends Controller
{
    public function index()
    {
        $contactos = Contacto::all();
        return view('contactos.index', compact('contactos'));
    }

    public function create()
    {
        return view('contactos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'nombre'  => 'required|min:5',
                'correo'  => 'required|email',
                'mensaje' => 'required|min:10|max:255',
            ],
            [
                'nombre.required'  => 'El nombre es obligatorio.',
                'nombre.min'       => 'El nombre debe tener al menos 5 caracteres.',
                'correo.required'  => 'El correo es obligatorio.',
                'correo.email'     => 'El correo no es válido.',
                'mensaje.required' => 'El mensaje es obligatorio.',
                'mensaje.min'      => 'El mensaje debe tener al menos 10 caracteres.',
                'mensaje.max'      => 'El mensaje no puede exceder 255 caracteres.',
            ]
        );

        Contacto::create($validated);

        return redirect()->route('contactos.index')
            ->with('success', 'Mensaje guardado en la base de datos');
    }

    public function show(string $id)
    {
        $contacto = Contacto::findOrFail($id);
        return view('contactos.show', compact('contacto'));
    }

    public function edit(string $id)
    {
        $contacto = Contacto::findOrFail($id);
        return view('contactos.edit', compact('contacto'));
    }

    public function update(Request $request, string $id)
    {
        $contacto = Contacto::findOrFail($id);

        $validated = $request->validate(
            [
                'nombre'  => 'required|min:5',
                'correo'  => 'required|email',
                'mensaje' => 'required|min:10|max:255',
            ],
            [
                'nombre.required'  => 'El nombre es obligatorio.',
                'nombre.min'       => 'El nombre debe tener al menos 5 caracteres.',
                'correo.required'  => 'El correo es obligatorio.',
                'correo.email'     => 'El correo no es valido.',
                'mensaje.required' => 'El mensaje es obligatorio.',
                'mensaje.min'      => 'El mensaje debe tener al menos 10 caracteres.',
                'mensaje.max'      => 'El mensaje no puede exceder 255 caracteres.',
            ]
        );

        $contacto->update($validated);

        return redirect()->route('contactos.index')
            ->with('success', 'Contacto actualizado correctamente.');
    }

    public function destroy(string $id)
    {
        $contacto = Contacto::findOrFail($id);
        $contacto->delete();

        return redirect()->route('contactos.index')
            ->with('success', 'Contacto eliminado correctamente.');
    }
}