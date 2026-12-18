<?php

return [

    /*
    |---------------------------------------------------------------------------
    | Tải tệp tạm của Livewire
    |---------------------------------------------------------------------------
    |
    | Mặc định Livewire chỉ cho phép tệp tạm tối đa 12 MB (max:12288), khiến
    | upload bộ cài ứng dụng (~120 MB) hoặc gói GPU (~3 GB) trong Admin →
    | Phiên bản bị lỗi "failed to upload" dù PHP/Nginx đã nâng giới hạn.
    |
    | Giới hạn dưới đây tính bằng KB: 4.194.304 KB = 4 GiB, đủ cho cả gói GPU.
    | Cần cấu hình máy chủ tương ứng:
    |   - PHP: upload_max_filesize >= 4G, post_max_size >= 4G
    |   - Nginx: client_max_body_size 4G;
    |
    */

    'temporary_file_upload' => [
        'disk' => env('LIVEWIRE_TEMPORARY_FILE_UPLOAD_DISK'),
        'rules' => ['required', 'file', 'max:4194304'],
        'directory' => null,
        'middleware' => null,
        'preview_mimes' => [
            'png', 'gif', 'bmp', 'svg', 'wav', 'mp4',
            'mov', 'avi', 'wmv', 'mp3', 'm4a',
            'jpg', 'jpeg', 'mpga', 'webp', 'wma',
        ],
        // Thời hạn URL ký sẵn cho upload tệp lớn (gói GPU 3 GB có thể tải lâu).
        'max_upload_time' => 60,
        'cleanup' => true,
    ],

];
