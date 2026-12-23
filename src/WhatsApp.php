<?php

namespace GoMailer\GoMailer;

use Exception;

class WhatsApp
{
  protected $api_key;

  public function __construct($api_key)
  {
    $this->api_key = $api_key;
  }

  public function send($code, $to, array $context = [], $tracking_id = null, $idempotency_key = null)
  {
    if (!$code) {
      throw new Exception('Template code is required.');
    }
    if (!$to) {
      throw new Exception('Recipient phone number is required.');
    }

    $body = ['code' => $code, 'to' => $to, 'context' => (object) $context];
    if ($tracking_id) {
      $body['tracking_id'] = $tracking_id;
    }
    return Request::post($this->api_key, '/whatsapp', $body, $idempotency_key);
  }
}
