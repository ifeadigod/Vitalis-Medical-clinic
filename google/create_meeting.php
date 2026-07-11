<?php

require_once __DIR__ . '/config.php';

function createGoogleMeeting($summary, $description, $startDateTime, $endDateTime)
{

    $tokenPath = __DIR__ . '/token.json';

    if (!file_exists($tokenPath)) {
        exit("No Google token found.");
    }

    $accessToken = json_decode(file_get_contents($tokenPath), true);
    global $client;
    $client->setAccessToken($accessToken);

    if ($client->isAccessTokenExpired()) {

        if ($client->getRefreshToken()) {

            $client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());

            file_put_contents(
                $tokenPath,
                json_encode($client->getAccessToken())
            );

        } else {
            exit("Google authorization has expired. Please reconnect.");
        }
    }

    $calendarService = new Google_Service_Calendar($client);

    $event = new Google_Service_Calendar_Event([
        'summary' => $summary,
        'description' => $description,

        'start' => [
            'dateTime' => $startDateTime,
            'timeZone' => 'Africa/Lagos',
        ],

        'end' => [
            'dateTime' => $endDateTime,
            'timeZone' => 'Africa/Lagos',
        ],

        'conferenceData' => [
            'createRequest' => [
                'requestId' => uniqid(),
                'conferenceSolutionKey' => [
                    'type' => 'hangoutsMeet'
                ]
            ]
        ]
    ]);

    $createdEvent = $calendarService->events->insert(
    'primary',
    $event,
    [
        'conferenceDataVersion' => 1
    ]
);

    return [
        'event_id' => $createdEvent->getId(),
        'meeting_link' => $createdEvent->getHangoutLink()
    ];
}