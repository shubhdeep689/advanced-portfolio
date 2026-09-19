<?php

header('Content-Type: application/json; charset=UTF-8');

// ============================================================
// CONFIGURATION
// ============================================================

$username = 'shubhdeep689';

// Private token stored OUTSIDE the public portfolio folder
$config = require 'C:/xampp/secure/github_config.php';

$token = $config['token'] ?? '';

if (empty($token)) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'error' => 'GitHub API token is not configured on the server.'
    ]);

    exit;
}


// ============================================================
// GITHUB GRAPHQL QUERY
// ============================================================

$query = <<<'GRAPHQL'
query($login: String!) {

    user(login: $login) {

        login
        name
        avatarUrl
        bio
        url

        followers {
            totalCount
        }

        following {
            totalCount
        }

        repositories(
            first: 100
            ownerAffiliations: OWNER
            privacy: PUBLIC
            orderBy: {
                field: UPDATED_AT
                direction: DESC
            }
        ) {

            totalCount

            nodes {
                name
                nameWithOwner
                description
                url
                stargazerCount
                forkCount

                primaryLanguage {
                    name
                    color
                }
            }
        }

        contributionsCollection {

            contributionCalendar {

                totalContributions

                weeks {

                    firstDay

                    contributionDays {
                        date
                        contributionCount
                        contributionLevel
                        color
                        weekday
                    }
                }

                months {
                    name
                    firstDay
                    totalWeeks
                    year
                }
            }
        }
    }
}
GRAPHQL;


// ============================================================
// GRAPHQL VARIABLES
// ============================================================

$variables = [
    'login' => $username
];

$payload = json_encode([
    'query' => $query,
    'variables' => $variables
]);


// ============================================================
// SEND REQUEST TO GITHUB
// ============================================================

$ch = curl_init('https://api.github.com/graphql');

curl_setopt_array($ch, [

    CURLOPT_RETURNTRANSFER => true,

    CURLOPT_POST => true,

    CURLOPT_POSTFIELDS => $payload,

    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . $token,
        'Content-Type: application/json',
        'Accept: application/json',
        'User-Agent: Shubhdeep-Portfolio'
    ],

    CURLOPT_TIMEOUT => 15,

    CURLOPT_CONNECTTIMEOUT => 10
]);


$response = curl_exec($ch);

$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

$curlError = curl_error($ch);

curl_close($ch);


// ============================================================
// CURL ERROR
// ============================================================

if ($response === false || !empty($curlError)) {

    http_response_code(502);

    echo json_encode([
        'success' => false,
        'error' => 'Unable to connect to GitHub.',
        'details' => $curlError
    ]);

    exit;
}


// ============================================================
// DECODE RESPONSE
// ============================================================

$data = json_decode($response, true);

if ($data === null) {

    http_response_code(502);

    echo json_encode([
        'success' => false,
        'error' => 'Invalid response received from GitHub.'
    ]);

    exit;
}


// ============================================================
// GITHUB GRAPHQL ERROR
// ============================================================

if ($httpCode !== 200 || isset($data['errors'])) {

    http_response_code(502);

    echo json_encode([
        'success' => false,
        'error' => 'GitHub API request failed.',
        'httpCode' => $httpCode,
        'details' => $data['errors'] ?? null
    ]);

    exit;
}


// ============================================================
// GET USER
// ============================================================

$user = $data['data']['user'] ?? null;

if (!$user) {

    http_response_code(404);

    echo json_encode([
        'success' => false,
        'error' => 'GitHub user not found.',
        'username' => $username
    ]);

    exit;
}


// ============================================================
// CONTRIBUTION CALENDAR
// ============================================================

$calendar =
    $user['contributionsCollection']['contributionCalendar']
    ?? null;


if (!$calendar) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'error' => 'GitHub contribution calendar was not returned.'
    ]);

    exit;
}


// ============================================================
// FINAL RESPONSE
// ============================================================

$result = [

    'success' => true,

    'profile' => [

        'username' =>
            $user['login'] ?? '',

        'name' =>
            $user['name'] ?? '',

        'avatar' =>
            $user['avatarUrl'] ?? '',

        'bio' =>
            $user['bio'] ?? '',

        // GraphQL uses "url", NOT "htmlUrl"
        'url' =>
            $user['url'] ?? '',

        'followers' =>
            $user['followers']['totalCount'] ?? 0,

        'following' =>
            $user['following']['totalCount'] ?? 0,

        'publicRepositories' =>
            $user['repositories']['totalCount'] ?? 0
    ],


    'contributions' => [

        'total' =>
            $calendar['totalContributions'] ?? 0,

        'months' =>
            $calendar['months'] ?? [],

        'weeks' =>
            $calendar['weeks'] ?? []
    ],


    'repositories' =>
        $user['repositories']['nodes'] ?? []
];


echo json_encode(
    $result,
    JSON_UNESCAPED_SLASHES |
    JSON_UNESCAPED_UNICODE
);