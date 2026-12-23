<?php

namespace GoMailer\GoMailer;

use Exception;

class Automation
{
  protected $api_key;

  public function __construct($api_key)
  {
    $this->api_key = $api_key;
  }

  public function trigger_event($event_code, $contact_email, array $context = [], $idempotency_key = null)
  {
    if (!$event_code) {
      throw new Exception('Event code is required.');
    }
    if (!$contact_email) {
      throw new Exception('Contact email is required.');
    }

    $body = ['event_code' => $event_code, 'contact_email' => $contact_email, 'context' => (object) $context];
    return Request::post($this->api_key, '/automations', $body, $idempotency_key);
  }
}
