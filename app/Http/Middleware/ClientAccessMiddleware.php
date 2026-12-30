<?php

namespace App\Http\Middleware;

use App\Models\Client;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ClientAccessMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $clientId = $request->session()->get('client_access_id');
        $clientCode = $request->session()->get('client_access_code');

        if (! $clientId || ! $clientCode) {
            return redirect()->route('client-access.form')->withErrors([
                'access_code' => 'Silakan masukkan kode akses klien Anda terlebih dahulu.',
            ]);
        }

        $client = Client::find($clientId);
        if (! $client || $client->access_code !== $clientCode) {
            $request->session()->forget(['client_access_id', 'client_access_code']);

            return redirect()->route('client-access.form')->withErrors([
                'access_code' => 'Kode akses tidak lagi valid atau telah diperbarui oleh Admin.',
            ]);
        }

        $request->attributes->set('portal_client', $client);

        return $next($request);
    }
}
