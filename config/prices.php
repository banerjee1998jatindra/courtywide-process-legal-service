<?php

use App\Models\order;

return [
    order::TYPE_PROCESS_SERVING => [
        'routine' => 65,
        'urgent' => 125,
        'priority' => 75,
        'on_demand' => 195,
    ],
    order::TYPE_SUBPOENA_FORM => [
        'routine' => 65,
        'urgent' => 125,
        'priority' => 75,
        'on_demand' => 195,
    ],
    order::TYPE_ERECORDING_FORM => [
        'routine' => 65,
        'urgent' => 125,
        'priority' => 75,
        'on_demand' => 195,
    ]
];

?>