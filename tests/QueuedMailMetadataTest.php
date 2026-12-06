<?php

use CleaniqueCoders\MailHistory\Mail\WelcomeMail;
use Symfony\Component\Mime\Email;

it('serializes a queued mailable and still adds the provider header when sent', function (string $driver, string $header) {
    config()->set('mail.default', $driver);

    $mail = unserialize(serialize(new WelcomeMail));

    $message = new Email;
    (fn () => $this->runCallbacks(new class($message)
    {
        public function __construct(private Email $message) {}

        public function getSymfonyMessage(): Email
        {
            return $this->message;
        }
    }))->call($mail);

    expect($message->getHeaders()->get($header)?->getBodyAsString())
        ->toContain($mail->getMetadataHash());
})->with([
    'mailgun' => ['mailgun', 'X-Mailgun-Variables'],
    'ses' => ['ses', 'X-SES-MESSAGE-TAGS'],
    'postmark' => ['postmark', 'X-PM-Metadata-hash'],
    'smtp' => ['smtp', 'X-SMTPAPI'],
    'resend' => ['resend', 'X-Entity-Ref-ID'],
]);
