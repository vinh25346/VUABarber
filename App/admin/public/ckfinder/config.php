<?php

/*
 * CKFinder Configuration for WebCatToc Project
 */

error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
ini_set('display_errors', 0);

$config = array();

/*================= Cho phép mọi người dùng (localhost dev) =================*/
$config['authentication'] = function () {
    return true;
};

/*================= Thông tin giấy phép (để trống cũng được) =================*/
$config['licenseName'] = '';
$config['licenseKey']  = '';

/*================= Thư mục riêng nội bộ của CKFinder =================*/
$config['privateDir'] = array(
    'backend' => 'default',
    'tags'   => '.ckfinder/tags',
    'logs'   => '.ckfinder/logs',
    'cache'  => '.ckfinder/cache',
    'thumbs' => '.ckfinder/cache/thumbs',
);

/*================= Cấu hình ảnh (resize, chất lượng) =================*/
$config['images'] = array(
    'maxWidth'  => 1920,
    'maxHeight' => 1080,
    'quality'   => 90,
    'sizes' => array(
        'small'  => array('width' => 480, 'height' => 320, 'quality' => 80),
        'medium' => array('width' => 800, 'height' => 600, 'quality' => 85),
        'large'  => array('width' => 1200, 'height' => 900, 'quality' => 90)
    )
);

/*================= Cấu hình backend (nơi lưu file thật) =================*/
$config['backends'][] = array(
    'name'         => 'default',
    'adapter'      => 'local',

    // URL ảnh dùng để hiển thị trên trình duyệt
    'baseUrl'      => '/WebCatToc/App/admin/public/images/',

    // Đường dẫn thực tế trên ổ đĩa
    'root'         => 'C:/xampp/htdocs/WebCatToc/App/admin/public/images/',

    'chmodFiles'   => 0777,
    'chmodFolders' => 0777,
    'filesystemEncoding' => 'UTF-8',
);

/*================= Loại tài nguyên =================*/
$config['defaultResourceTypes'] = '';

$config['resourceTypes'][] = array(
    'name'              => 'Files',
    'directory'         => 'files',
    'maxSize'           => 0,
    'allowedExtensions' => 'pdf,doc,docx,xls,xlsx,zip,rar,txt',
    'deniedExtensions'  => '',
    'backend'           => 'default'
);

$config['resourceTypes'][] = array(
    'name'              => 'Images',
    'directory'         => 'images',
    'maxSize'           => 0,
    'allowedExtensions' => 'bmp,gif,jpeg,jpg,png,webp',
    'deniedExtensions'  => '',
    'backend'           => 'default'
);

/*================= Quyền truy cập =================*/
$config['roleSessionVar'] = 'CKFinder_UserRole';
$config['accessControl'][] = array(
    'role'                => '*',
    'resourceType'        => '*',
    'folder'              => '/',
    'FOLDER_VIEW'         => true,
    'FOLDER_CREATE'       => true,
    'FOLDER_RENAME'       => true,
    'FOLDER_DELETE'       => true,
    'FILE_VIEW'           => true,
    'FILE_CREATE'         => true,
    'FILE_RENAME'         => true,
    'FILE_DELETE'         => true,
    'IMAGE_RESIZE'        => true,
    'IMAGE_RESIZE_CUSTOM' => true
);

/*================= Tùy chọn khác =================*/
$config['overwriteOnUpload'] = false;
$config['checkDoubleExtension'] = true;
$config['disallowUnsafeCharacters'] = false;
$config['secureImageUploads'] = true;
$config['checkSizeAfterScaling'] = true;
$config['forceAscii'] = false;
$config['debug'] = false;
$config['sessionWriteClose'] = true;
$config['csrfProtection'] = true;
$config['xSendfile'] = false;

/*================= Bộ nhớ đệm & cache =================*/
$config['cache'] = array(
    'imagePreview' => 24 * 3600,
    'thumbnails'   => 24 * 3600 * 365,
    'proxyCommand' => 0
);

/*================= Plugins =================*/
$config['pluginsDirectory'] = __DIR__ . '/plugins';
$config['plugins'] = array();

/*================= Temp directory =================*/
$config['tempDirectory'] = sys_get_temp_dir();

/*================= Kết thúc cấu hình =================*/
return $config;
