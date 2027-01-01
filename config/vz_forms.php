<?php
return [
    'inbox'=>env('VZ_COMPANY_INBOX','vibezentechnology@gmail.com'),
    'from'=>env('MAIL_FROM_ADDRESS',env('MAIL_USERNAME')),
    'smtp'=>[
        'transport'=>'smtp',
        'scheme'=>env('MAIL_SCHEME',(int)env('MAIL_PORT',465)===465?'smtps':'smtp'),
        'host'=>env('MAIL_HOST'),
        'port'=>(int)env('MAIL_PORT',465),
        'username'=>env('MAIL_USERNAME'),
        'password'=>env('MAIL_PASSWORD'),
        'timeout'=>10,
        'require_tls'=>true,
    ],
];
