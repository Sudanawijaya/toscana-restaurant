<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Tidak ada form di website ini yang mengirim array. Masukan seperti ?q[]=1
 * dianggap kosong, sehingga ditolak validasi dan tidak merusak halaman.
 */
class IgnoreArrayInput
{
    public function handle(Request $request, Closure $next): Response
    {
        foreach ([$request->query, $request->request] as $input) {
            foreach ($input->all() as $key => $value) {
                if (is_array($value)) {
                    $input->set($key, null);
                }
            }
        }

        return $next($request);
    }
}
