# Laravel Echo + beyondcode/laravel-websockets Implementation (Laravel 8, PHP 7.4.33)

This guide adds real-time features to the project using Laravel Echo with the `beyondcode/laravel-websockets` server. It’s tailored for Laravel 8 and PHP 7.4.33 and shows a concrete example to push an “Export completed” event to the Items page.

- Goals
  - Use WebSockets for instant UI updates (replace or complement polling)
  - Private, per-user channels for notifications (e.g., export completion)
  - Keep package versions compatible with PHP 7.4 and Laravel 8

---

## 1) Install backend packages

Use Composer to install the WebSockets server and Pusher PHP SDK.

```powershell
composer require beyondcode/laravel-websockets:^1.14 pusher/pusher-php-server:^5.0
php artisan vendor:publish --provider="BeyondCode\LaravelWebSockets\WebSocketsServiceProvider" --tag="migrations"
php artisan vendor:publish --provider="BeyondCode\LaravelWebSockets\WebSocketsServiceProvider" --tag="config"
php artisan migrate
```

Notes
- Version pins ensure PHP 7.4 compatibility (WebSockets v1.x and Pusher PHP v5.x).

---

## 2) Configure broadcasting to use Pusher driver

Set these in your `.env` (local example). Adjust values as needed.

```dotenv
BROADCAST_DRIVER=pusher
QUEUE_CONNECTION=database

PUSHER_APP_ID=local-app
PUSHER_APP_KEY=local-key
PUSHER_APP_SECRET=local-secret
PUSHER_APP_CLUSTER=mt1

# WebSocket connection to local websockets server
PUSHER_HOST=127.0.0.1
PUSHER_PORT=6001
PUSHER_SCHEME=http
PUSHER_APP_USETLS=false

# Laravel Mix exposure (Laravel 8 default asset pipeline)
MIX_PUSHER_APP_KEY=${PUSHER_APP_KEY}
MIX_PUSHER_APP_CLUSTER=${PUSHER_APP_CLUSTER}
MIX_PUSHER_HOST=${PUSHER_HOST}
MIX_PUSHER_PORT=${PUSHER_PORT}
MIX_PUSHER_SCHEME=${PUSHER_SCHEME}
MIX_PUSHER_APP_USETLS=${PUSHER_APP_USETLS}
```

Ensure `config/broadcasting.php` maps these values to the `pusher` connection:

```php
'connections' => [
    'pusher' => [
        'driver' => 'pusher',
        'key' => env('PUSHER_APP_KEY'),
        'secret' => env('PUSHER_APP_SECRET'),
        'app_id' => env('PUSHER_APP_ID'),
        'options' => [
            'cluster' => env('PUSHER_APP_CLUSTER'),
            'host' => env('PUSHER_HOST', '127.0.0.1'),
            'port' => env('PUSHER_PORT', 6001),
            'scheme' => env('PUSHER_SCHEME', 'http'),
            'useTLS' => env('PUSHER_APP_USETLS', false),
        ],
    ],
    // ...existing connections...
]
```

---

## 3) Configure the WebSockets server

Edit `config/websockets.php` as needed (published in step 1):

```php
'apps' => [
    [
        'id' => env('PUSHER_APP_ID', 'local-app'),
        'name' => env('APP_NAME', 'business-system'),
        'key' => env('PUSHER_APP_KEY', 'local-key'),
        'secret' => env('PUSHER_APP_SECRET', 'local-secret'),
        'path' => env('PUSHER_APP_PATH', ''),
        'capacity' => null,
        'enable_client_messages' => false,
        'enable_statistics' => true,
    ],
],

'allowed_origins' => [
    'http://localhost',
    'http://127.0.0.1',
],

'ssl' => [
    'local_cert' => null,
    'local_pk' => null,
    'passphrase' => null,
    'verify_peer' => false,
],
```

Note: For production, configure real certificates and set `verify_peer` accordingly.

---

## 4) Enable broadcast routes and private channels

- Ensure `App\Providers\BroadcastServiceProvider::class` is registered under `providers` in `config/app.php`.
- In `routes/channels.php`:

```php
use Illuminate\Support\Facades\Broadcast;

Broadcast::routes(['middleware' => ['web', 'auth']]);

Broadcast::channel('exports.items.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});
```

If you use Sanctum for SPA auth, consider `['middleware' => ['web', 'auth', 'verified']]` or add `auth:sanctum` if appropriate.

---

## 5) Create a broadcast event: ExportCompleted

