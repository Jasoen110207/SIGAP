<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Mode demo masa berlaku password
    |--------------------------------------------------------------------------
    | true  : password dianggap kedaluwarsa 5 detik setelah dibuat (untuk presentasi).
    | false : fitur demo dimatikan (pakai ini untuk penggunaan sebenarnya).
    | Atur lewat .env: PASSWORD_DEMO_MODE=false
    */
    'password_demo_mode' => env('PASSWORD_DEMO_MODE', true),

    /*
    |--------------------------------------------------------------------------
    | Jumlah backup otomatis yang disimpan
    |--------------------------------------------------------------------------
    | Backup otomatis yang lebih lama dari batas ini akan dihapus.
    | Backup manual tidak pernah dihapus otomatis.
    */
    'backup_keep' => (int) env('BACKUP_KEEP', 7),

];