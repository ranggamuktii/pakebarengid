<?php


namespace App\Services\Payments;


use App\Contracts\PaymentProvider;
use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Models\PaymentLog;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;


class DokuPaymentService implements PaymentProvider
{
    protected string $baseUrl;
    protected string $clientId;
    protected string $secretKey;
    protected ?string $merchantId;

    public function __construct()
    {
        $cfg = config('services.doku');
        $this->baseUrl = rtrim($cfg['base_url'] ?? '', '/');
        $this->clientId = (string) $cfg['client_id'];
        $this->secretKey = (string) $cfg['secret_key'];
        $this->merchantId = $cfg['merchant_id'] ?? null;
    }


    protected function http(): PendingRequest
    {
        return Http::baseUrl($this->baseUrl)
            ->acceptJson()
            ->asJson();
    }

    public function createInvoice(Payment $payment): array
    {
        $requestId = Str::uuid()->toString();
        $target    = config('services.doku.paths.create', '/orders');

        // pakai invoice_number konsisten untuk Check Status
        $invoiceNumber = 'PB-' . now()->format('YmdHis') . "-{$payment->id}";

        $body = [
            'order' => [
                'amount'         => $payment->amount,
                'invoice_number' => $invoiceNumber,
                'currency'       => $payment->currency,
            ],
            'callback_url' => route('webhooks.doku'),
            'return_url'   => route('payments.return', ['ref' => $payment->id]),
        ];

        $timestamp = now('UTC')->format('Y-m-d\TH:i:s\Z');
        $digest    = base64_encode(hash('sha256', json_encode($body, JSON_UNESCAPED_SLASHES), true));
        $signature = $this->buildSignature($requestId, $timestamp, $target, $digest);

        $resp = $this->http()
            ->withHeaders([
                'Client-Id'         => $this->clientId,
                'Request-Id'        => $requestId,
                'Request-Timestamp' => $timestamp,
                'Signature'         => $signature,
                'Digest'            => $digest,
            ])
            ->post($target, $body)
            ->throw();

        $data = $resp->json();

        PaymentLog::create([
            'payment_id' => $payment->id,
            'phase'      => 'response',
            'endpoint'   => $target,
            'headers'    => [
                'Request-Id'        => $requestId,
                'Request-Timestamp' => $timestamp,
            ],
            'payload'    => json_encode($data),
        ]);

        return [
            'external_ref'   => $data['order_id'] ?? null,
            'invoice_number' => $invoiceNumber,
            'redirect_url'   => $data['payment_url'] ?? null,
            'expired_at'     => isset($data['expired_at']) ? Carbon::parse($data['expired_at']) : null,
        ];
    }

    public function verifyWebhook(Request $request): bool
    {
        $clientId  = $request->header('Client-Id');
        $requestId = $request->header('Request-Id');
        $timestamp = $request->header('Request-Timestamp');
        $signature = $request->header('Signature');

        if (!$clientId || !$requestId || !$timestamp || !$signature) return false;
        if ($clientId !== $this->clientId) return false;

        $target = $request->getPathInfo();
        $raw    = $request->getContent();
        $digest = base64_encode(hash('sha256', $raw, true));

        $localSignature = $this->buildSignature($requestId, $timestamp, $target, $digest);
        return hash_equals($localSignature, $signature);
    }

    public function parseWebhook(Request $request): array
    {
        $payload = $request->json()->all();
        $status = match (strtolower($payload['status'] ?? '')) {
            'success', 'paid', 'completed' => PaymentStatus::PAID,
            'expired'                    => PaymentStatus::EXPIRED,
            'failed', 'cancelled'         => PaymentStatus::FAILED,
            default                      => PaymentStatus::PENDING,
        };

        return [
            'external_ref' => $payload['order_id'] ?? null,
            'status'       => $status,
            'paid_at'      => isset($payload['paid_at']) ? Carbon::parse($payload['paid_at']) : null,
        ];
    }

    public function fetchStatus(Payment $payment): PaymentStatus
    {
        $identifier = $payment->invoice_number ?: $payment->request_id;
        $target     = rtrim(config('services.doku.paths.status', '/orders/v1/status/'), '/') . '/' . $identifier;

        $requestId  = Str::uuid()->toString();
        $timestamp  = now('UTC')->format('Y-m-d\TH:i:s\Z');
        $signature  = $this->buildSignature($requestId, $timestamp, $target, null); // GET: tanpa Digest

        $resp = $this->http()
            ->withHeaders([
                'Client-Id'         => $this->clientId,
                'Request-Id'        => $requestId,
                'Request-Timestamp' => $timestamp,
                'Signature'         => $signature,
            ])->get($target)->throw()->json();

        $status = strtolower($resp['status'] ?? 'pending');
        return match ($status) {
            'success', 'paid', 'completed' => PaymentStatus::PAID,
            'expired'                    => PaymentStatus::EXPIRED,
            'failed', 'cancelled'         => PaymentStatus::FAILED,
            default                      => PaymentStatus::PENDING,
        };
    }

    protected function buildSignature(string $requestId, string $timestamp, string $requestTarget, ?string $digest): string
    {
        $components = "Client-Id:{$this->clientId}\nRequest-Id:{$requestId}\nRequest-Timestamp:{$timestamp}\nRequest-Target:{$requestTarget}";
        if ($digest !== null) $components .= "\nDigest:{$digest}";
        $hmac = base64_encode(hash_hmac('sha256', $components, $this->secretKey, true));
        return 'HMACSHA256=' . $hmac;
    }
}
