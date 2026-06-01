<?php
//EL CARRITO DEBE TENER UNA VARIABLE DE SESION
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;


class PaypalController extends Controller
{

    private function getAccessToken()
    {
        $response = Http::withBasicAuth(
            env('PAYPAL_CLIENT_ID'),
            env('PAYPAL_CLIENT_SECRET')
        )->asForm()->post(
                'https://api-m.sandbox.paypal.com/v1/oauth2/token',
                [
                    'grant_type' => 'client_credentials'
                ]
            );

        return $response['access_token'];
    }

    public function pay(Request $request)
    {
        $cart = session('cart', []);

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        //Obtencion del id de sesion del navegador
        $sessionid = session()->getId();

        $token = $this->getAccessToken();

        $response = Http::withToken($token)->
            post(
                'https://api-m.sandbox.paypal.com/v2/checkout/orders',
                [
                    'intent' => 'CAPTURE',
                    'purchase_units' => [
                        [
                            'amount' => [
                                'currency_code' => 'MXN',
                                'value' => number_format($total, 2, '.', '')
                            ],

                            //Guardado del iD de sesion 
                            'custom_id' => $sessionid
                        ]
                    ],
                    'application_context' => [
                        'return_url' => route('paypal.success'),
                        'cancel_url' => route('paypal.cancel')
                    ]
                ]
            );
        if ($response->successful()) {
            $approvalUrl = collect($response['links'])->where('rel', 'approve')->first()['href'];
            return redirect($approvalUrl);
        }

        return redirect()->back()->with('error', 'Error al crear la orden de PayPal');

    }

    //Funcion para acto realizado correctamente
    public function success(Request $request)
    {
        $cart = session()->get('cart', []);

        $total = 0;
        $nombresProductos = [];

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
            $nombresProductos[] = $item['name'] ?? 'Producto';
        }

        $token = $this->getAccessToken();
        $orderId = $request->query('token');

        $response = Http::withToken($token)
            ->withHeaders([
                'Content-Type' => 'application/json',
            ])
            ->withBody('', 'application/json')
            ->post("https://api-m.sandbox.paypal.com/v2/checkout/orders/{$orderId}/capture");

        if ($response->successful()) {
            \App\Models\ventas::create([
                'cart_data' => json_encode($cart),
                'total' => $total,
                'productos' => implode(', ', $nombresProductos),
            ]);

            session()->forget('cart');
            return view('paypal.success', compact('response'));
        }

        return response()->json([
            'error_mensaje' => 'PayPal rechazó la transacción',
            'status_code' => $response->status(),
            'paypal_debug' => $response->json()
        ], $response->status());
    }

    public function cancel()
    {
        return "El pago fue cancelado por el usuario.";
    }



    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
