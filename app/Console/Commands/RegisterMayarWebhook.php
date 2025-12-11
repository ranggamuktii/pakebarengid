<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RegisterMayarWebhook extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mayar:register-webhook {--url=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Register webhook URL with Mayar API';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $webhookUrl = $this->option('url') ?: route('mayar.notify');

        $this->info('Registering webhook URL with Mayar...');
        $this->info('Webhook URL: ' . $webhookUrl);

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.mayar.api_key'),
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post(config('services.mayar.base_url') . '/hl/v1/webhook/register', [
                'urlHook' => $webhookUrl,
            ]);

            if ($response->successful()) {
                $result = $response->json();

                $this->info('✓ Webhook registered successfully!');
                $this->line('Response: ' . json_encode($result, JSON_PRETTY_PRINT));

                Log::info('Mayar webhook registered', [
                    'url' => $webhookUrl,
                    'response' => $result,
                ]);

                return Command::SUCCESS;
            } else {
                $this->error('Failed to register webhook');
                $this->error('Status: ' . $response->status());
                $this->error('Response: ' . $response->body());

                Log::error('Failed to register Mayar webhook', [
                    'url' => $webhookUrl,
                    'status' => $response->status(),
                    'response' => $response->body(),
                ]);

                return Command::FAILURE;
            }
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());

            Log::error('Exception while registering Mayar webhook', [
                'url' => $webhookUrl,
                'error' => $e->getMessage(),
            ]);

            return Command::FAILURE;
        }
    }
}
