<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BonusController extends Controller
{
    public function index()
    {
        $users = [];
        session()->forget(['alert-success', 'alert-error']);
        
        try {
            $response = Http::timeout(100)->get('https://jsonplaceholder.typicode.com/users');
            
            if ($response->successful()) {
                $users = $response->json();
                
                if (count($users) > 0) {
                    session()->flash('alert-success', "Se cargaron " . count($users) . " registros desde la API externa.");
                } else {
                    session()->flash('alert-success', 'La API respondió correctamente pero no hay datos disponibles.');
                }
                
            } elseif ($response->clientError()) {
                session()->flash('alert-error', 'Error del cliente ('.$response->status().'). La API no pudo procesar la solicitud.');
                
            } elseif ($response->serverError()) {
                session()->flash('alert-error', 'Error del servidor ('.$response->status().'). La API externa está experimentando problemas.' . $response->status());
                
            } else {
                session()->flash('alert-error', 'Error desconocido. Código HTTP: ' . $response->status());
            }
            
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            session()->flash('alert-error', '❌ Error de conexión: No se pudo establecer comunicación con la API externa.');
            
        } catch (\Illuminate\Http\Client\RequestException $e) {
            session()->flash('alert-error', '❌ Error en la petición: ' . $e->getMessage());
            
        } catch (\Exception $e) {
            session()->flash('alert-error', '❌ Error inesperado: ' . $e->getMessage());
        }
        
        return view('payments.bonus', compact('users'));
    }
}