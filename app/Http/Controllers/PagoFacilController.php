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
    public function generarCobro(Request $request)
    {
        try {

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

            $headersQR = [
                'Content-Type'  => 'application/json',
                'Authorization' => 'Bearer ' . $bearerToken,
            ];

            $paymentNumber = "PAGO" . rand(1000, 9999) . time();

            $paymentMethod = $request->medio_pago === 'qr' ? 4 : 3;
            $metodoPago = $request->medio_pago === 'qr' ? 'QR' : 'TIGO_MONEY';

            $bodyQR = [
                "paymentMethod" => $paymentMethod,
                "clientName"    => $request->tcRazonSocial,
                "documentType"  => 1,
                "documentId"    => $request->tcCiNit,
                "phoneNumber"   => $request->tnTelefono,
                "email"         => $request->tcCorreo ?? "correo@ejemplo.com",
                "paymentNumber" => $paymentNumber,
                "amount"        => (float)$request->tnMonto,
                "currency"      => 2,
                "clientCode"    => "CLI" . time(),
                "callbackUrl"   => "https://mail.tecnoweb.org.bo/inf513/grupo04cc/ultimo/public/callback",//route('pagofacil.callback'),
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

            $productosCarrito = $request->productos ?? [];

            $total = (float)$request->tnMonto;

            $metodosPago = [
                ['value' => 'QR', 'label' => 'QR (PagoFácil)'],
                ['value' => 'TIGO_MONEY', 'label' => 'Tigo Money'],
                ['value' => 'EFECTIVO', 'label' => 'Efectivo']
            ];

            return Inertia::render('VentaCliente/Detalle', [
                'qrImage' => "data:image/png;base64," . $qrBase64,
                'transactionId' => $transactionId,
                'message' => $metodoPago === 'QR' ? 'QR generado correctamente' : 'Código Tigo Money generado correctamente',
                'metodo_pago' => $metodoPago,
                'success' => true,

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

            $metodosPago = [
                ['value' => 'QR', 'label' => 'QR (PagoFácil)'],
                ['value' => 'TIGO_MONEY', 'label' => 'Tigo Money'],
                ['value' => 'EFECTIVO', 'label' => 'Efectivo']
            ];

            return Inertia::render('VentaCliente/Detalle', [
                'success' => false,
                'message' => $th->getMessage(),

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

    public function consultar(Request $request)
    {
        try {
            $request->validate([
                'nroTransaccion' => 'required|string|numeric'
            ]);

            $nroTransaccion = $request->nroTransaccion;
            $client = new Client(['timeout' => 30]);

            $headersLogin = [
                'tcTokenService' => '51247fae280c20410824977b0781453df59fad5b23bf2a0d14e884482f91e09078dbe5966e0b970ba696ec4caf9aa5661802935f86717c481f1670e63f35d504a62547a9de71bfc76be2c2ae01039ebcb0f74a96f0f1f56542c8b51ef7a2a6da9ea16f23e52ecc4485b69640297a5ec6a701498d2f0e1b4e7f4b7803bf5c2eba',
                'tcTokenSecret'  => '0C351C6679844041AA31AF9C',
                'Accept'         => 'application/json',
            ];

            $responseLogin = $client->post('https://masterqr.pagofacil.com.bo/api/services/v2/login', [
                'headers' => $headersLogin
            ]);

            $loginData = json_decode($responseLogin->getBody()->getContents(), true);
            $bearerToken = $loginData['values']['accessToken'] ?? null;

            if (!$bearerToken) {
                Log::error('❌ Error al obtener token de PagoFácil MasterQR', ['respuesta' => $loginData]);
                throw new \Exception('Error al obtener token de PagoFácil MasterQR para consulta');
            }
            $headersQuery = [
                'Content-Type'  => 'application/json',
                'Authorization' => 'Bearer ' . $bearerToken,
            ];

            $bodyQuery = [
                'pagofacilTransactionId' => $nroTransaccion,
            ];

            Log::info('🔍 Consultando transacción en PagoFácil:', ['transactionId' => $nroTransaccion]);

            $responseQuery = $client->post('https://masterqr.pagofacil.com.bo/api/services/v2/query-transaction', [
                'headers' => $headersQuery,
                'json'    => $bodyQuery,
            ]);

            $dataQuery = json_decode($responseQuery->getBody()->getContents(), true);
            Log::info('🔍 Respuesta de consulta PagoFácil:', $dataQuery);



            $estado = $dataQuery['values']['paymentStatus'] ?? 'Desconocido';
            $metodoPago = $dataQuery['values']['paymentMethodId'] ?? 'Desconocido';
            if ($estado == "2" || $estado == "5" || $estado == 2 || $estado == 5) {
                Log::info('✅ Estado de la transacción:', ['estado' => $estado]);
                  } else {
                Log::warning('⚠️ No se pudo obtener el estado de la transacción');
            }

            return response()->json([
                'status' => 'success',
                'data'   => $dataQuery
            ]);

          /*  $pagoFacilStatus = $dataQuery['values']['paymentStatus'] ?? null;
            $metodoPagoId = $dataQuery['values']['paymentMethodId'] ?? null;

            if (is_null($pagoFacilStatus)) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Respuesta de PagoFácil inválida o incompleta.',
                    'data'    => $dataQuery
                ], 400);
            }

            $estadoConfirmado = (in_array((string)$pagoFacilStatus, ['3', '5']));

            $pago = Pago::where('transaction_id', $nroTransaccion)->first();

            if (!$pago) {
                Log::warning('⚠️ No se encontró el pago con transaction_id', ['transaction_id' => $nroTransaccion]);
                return response()->json([
                    'status' => 'error',
                    'message' => 'El pago no existe en el sistema local.',
                    'pago_facil_status' => $pagoFacilStatus
                ], 404);
            }

            if ($estadoConfirmado) {
                Log::info('✅ Pago confirmado por PagoFácil:', ['estado' => $pagoFacilStatus, 'transaction_id' => $nroTransaccion]);

                if ($pago->estado != 3) {
                    $pago->estado = 3;
                    $pago->metodopago = $metodoPagoId;
                    $pago->save();

                    $venta = $pago->venta;
                    if ($venta && $venta->estado != 3) {
                        $venta->estado = 3;
                        $venta->save();
                        Log::info('✅ Venta marcada como pagada', ['venta_id' => $venta->id]);
                    }
                }

                return response()->json([
                    'status' => 'success',
                    'estado' => $pagoFacilStatus,
                    'estado_descripcion' => 'PAGADO',
                    'message' => 'Pago confirmado exitosamente'
                ]);

            } else {
                $estadoDescripcion = ($pagoFacilStatus == 1) ? 'PENDIENTE' : 'FALLIDO/CANCELADO';

                Log::info('ℹ️ Pago aún no confirmado (o fallido):', ['estado' => $pagoFacilStatus, 'transaction_id' => $nroTransaccion]);

                return response()->json([
                    'status' => 'pending',
                    'estado' => $pagoFacilStatus,
                    'estado_descripcion' => $estadoDescripcion,
                    'message' => 'Pago aún no confirmado o fallido'
                ]);
            }
                */

        } catch (\Throwable $th) {
            Log::error('❌ Error en consultarTransaccion MasterQR:', [
                'mensaje' => $th->getMessage(),
                'linea'   => $th->getLine(),
                'trace'   => $th->getTraceAsString()
            ]);

            return response()->json([
                'status'  => 'error',
                'message' => 'Error interno del servidor: ' . $th->getMessage()
            ], 500);
        }
    }

    public function callback(Request $request)
    {
        try {
            Log::info('🔔 Callback recibido de PagoFácil:', $request->all());

            return response()->json(['status' => 'received']);

        } catch (\Throwable $th) {
            Log::error('❌ Error en callback PagoFácil:', [
                'mensaje' => $th->getMessage()
            ]);

            return response()->json(['status' => 'error'], 500);
        }
    }
}
