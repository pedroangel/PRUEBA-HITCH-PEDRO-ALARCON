<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use Illuminate\Validation\ValidationException;

class PaymentsController extends Controller
{
    public function index()
    {
        $payments = Payment::all();
        return view('payments.list', compact('payments'));
    }

    public function create()
    {
        return view('payments.create');
    }

    public function store(Request $request)
    {
        try {
            // Validación robusta de los campos
            $validated = $request->validate([
                'description' => 'required|string|max:255',
                'price' => 'required|numeric|min:0',
            ], [
                'description.required' => 'El campo descripción es obligatorio.',
                'description.string' => 'La descripción debe ser un texto válido.',
                'description.max' => 'La descripción no puede exceder los 255 caracteres.',
                'price.required' => 'El campo precio es obligatorio.',
                'price.numeric' => 'El precio debe ser un número válido.',
                'price.min' => 'El precio no puede ser negativo.',
            ]);

            // Crear el pago con los datos validados
            Payment::create([
                'description' => $validated['description'],
                'price' => $validated['price'],
            ]);

            return redirect()->route('payments')
                ->with('alert-success', 'Pago creado correctamente.');
        } catch (ValidationException $e) {
            // Capturar errores de validación y redirigir de vuelta con los errores
            return redirect()->route('payments-create')
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            // Capturar cualquier otro error inesperado
            return redirect()->route('payments-create')
                ->with('alert-error', 'Ocurrió un error inesperado al crear el pago. Por favor, intenta nuevamente.')
                ->withInput();
        }
    }

    public function edit($id)
    {
        try {
            $payment = Payment::findOrFail($id);
            return view('payments.edit', compact('payment'));
        } catch (\Exception $e) {
            return redirect()->route('payments')
                ->with('alert-error', 'El pago que intentas editar no existe.');
        }
    }

    public function update(Request $request, $id)
    {
        try {
            // Validación robusta para la actualización
            $validated = $request->validate([
                'description' => 'required|string|max:255',
                'price' => 'required|numeric|min:0',
            ], [
                'description.required' => 'El campo descripción es obligatorio.',
                'description.string' => 'La descripción debe ser un texto válido.',
                'description.max' => 'La descripción no puede exceder los 255 caracteres.',
                'price.required' => 'El campo precio es obligatorio.',
                'price.numeric' => 'El precio debe ser un número válido.',
                'price.min' => 'El precio no puede ser negativo.',
            ]);

            $payment = Payment::findOrFail($id);
            $payment->update([
                'description' => $validated['description'],
                'price' => $validated['price'],
            ]);

            return redirect()->route('payments')
                ->with('alert-success', 'Pago actualizado correctamente.');
        } catch (ValidationException $e) {
            // Capturar errores de validación y redirigir de vuelta con los errores
            return redirect()->route('payments-edit', $id)
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            // Capturar el error cuando el pago no existe
            if ($e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                return redirect()->route('payments')
                    ->with('alert-error', 'El pago que intentas actualizar no existe.');
            }

            // Capturar cualquier otro error inesperado
            return redirect()->route('payments-edit', $id)
                ->with('alert-error', 'Ocurrió un error inesperado al actualizar el pago. Por favor, intenta nuevamente.')
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $payment = Payment::findOrFail($id);
            $payment->delete();

            return redirect()->route('payments')
                ->with('alert-success', 'Pago eliminado correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('payments')
                ->with('alert-error', 'El pago que intentas eliminar no existe.');
        }
    }
}
