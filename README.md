## **The Go-Mailer PHP utility Package**
<hr>
The PHP API utility library for the Go-Mailer marketing platform.

This package enables API transactions to the Go-Mailer servers for faster and seamless inter-application communications. It enables you to:
* Synchronize your contact data with Go-Mailer.
* Notify Go-Mailer of any events that occur on your application.
* Send out transactional emails through Go-Mailer.



### **Installation**
<hr>

The API client can be installed via [Composer](https://github.com/composer/composer).  


In your composer.json file:

    {
      "require": {
        "go-mailer/go-mailer": "~1.0"
      }
    }

Once the composer.json file is created you can run composer install for the initial package install and composer update to update to the latest version of the API client.

### **Basic Usage**
<hr>

Use your **private API key**, from Settings > Developer in your Go-Mailer account. Keep it on your server: never put it in a website or app.

```php
<?php
require_once 'vendor/autoload.php';

use GoMailer\GoMailer\Client;

$client = new Client('YOUR_PRIVATE_API_KEY');
```

#### **Synchronize contacts**
Creates the contact, or updates the one with this email address. You can store any custom attribute.

```php
$response = $client->contacts()->synchronize('johndoe@example.com', [
  'firstname' => 'John',
  'lastname' => 'Doe',
  'plan' => 'gold',
]);

if ($response['status_code'] !== 200) {
  echo $response['error'];
}
```

[Contacts reference](https://go-mailer.com/developers/reference/contacts)

#### **Send a transactional email**
The recipient doesn't have to be a contact.

```php
$client->mailing()->send_transactional_email('BIRTHDAY_EMAIL', 'johndoe@example.com', ['firstname' => 'John']);
```

[Transactional email reference](https://go-mailer.com/developers/reference/transactionals)

#### **Send a transactional SMS or WhatsApp message**
```php
$client->sms()->send('BIRTHDAY_SMS', '234xxxxxxxxxx', ['firstname' => 'John']);
$client->whatsapp()->send('ORDER_SHIPPED', '234xxxxxxxxxx', ['firstname' => 'John']);
```

[SMS reference](https://go-mailer.com/developers/reference/sms) and [WhatsApp reference](https://go-mailer.com/developers/reference/whatsapp)

#### **Notify Go-Mailer of an event**
Starts the automations listening for the event. An event code that doesn't exist yet is created.

```php
$client->automation()->trigger_event('makes_purchase', 'johndoe@example.com', ['item' => 'iPhone']);
```

[Automation events reference](https://go-mailer.com/developers/reference/automations)

#### **Retry safely**
Pass an idempotency key, any text unique to the operation such as your order ID. If you repeat the call with the same key within 24 hours, the message is sent only once.

```php
$client->sms()->send('BIRTHDAY_SMS', '234xxxxxxxxxx', [], null, 'order-10293');
```

A request that can't reach Go-Mailer throws an exception.

### **License**
<hr>

MIT license. See the [LICENSE](https://github.com/printu/customerio/blob/master/LICENSE) file for more details.
