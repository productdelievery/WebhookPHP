<?php

require 'vendor/autoload.php';

use Netflie\WhatsAppCloudApi\WebHook\VerificationRequest;
use Slim\Factory\AppFactory;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;

$app = AppFactory::create();

// Secret token
$token = 'YourVerifyTokenHere';

// Create VerificationRequest instance with your secret token
$verificationRequest = new VerificationRequest($token);

// Middleware for parsing JSON body
$app->addBodyParsingMiddleware();

// Setting the base path
$app->setBasePath('/cloudAPI');

// Route for handling webhook
$app->map(['GET', 'POST'], '/webhook', function (Request $request, Response $response) use ($verificationRequest) {
    if ($request->getMethod() === 'GET') {
        // Handle verification challenge
        $queryParams = $request->getQueryParams();
        $challenge = $verificationRequest->validate($queryParams);
        
        if ($challenge) {
            $response->getBody()->write($challenge);
            return $response->withStatus(200);
        } else {
            return $response->withStatus(403);
        }
    } elseif ($request->getMethod() === 'POST') {
        // // Handle incoming messages or events
        // $payload = $request->getParsedBody();
        // $text = $payload['entry'][0]['changes'][0]['value']['messages'][0]['text']['body'];
        // $sender = $payload['entry'][0]['changes'][0]['value']['messages'][0]['from'];

        
        // // Process the incoming message or event here
        // error_log(json_encode($payload));
        // error_log("Received message from $sender: $text");
        // return $response->withStatus(200);
        
        // Handle incoming messages or events
        $payload = $request->getParsedBody();
        
        // Extract message and sender information
        $messages = $payload['entry'][0]['changes'][0]['value']['messages'] ?? null;
        
        if ($messages) {
            $text = $messages[0]['text']['body'] ?? '';
            $sender = $messages[0]['from'] ?? '';
            
            // Log user response and details
            error_log("Received message from $sender: $text");
            error_log("Full Payload: " . json_encode($payload));
        } else {
            error_log("No message data in the webhook payload.");
        }
        
        return $response->withStatus(200);

    }
    
    return $response->withStatus(405);
});

$app->run();

