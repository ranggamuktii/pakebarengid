<?php

namespace App\Http\Controllers\Webhook;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FonnteStatusController
{
    public function __invoke(Request $r)
    {
        Log::info('Fonnte webhook', $r->all()); // simpan/olah sesuai kebutuhan
        return response()->json(['ok' => true]);
    }
}
