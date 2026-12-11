<?php

namespace App\Http\Controllers;

use App\Services\Desk2App;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class Desk2AppController extends Controller
{
    public function __construct(private Desk2App $desk2app) {}

    public function pair(Request $request): JsonResponse
    {
        $user = $request->user();
        $link = $this->desk2app->createPairing((string) $user->id, $user->name);

        return response()->json($link); // {"code", "url", "expiresAt"}
    }

    public function sendQuote(Request $request, string $quote): JsonResponse
    {
        $approval = $this->desk2app->requestApproval([
            'userId' => (string) $request->user()->id,
            'title' => "Send quote {$quote}?",
            'body' => '€1,250 excl. VAT to Acme BV',
            'deepLink' => "/quotes/{$quote}",
        ]);

        return response()->json(['approvalId' => $approval['id']]); // save it with the quote
    }

    public function webhook(Request $request)
    {
        try {
            $event = $this->desk2app->verifyWebhook($request->getContent(), $request->header('desk2app-signature'));
        } catch (RuntimeException) {
            return response('Invalid signature', 400);
        }
        if ($event['type'] === 'approval.decided' && $event['data']['decision'] === 'approve') {
            Log::info('approved '.$event['data']['approvalId']); // send the quote
        }

        return response()->json(['ok' => true]);
    }
}
