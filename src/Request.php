<?php

namespace GoMailer\GoMailer;

use Exception;

class Request
{
  const BASE_URL = 'https://api.go-mailer.com/v1';
  const TIMEOUT_SECONDS = 30;

  public static function post($api_key, $path, array $body, $idempotency_key = null)
  {
    if (!$api_key) {
      throw new Exception('API key is required.');
    }

    $headers = ['Authorization: Bearer ' . $api_key, 'Content-Type: application/json'];
    if ($idempotency_key) {
      $headers[] = 'Idempotency-Key: ' . $idempotency_key;
    }

    $curl = curl_init(static::BASE_URL . $path);
    curl_setopt_array($curl, [
      CURLOPT_POST => true,
      CURLOPT_POSTFIELDS => json_encode($body, JSON_THROW_ON_ERROR),
      CURLOPT_HTTPHEADER => $headers,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_TIMEOUT => static::TIMEOUT_SECONDS,
    ]);

    $response = curl_exec($curl);
    if ($response === false) {
      throw new Exception('Go-Mailer could not be reached: ' . curl_error($curl));
    }

    return json_decode($response, true);
  }
}
