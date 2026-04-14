<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class PaginaController extends Controller
{
    private $apiUrl = 'http://localhost:8001/api';

    public function inicio()
    {
        try {
            $response = Http::get("{$this->apiUrl}/productos");
            $productos = $response->json('data') ?? [];
        } catch (\Exception $e) {
            $productos = [];
        }
        return view('inicio', compact('productos'));
    }

    public function nosotros()
    {
        return view('nosotros');
    }

    public function catalogo()
    {
        try {
            $response = Http::get("{$this->apiUrl}/productos");
            if ($response->successful()) {
                $productos = $response->json('data');
                return view('catalogo', compact('productos'));
            }
            return view('catalogo', ['error' => 'No se pudo cargar el catálogo.']);
        } catch (\Exception $e) {
            return view('catalogo', ['error' => 'Error al conectar con la API.']);
        }
    }

    public function detalle($id)
    {
        try {
            $response = Http::get("{$this->apiUrl}/productos/{$id}");
            if ($response->successful()) {
                $producto = $response->json('data');
                return view('detalle', compact('producto'));
            }
            return view('detalle', ['error' => 'Producto no encontrado.']);
        } catch (\Exception $e) {
            return view('detalle', ['error' => 'Error al conectar con la API.']);
        }
    }

    public function contacto()
    {
        return view('contacto');
    }
}