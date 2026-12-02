<?php
// Set your Telegram invite / channel link here
$telegramUrl = 'https://t.me/your_invite_link';

header('Location: ' . $telegramUrl, true, 302);
exit;