<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Sentry\Client;
use Sentry\HttpClient\HttpClient;
use Sentry\HttpClient\Request;
use Sentry\SentrySdk;

class SendSentryEnvelope implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public array $backoff = [5, 30];

    public function __construct(public string $envelope) {}

    public function handle(): void
    {
        $options = SentrySdk::getCurrentHub()->getClient()?->getOptions();
        if ($options === null || $options->getDsn() === null) {
            return;
        }

        $request = new Request();
        $request->setStringBody($this->envelope);
        $response = (new HttpClient(Client::SDK_IDENTIFIER, Client::SDK_VERSION))->sendRequest($request, $options);

        // Never throw: a failing report job would be reported to Sentry again and loop.
        if (! $response->isSuccess()) {
            Log::warning('Sentry envelope rejected', ['status' => $response->getStatusCode(), 'error' => $response->getError()]);
        }
    }
}
