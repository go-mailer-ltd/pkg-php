<?php

namespace GoMailer\GoMailer;

use Exception;

class Contact
{
  protected $api_key;

  public function __construct($api_key)
  {
    $this->api_key = $api_key;
  }

  public function synchronize($email, array $data = [], $idempotency_key = null)
  {
    if (!$email) {
      throw new Exception('Email is required.');
    }
    if (!$data) {
      throw new Exception('User data is required.');
    }

    return Request::post($this->api_key, '/contacts', array_merge($data, ['email' => $email]), $idempotency_key);
  }
}
