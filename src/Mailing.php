<?php

namespace GoMailer\GoMailer;

use Exception;

class Mailing
{
  protected $api_key;

  public function __construct($api_key)
  {
    $this->api_key = $api_key;
  }

  public function send_transactional_email($template_code, $recipient_email, array $data = [], $html_markup = '', array $attachments = [], $bcc = '', $idempotency_key = null)
  {
    if (!$template_code) {
      throw new Exception('Template code is required.');
    }
    if (!$recipient_email) {
      throw new Exception('Recipient email is required.');
    }

    $body = [
      'template_code' => $template_code,
      'recipient_email' => $recipient_email,
      'data' => (object) $data,
      'html' => $html_markup,
      'attachments' => $attachments,
      'bcc' => $bcc,
    ];
    return Request::post($this->api_key, '/transactionals', $body, $idempotency_key);
  }
}
