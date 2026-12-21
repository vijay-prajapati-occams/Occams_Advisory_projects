<?php

return [
    // Only dashboard routes are exposed to the dashboard's JavaScript.
    'only' => ['admin.*', 'login', 'login.store', 'logout'],
];
