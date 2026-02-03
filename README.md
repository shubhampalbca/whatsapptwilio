# WhatsApp Laravel

Laravel application to send WhatsApp messages using the [Twilio API](https://www.twilio.com/docs/whatsapp).

## Features

- Send WhatsApp messages from a web form
- Twilio WhatsApp Business API integration
- Simple UI with Bootstrap 5
- Phone number and message validation

## Requirements

- PHP 8.1+
- Composer
- Laravel 10.x
- [Twilio](https://www.twilio.com/) account with WhatsApp Sandbox or WhatsApp Business API

## Installation

1. **Clone and install dependencies**

   ```bash
   composer install
   ```

2. **Environment**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Twilio config in `.env`**

   Add your Twilio credentials:

   ```env
   TWILIO_SID=your_account_sid
   TWILIO_AUTH_TOKEN=your_auth_token
   TWILIO_WHATSAPP_NUMBER=+14155238886
   ```

   Get these from [Twilio Console](https://console.twilio.com/). For testing, use the [WhatsApp Sandbox](https://console.twilio.com/us1/develop/sms/try-it-out/whatsapp-learn) number (e.g. `+14155238886`).

4. **Run the app**

   ```bash
   php artisan serve
   ```

   Open: `http://localhost:8000`

## Usage

1. Open the app in the browser.
2. Enter the recipient **phone number** (without country code; code `+91` is applied in code — edit `WhatsAppController.php` for other countries).
3. Enter the **message**.
4. Click **Send Message**.

Messages are sent via Twilio’s WhatsApp API. For Sandbox, the recipient must have joined your sandbox (e.g. by sending the sandbox join phrase to the Twilio number).

## Project structure

| Path | Description |
|------|-------------|
| `app/Http/Controllers/WhatsAppController.php` | Sends WhatsApp messages via Twilio |
| `resources/views/whatsapp.blade.php` | Form view (phone + message) |
| `routes/web.php` | Routes: `GET /`, `POST /whatsapp` |

## Routes

| Method | URI | Action |
|--------|-----|--------|
| GET | `/` | Show send form |
| POST | `/whatsapp` | Send message (phone, message) |

## Changing country code

Recipients are currently sent as `whatsapp:+91{phone}`. To use another country code, update `WhatsAppController.php`:

```php
"whatsapp:+" . $countryCode . $recipientNumber
```

Or add a country-code field in the form and pass it to the controller.

## License

MIT
