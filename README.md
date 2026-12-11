# desk2app + Laravel example

Send iPhone push notifications that open the right page, and ask for Face ID approval, from Laravel. Uses the built-in Http facade, no extra package.

[desk2app](https://desk2app.com) opens your web app full screen on iPhone and delivers push notifications that deep-link into it. No native app, no APNs certificates, no App Store review for your app.

Full guide: **[Send iPhone push notifications with Laravel](https://desk2app.com/docs/send-with-laravel)**

**Before you start:** create a free account at [desk2app.digeo.nl](https://desk2app.digeo.nl/signup), add your app's https URL as a portal, verify the domain and create a server key. Install [desk2app](https://apps.apple.com/app/desk2app/id6843775882) on your iPhone.

## Run it

```bash
composer install
cp .env.example .env   # add your DESK2APP_API_KEY
php artisan key:generate
php artisan migrate
php artisan test --filter=Desk2App
```

The feature test creates a user, requests a pairing link and an approval, and sends a notification against your desk2app project. In your own app, call the routes from your Blade pages as a logged-in user (with `@csrf`).

## What's inside

- `app/Services/Desk2App.php`: the client (`Http` facade) with `verifyWebhook()` (`hash_hmac` + `hash_equals`)
- `app/Services/OrderNotifier.php`: send a push after an order is saved
- `app/Http/Controllers/Desk2AppController.php`: pairing, approval and the webhook
- `bootstrap/app.php`: excludes `desk2app/webhook` from CSRF (the signature replaces it)
- `tests/Feature/Desk2AppTest.php`: an end-to-end check

| Endpoint | What it does |
|---|---|
| `POST /desk2app/pair` | One-time link and code so the logged-in user can connect their iPhone |
| `POST /quotes/{quote}/send` | Asks for approval: Approve or Reject with Face ID on the phone |
| `POST /desk2app/webhook` | Receives the decision and verifies the `desk2app-signature` header |

## Notes

- The API key is a server secret. Never put it in frontend code or commit it.
- `userId` is your own user id. Use the same id for the pairing link and for notifications.
- `deepLink` must be a path on your verified domain.
- Set the webhook URL in your [dashboard](https://desk2app.digeo.nl/dashboard) under **Approval webhook** and store the secret as `DESK2APP_WEBHOOK_SECRET`. Without a webhook, read the decision with `GET /v1/approvals/<id>`.

## Links

- Step-by-step guide: https://desk2app.com/docs/send-with-laravel
- Other frameworks: [all guides](https://desk2app.com/developers)
- [Quickstart](https://desk2app.com/docs/quickstart) · [MCP server](https://desk2app.com/docs/mcp) · [API reference](https://desk2app.digeo.nl/openapi.json)

MIT licensed. desk2app is made by [DIGEO](https://desk2app.com/about).
