<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $ciudad = $request->input('ciudad', 'Poza Rica');

        $apiKey = config('services.weather.key');
        $apiUrl = config('services.weather.url');

        $response = Http::get($apiUrl, [
            'appid' => $apiKey,
            'q' => $ciudad,
            'units' => 'metric', 
            'lang' => 'es'       
        ]);

        if ($response->successful()) {
            $clima = $response->json();
        } else {
            $clima = null;
        }

        return view('clima', compact('clima', 'ciudad'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
