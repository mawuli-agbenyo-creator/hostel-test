<?php
# Include this in mail.inc.php or wherever you handle email sending

function sendMail($to, $subject, $message) {
    $apiKey = "5a2f2bf0393e968f2901d385c9d6e559-5a4acb93-a79795dd";
    $domain = "traid.fundedge.tech"; // e.g. mg.yourdomain.com

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
    curl_setopt($ch, CURLOPT_USERPWD, 'api:' . $apiKey);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
    curl_setopt($ch, CURLOPT_URL, "https://api.mailgun.net/v3/$domain/messages");
    curl_setopt($ch, CURLOPT_POSTFIELDS, [
        'from'    => "Your App <mail@$domain>",
        'to'      => $to,
        'subject' => $subject,
        'html'    => $message
    ]);

    $result = curl_exec($ch);
    curl_close($ch);

    return $result;
}

# Example usage:
$response = sendMail("test@example.com", "Hello from Mailgun", "<h1>This works!</h1>");
echo $response;