Create `app/Events/ExportCompleted.php`:

```php
<?php

namespace App\Events;

use App\Models\Export;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class ExportCompleted implements ShouldBroadcastNow
{
    public $export;
    protected $userId;

    public function __construct(Export $export, int $userId)
    {
        $this->export = $export->only(['id','filename','status','created_at']);
        $this->userId = $userId;
    }

    public function broadcastOn()
    {
        return new PrivateChannel("exports.items.{$this->userId}");
    }

    public function broadcastAs()
    {
        return 'ExportCompleted';
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->export['id'],
            'filename' => $this->export['filename'],
            'status' => 'completed',
            'downloadUrl' => route('exports.download', ['export' => $this->export['id']]),
            'created_at' => now()->diffForHumans(),
            'message' => 'Your export is ready.',
        ];
    }
}
```

---

## 6) Persist the export’s owner (optional but recommended)

If your `exports` table does not yet store the owner, add a `user_id` and set it when creating exports so you can broadcast to the right user.

- Migration example:

```powershell
php artisan make:migration add_user_id_to_exports_table --table=exports
```

Then edit the generated migration:

```php
public function up()
{
    Schema::table('exports', function (Blueprint $table) {
        $table->unsignedBigInteger('user_id')->nullable()->index()->after('id');
        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
    });
}

public function down()
{
    Schema::table('exports', function (Blueprint $table) {
        $table->dropForeign(['user_id']);
        $table->dropColumn('user_id');
    });
}
```

Run migrations:

```powershell
php artisan migrate
```

- When creating the export (Livewire `Item\Index`), set the owner:

```php
$export = Export::create([
    'type' => 'items',
    'status' => 'pending',
    'filename' => 'items-export-' . now()->format('Y-m-d_H-i-s') . '.xlsx',
    'user_id' => auth()->id(),
]);
```

---

## 7) Dispatch the event from your job

In your `ExportItemsJob` (after the file is created and status set to `completed`), dispatch the broadcast event to the owner.

```php
use App\Events\ExportCompleted;

// ... in handle()
$export->status = 'completed';
$export->save();

if ($export->user_id) {
    event(new ExportCompleted($export, (int) $export->user_id));
}
```

Ensure your queue worker is running so the event is dispatched.

---

## 8) Install and bootstrap the Echo client

Install the frontend packages:

```powershell
npm i --save laravel-echo pusher-js
```

Initialize Echo (Laravel 8 often uses `resources/js/bootstrap.js`). Add this near the bottom of that file:

```javascript
window.Pusher = require('pusher-js');
window.Echo = new (require('laravel-echo'))({
  broadcaster: 'pusher',
  key: process.env.MIX_PUSHER_APP_KEY,
  cluster: process.env.MIX_PUSHER_APP_CLUSTER || 'mt1',
  wsHost: process.env.MIX_PUSHER_HOST || window.location.hostname,
  wsPort: Number(process.env.MIX_PUSHER_PORT) || 6001,
  wssPort: Number(process.env.MIX_PUSHER_PORT) || 6001,
  forceTLS: (process.env.MIX_PUSHER_APP_USETLS === 'true'),
  encrypted: (process.env.MIX_PUSHER_APP_USETLS === 'true'),
  disableStats: true,
  enabledTransports: ['ws', 'wss'],
});
```

Rebuild assets:

```powershell
npm run dev
```

---

## 9) Subscribe in the Items page and update UI

In `resources/views/livewire/item/index.blade.php`, add a script to subscribe to the private channel and handle the event. You can reuse your existing `showExportNotification()` and refresh the list via Livewire.

```blade
@push('scripts')
<script>
  const AUTH_USER_ID = @json(optional(auth()->user())->id);
  if (window.Echo && AUTH_USER_ID) {
    window.Echo.private(`exports.items.${AUTH_USER_ID}`)
      .listen('.ExportCompleted', (data) => {
        try {
          if (typeof showExportNotification === 'function') {
            showExportNotification(data);
          }
          if (window.Livewire) {
            window.Livewire.emit('refreshExports');
          }
        } catch (e) { console.error(e); }
      });
  }
</script>
@endpush
```

Optional: Remove or reduce export polling and rely on broadcasts instead.

---

## 10) Run services locally

Use separate terminals for each process while developing.

```powershell
# Terminal A - WebSockets server
php artisan websockets:serve

# Terminal B - Queue worker
php artisan queue:work

# Terminal C - App server (if not already running)
php artisan serve
```

Open the WebSockets dashboard to inspect connections and events:

