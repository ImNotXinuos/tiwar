<?php
$url = getenv('BOT_WORKER_URL') ?: '';
$token = getenv('BOT_WORKER_TOKEN') ?: '';
if ($url === '' || $token === '') {
    fwrite(STDERR, "BOT_WORKER_URL or BOT_WORKER_TOKEN is missing\n");
    exit(1);
}
$options = array(
  'http' => array(
    'method' => 'POST',
    'header' => "Content-Type: application/x-www-form-urlencoded\r\nConnection: close\r\n",
    'content' => http_build_query(array('token' => $token)),
    'timeout' => 35,
    'ignore_errors' => true
  )
);
$context = stream_context_create($options);
$result = @file_get_contents($url, false, $context);
$status = 0;
foreach (($http_response_header ?? array()) as $header) {
    if (preg_match('/^HTTP\/\S+\s+(\d+)/', $header, $match)) $status = (int)$match[1];
}
if ($result === false || $status < 200 || $status >= 300) {
    fwrite(STDERR, "Bot worker request failed (HTTP ".$status.")\n");
    exit(1);
}
echo $result."\n";
