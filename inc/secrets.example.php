<?php
// Copy this file to the folder ABOVE the website folder, name it ssr-secrets.php, and fill it in.
// Never commit the filled copy: this repository is public.
return [
    'db_host' => 'localhost',
    'db_name' => '',
    'db_user' => '',
    'db_pass' => '',

    'notify_to'   => '',   // hospital inbox that gets the alert email
    'notify_from' => '',   // a mailbox on your own domain, e.g. appointments@yourdomain

    // Staff page login (/admin/). Create the hash with:
    //   php -r "echo password_hash('your-long-password', PASSWORD_DEFAULT), PHP_EOL;"
    'admin_password_hash' => '',
];
