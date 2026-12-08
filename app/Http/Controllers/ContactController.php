<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    private const EXITO = 'Mensaje enviado. Te respondo dentro de 24 a 48 horas.';

    public function submit(Request $request): RedirectResponse
    {
        // El formulario vive al final del inicio: siempre se vuelve a esa sección.
        $volver = redirect()->to(route('home').'#contacto');

        // CAPA 0: HONEYPOT anti-bot. Campo oculto 'website' que un humano no ve ni
        // llena. Si viene con contenido, es un bot: devolvemos "éxito" sin enviar
        // nada (no revelamos la trampa). Corta el abuso automatizado que inundaba
        // el buzón y saturaba el correo saliente.
        if ($request->filled('website')) {
            return $volver->with('success', self::EXITO);
        }

        // CAPA 1: VALIDACIÓN
        $validator = Validator::make($request->all(), [
            'email' => 'required|email:rfc,dns',
            'name' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ], [
            'name.required' => 'Escribe tu nombre.',
            'email.required' => 'Escribe tu correo.',
            'email.email' => 'No pude verificar ese correo. Revisa que la dirección esté bien escrita.',
            'message.required' => 'Escribe un mensaje.',
            'message.max' => 'El mensaje es demasiado largo (máximo 5.000 caracteres).',
        ]);

        if ($validator->fails()) {
            return $volver->withErrors($validator)->withInput();
        }

        $datos = $validator->validated();

        // Todo dato del visitante se escapa antes de ir al HTML del correo
        // (si no, cualquiera podría inyectar HTML en el buzón).
        $nombre = e($datos['name']);
        $correo = e($datos['email']);
        $mensaje = e($datos['message']);

        try {
            // CAPA 2: NOTIFICACIÓN (único correo que sale del sistema). Va SOLO a jose@
            // (destino fijo). El email del visitante se usa como Reply-To, NUNCA como
            // destinatario: así el formulario no sirve para enviar correo a direcciones
            // arbitrarias (vector de relay vía webform).
            Mail::send([], [], function ($message) use ($datos, $nombre, $correo, $mensaje) {
                $message->to('jose@alvaradomazzei.cl')
                    ->from('web@alvaradomazzei.cl', 'Portafolio alvaradomazzei.cl')
                    ->replyTo($datos['email'], $datos['name'])
                    ->subject('Contacto desde alvaradomazzei.cl')
                    ->html("
                        <div style='font-family: sans-serif; color: #222; padding: 20px; background: #f4f4f4;'>
                            <h2 style='color: #0891b2; margin-top: 0;'>Nuevo mensaje desde el portafolio</h2>
                            <p><strong>Nombre:</strong> {$nombre}</p>
                            <p><strong>Correo:</strong> {$correo}</p>
                            <hr style='border: 1px solid #ddd;'>
                            <div style='white-space: pre-wrap; background: #fff; padding: 15px; border: 1px solid #eee;'>{$mensaje}</div>
                        </div>
                    ");
            });

            Log::info("Contacto recibido de: {$datos['email']}");

            return $volver->with('success', self::EXITO);
        } catch (\Exception $e) {
            // El error real queda en el log; al visitante, un mensaje útil.
            Log::error('Fallo al enviar el correo de contacto: '.$e->getMessage());

            return $volver->withErrors([
                'email' => 'No se pudo enviar el mensaje por un problema del servidor de correo. Escríbeme por LinkedIn mientras lo reviso.',
            ])->withInput();
        }
    }
}
