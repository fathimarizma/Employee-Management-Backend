<?php
$payload = json_encode(['phone' => '0775324556', 'monthly_salary_package' => 20000]);
$options = [
    'http' => [
        'method'  => 'PATCH',
        'header'  => "Content-Type: application/json\r\nAccept: application/json\r\n",
        'content' => $payload,
        'ignore_errors' => true,
    ],
];
$ctx = stream_context_create($options);
$url = 'http://127.0.0.1:8000/api/employees/5';
$res = @file_get_contents($url, false, $ctx);
if ($res === false) {
    echo "Request failed\n";
}
var_dump($http_response_header ?? []);
echo "\nBODY:\n";
echo $res;