- http://127.0.0.1:8000/laravel-websockets (path provided by the package; ensure you are logged in)

---

## 11) Production notes

- TLS/HTTPS
  - Set: `PUSHER_SCHEME=https`, `PUSHER_APP_USETLS=true`
  - Provide valid certs in `config/websockets.php` -> `ssl` section or terminate TLS at a reverse proxy and keep `wsHost` pointing to your domain.
- Process management: run `websockets:serve` and `queue:work` under a supervisor (e.g., systemd on Linux; NSSM or a service wrapper on Windows).
- Restrict `allowed_origins` to your domains.
- Consider Redis queue for throughput.

---

## 12) Troubleshooting

- 403 on `/broadcasting/auth`
  - Ensure `Broadcast::routes(['middleware' => ['web', 'auth']])` and you’re authenticated in the browser.
- 419 “Page expired” on auth
  - If SPA, use Sanctum/cookie auth and include CSRF cookie; ensure your Echo auth headers include XSRF token if needed.
- Mixed content (blocked)
  - Use HTTPS for both app and sockets or set `PUSHER_APP_USETLS=false` on local HTTP.
- Connection error / 101 Switching Protocols fails
  - Check host/port/scheme values and that `websockets:serve` is running.
- Events not arriving
  - Ensure queue worker is running; confirm events in the `/laravel-websockets` dashboard; verify channel name/user IDs match.
- “Class Pusher not found”
  - Ensure `pusher/pusher-php-server` is installed and autoloaded.

---

## 13) Version pins (PHP 7.4 / Laravel 8)

- beyondcode/laravel-websockets: `^1.14`
- pusher/pusher-php-server: `^5.0`
- pusher-js (frontend): `^7`

These combinations are widely used with Laravel 8 and PHP 7.4.

---

## 14) Optional improvements

- Broadcast queued (`ShouldBroadcast`) instead of `ShouldBroadcastNow` if you want non-blocking event dispatching (ensure queue is stable).
- Add per-tenant or per-company channels if your app is multi-tenant.
- Replace remaining polling in the Items page with broadcast-driven updates.

---

## LAN (Local Network) Usage

To allow other devices on the same Wi‑Fi/LAN (phones, tablets, teammates' laptops) to connect to your local websockets server:

1. Find your machine's LAN IP (Windows PowerShell):
   ```powershell
   ipconfig | Select-String "IPv4"
   ```
   Example result: `IPv4 Address . . . . . . . . . . : 192.168.1.42`

2. Update `.env` replacing the host with that IP:
   ```dotenv
   BROADCAST_DRIVER=pusher
   PUSHER_APP_ID=local-app
   PUSHER_APP_KEY=local-key
   PUSHER_APP_SECRET=local-secret
   PUSHER_APP_CLUSTER=mt1

   PUSHER_HOST=192.168.1.42
   PUSHER_PORT=6001
   PUSHER_SCHEME=http
   PUSHER_APP_USETLS=false

   MIX_PUSHER_APP_KEY=${PUSHER_APP_KEY}
   MIX_PUSHER_APP_CLUSTER=${PUSHER_APP_CLUSTER}
   MIX_PUSHER_HOST=${PUSHER_HOST}
   MIX_PUSHER_PORT=${PUSHER_PORT}
   MIX_PUSHER_SCHEME=${PUSHER_SCHEME}
   MIX_PUSHER_APP_USETLS=${PUSHER_APP_USETLS}
   ```

3. Rebuild assets so the new MIX_ variables are baked into your JS bundle:
   ```powershell
   npm run dev
   ```

4. Start the websockets server and app:
   ```powershell
   php artisan websockets:serve
   php artisan serve --host=0.0.0.0 --port=8000
   ```
   Use `--host=0.0.0.0` so other LAN devices can reach the HTTP server too. Access from another device via: `http://192.168.1.42:8000`.

5. Windows Firewall prompt: Allow access for PHP when first running the websockets server so port 6001 is reachable.

6. Test connection from another device's browser (DevTools console):
   ```javascript
   window.Echo.connector.pusher.connection.state // should be 'connected'
   ```

Troubleshooting:
- If state is stuck on `connecting` -> confirm IP/port, that firewall allows inbound on 6001, and the device is on same subnet.
- If 403 on `/broadcasting/auth` -> ensure you're logged in on that device; session cookies must exist.
- If using HTTPS for the app but not sockets, browser may block mixed content. Either run both on HTTP in LAN dev or enable TLS for websockets.
