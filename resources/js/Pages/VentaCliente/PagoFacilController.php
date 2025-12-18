<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\Venta;
use App\Models\DetalleVenta;
use App\Models\Producto;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PagoFacilController extends Controller
{
    /**
     * Generar QR MasterQR - VERSIÓN PARA INERTIA
     */
    public function generarCobro(Request $request)
    {
        try {
            // Validar datos requeridos
            $request->validate([
                'productos' => 'required|array',
                'tnMonto' => 'required|numeric|min:0.1',
                'tcRazonSocial' => 'required|string',
                'tcCiNit' => 'required|string',
                'tnTelefono' => 'required|string',
                'medio_pago' => 'required|string|in:qr,tigo_money'
            ], [
                'productos.required' => 'No hay productos en el carrito',
                'tnMonto.required' => 'El monto es requerido',
                'tnMonto.min' => 'El monto mínimo es Bs 0.10',
                'tcRazonSocial.required' => 'El nombre completo es requerido',
                'tcCiNit.required' => 'El CI/NIT es requerido',
                'tnTelefono.required' => 'El teléfono es requerido'
            ]);

            Log::info('📥 Datos recibidos en generarCobro:', $request->all());

            // ============================
            // 1️⃣ LOGIN para obtener el token
            // ============================
            $client = new Client();

            $headersLogin = [
                'tcTokenService' => '51247fae280c20410824977b0781453df59fad5b23bf2a0d14e884482f91e09078dbe5966e0b970ba696ec4caf9aa5661802935f86717c481f1670e63f35d504a62547a9de71bfc76be2c2ae01039ebcb0f74a96f0f1f56542c8b51ef7a2a6da9ea16f23e52ecc4485b69640297a5ec6a701498d2f0e1b4e7f4b7803bf5c2eba',
                'tcTokenSecret'  => '0C351C6679844041AA31AF9C',
                'Accept'         => 'application/json',
            ];

            $responseLogin = $client->post('https://masterqr.pagofacil.com.bo/api/services/v2/login', [
                'headers' => $headersLogin,
                'timeout' => 30
            ]);

            $loginData = json_decode($responseLogin->getBody()->getContents(), true);

            Log::info('🔍 Respuesta de login PagoFácil:', $loginData);

            $bearerToken = $loginData['values']['accessToken'] ?? null;

            if (!$bearerToken) {
                throw new \Exception('Error al obtener token de PagoFácil MasterQR');
            }

            Log::info('✅ Token obtenido correctamente', ['token' => substr($bearerToken, 0, 20) . '...']);

            // ============================
            // 2️⃣ GENERAR EL QR CON LOS DATOS CORRECTOS
            // ============================
            $headersQR = [
                'Content-Type'  => 'application/json',
                'Authorization' => 'Bearer ' . $bearerToken,
            ];

            $paymentNumber = "PAGO" . rand(1000, 9999) . time();
            
            // Determinar el método de pago para PagoFácil
            $paymentMethod = $request->medio_pago === 'qr' ? 4 : 3; // 4=QR, 3=Tigo Money
            $metodoPago = $request->medio_pago === 'qr' ? 'QR' : 'TIGO_MONEY';

            $bodyQR = [
                "paymentMethod" => $paymentMethod,
                "clientName"    => $request->tcRazonSocial,
                "documentType"  => 1,
                "documentId"    => $request->tcCiNit,
                "phoneNumber"   => $request->tnTelefono,
                "email"         => $request->tcCorreo ?? "correo@ejemplo.com",
                "paymentNumber" => $paymentNumber,
                "amount"        => 1,
                "currency"      => 2,
                "clientCode"    => "CLI" . time(),
                "callbackUrl"   => route('pagofacil.callback'),
                "orderDetail"   => [
                    [
                        "serial"   => 1,
                        "product"  => "Compra - " . $request->tcRazonSocial,
                        "quantity" => 1,
                        "price"    => (float)$request->tnMonto,
                        "discount" => 0,
                        "total"    => (float)$request->tnMonto,
                    ]
                ]
            ];

            Log::info('📦 Datos enviados a generate-qr:', $bodyQR);

            $responseQR = $client->post('https://masterqr.pagofacil.com.bo/api/services/v2/generate-qr', [
                'headers' => $headersQR,
                'json'    => $bodyQR,
                'timeout' => 30
            ]);

            $dataQR = json_decode($responseQR->getBody()->getContents(), true);

            Log::info('🔍 Respuesta generate-qr:', $dataQR);

            $qrBase64 = $dataQR['values']['qrBase64'] ?? null;
            $transactionId = $dataQR['values']['transactionId'] ?? null;

            if (!$qrBase64) {
                throw new \Exception('No se pudo generar el QR: ' . ($dataQR['message'] ?? 'Sin mensaje'));
            }

            // ============================
            // 3️⃣ RETORNAR A VISTA INERTIA CON EL QR
            // ============================
            // Necesitamos obtener los datos necesarios para renderizar la vista
            // Obtener los productos y datos del carrito desde el request
            $productosCarrito = $request->productos ?? [];
            
            // Calcular el total si no viene en el request
            $total = (float)$request->tnMonto;
            
            // Obtener los métodos de pago disponibles (debes pasar esto desde el controlador principal)
            $metodosPago = [
                ['value' => 'QR', 'label' => 'QR (PagoFácil)'],
                ['value' => 'TIGO_MONEY', 'label' => 'Tigo Money'],
                ['value' => 'EFECTIVO', 'label' => 'Efectivo']
            ];

            // Retornar la vista de Inertia con los datos del QR
            return Inertia::render('VentaCliente/Detalle', [
                // Datos para mostrar el QR
                'qrImage' => "data:image/png;base64," . $qrBase64,
                'transactionId' => $transactionId,
                'message' => $metodoPago === 'QR' ? 'QR generado correctamente' : 'Código Tigo Money generado correctamente',
                'metodo_pago' => $metodoPago,
                'success' => true,
                
                // Datos para mantener el estado de la página
                'metodosPago' => $metodosPago,
                'fechaActual' => now()->format('d/m/Y'),
                'auth' => auth()->user() ? [
                    'user' => [
                        'nombre' => auth()->user()->nombre,
                        'apellidoPaterno' => auth()->user()->apellidoPaterno,
                        'apellidoMaterno' => auth()->user()->apellidoMaterno,
                        'carnetIdentidad' => auth()->user()->carnetIdentidad,
                        'celular' => auth()->user()->celular,
                        'email' => auth()->user()->email,
                    ]
                ] : null
            ]);

        } catch (\Throwable $th) {
            Log::error('❌ Error en generarCobro MasterQR:', [
                'mensaje' => $th->getMessage(),
                'linea'   => $th->getLine(),
                'trace'   => $th->getTraceAsString()
            ]);

            // Obtener los métodos de pago para la vista
            $metodosPago = [
                ['value' => 'QR', 'label' => 'QR (PagoFácil)'],
                ['value' => 'TIGO_MONEY', 'label' => 'Tigo Money'],
                ['value' => 'EFECTIVO', 'label' => 'Efectivo']
            ];

            // Retornar a la vista con error
            return Inertia::render('VentaCliente/Detalle', [
                // Error
                'success' => false,
                'message' => $th->getMessage(),
                
                // Datos para mantener el estado
                'metodosPago' => $metodosPago,
                'fechaActual' => now()->format('d/m/Y'),
                'auth' => auth()->user() ? [
                    'user' => [
                        'nombre' => auth()->user()->nombre,
                        'apellidoPaterno' => auth()->user()->apellidoPaterno,
                        'apellidoMaterno' => auth()->user()->apellidoMaterno,
                        'carnetIdentidad' => auth()->user()->carnetIdentidad,
                        'celular' => auth()->user()->celular,
                        'email' => auth()->user()->email,
                    ]
                ] : null
            ]);
        }
    }

    /**
     * Consultar estado del pago
     */
    public function consultar(Request $request)
{
    // Aumentar el tiempo máximo de ejecución de PHP para esta solicitud (65 segundos)
    set_time_limit(65);

    try {
        $request->validate(['nroTransaccion' => 'required|string']);
        $nroTransaccion = $request->nroTransaccion;

        $client = new Client();
        
        // 1. Login (Solo una vez al inicio)
        $headersLogin = [
            'tcTokenService' => '51247fae280c20410824977b0781453df59fad5b23bf2a0d14e884482f91e09078dbe5966e0b970ba696ec4caf9aa5661802935f86717c481f1670e63f35d504a62547a9de71bfc76be2c2ae01039ebcb0f74a96f0f1f56542c8b51ef7a2a6da9ea16f23e52ecc4485b69640297a5ec6a701498d2f0e1b4e7f4b7803bf5c2eba',
            'tcTokenSecret'  => '0C351C6679844041AA31AF9C',
            'Accept'         => 'application/json',
        ];

        $responseLogin = $client->post('https://masterqr.pagofacil.com.bo/api/services/v2/login', ['headers' => $headersLogin]);
        $loginData = json_decode($responseLogin->getBody()->getContents(), true);
        $bearerToken = $loginData['values']['accessToken'] ?? null;

        if (!$bearerToken) throw new \Exception('Error de autenticación con PagoFácil');

        // 2. Bucle de verificación (Polling)
        $inicio = time();
        $timeout = 60; // 1 minuto máximo
        $pagoConfirmado = false;
        $dataFinal = null;

        while ((time() - $inicio) < $timeout) {
            $responseQuery = $client->post('https://masterqr.pagofacil.com.bo/api/services/v2/query-transaction', [
                'headers' => [
                    'Content-Type'  => 'application/json',
                    'Authorization' => 'Bearer ' . $bearerToken,
                ],
                'json' => ['pagofacilTransactionId' => $nroTransaccion],
            ]);

            $dataQuery = json_decode($responseQuery->getBody()->getContents(), true);
            $estado = $dataQuery['values']['paymentStatus'] ?? 1;

            // Estados: 2, 3 o 5 suelen ser exitosos dependiendo de la versión
            if (in_array($estado, [2, 3, 5])) {
                $pagoConfirmado = true;
                $dataFinal = $dataQuery;
                break; // Salir del bucle porque ya pagó
            }

            // Si el estado es 4 (Anulado/Expirado), terminamos
            if ($estado == 4) {
                return response()->json([
                    'status' => 'error',
                    'estado' => 4,
                    'message' => 'La transacción ha sido anulada o el QR expiró.'
                ]);
            }

            // Esperar 5 segundos antes de la siguiente verificación
            sleep(5);
        }

        // 3. Procesar resultado final después del bucle
        if ($pagoConfirmado) {
            // Actualizar tu base de datos local
            $pago = Pago::where('transaction_id', $nroTransaccion)->first();
            if ($pago) {
                $pago->update(['estado' => 3]); // 3 = Pagado
                if ($pago->venta) {
                    $pago->venta->update(['estado' => 3]);
                }
            }

            return response()->json([
                'status' => 'success',
                'estado' => 2,
                'message' => 'Pago confirmado exitosamente.'
            ]);
        }

        // Si llega aquí es porque se acabó el minuto sin pago
        return response()->json([
            'status' => 'pending',
            'estado' => 1,
            'message' => 'Tiempo de espera agotado, el pago sigue pendiente.'
        ]);

    } catch (\Throwable $th) {
        return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
    }
}

    /**
     * Endpoint para callback de PagoFácil (webhook)
     */
    public function callback(Request $request)
    {
        try {
            Log::info('🔔 Callback recibido de PagoFácil:', $request->all());

            // Aquí procesarías el callback automático de PagoFácil
            // Similar a la función consultar pero triggered por webhook

            return response()->json(['status' => 'received']);

        } catch (\Throwable $th) {
            Log::error('❌ Error en callback PagoFácil:', [
                'mensaje' => $th->getMessage()
            ]);

            return response()->json(['status' => 'error'], 500);
        }
    }
}
