<?php

namespace App\Sentry;

use App\Jobs\SendSentryEnvelope;
use Sentry\HttpClient\HttpClientInterface;
use Sentry\HttpClient\Request;
use Sentry\HttpClient\Response;
use Sentry\Options;

// Sentry SDK hands us the serialized envelope; we queue it instead of sending synchronously.
class QueuedHttpClient implements HttpClientInterface
{
    public function sendRequest(Request $request, Options $options): Response
    {
        SendSentryEnvelope::dispatch((string) $request->getStringBody());

        return new Response(200, [], '');
    }
}
