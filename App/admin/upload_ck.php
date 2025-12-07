<?php
$uploadDir = __DIR__ . '/public/images/';

$uploadUrl = '/WebCatToc/App/admin/public/images/';

if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if (isset($_FILES['upload']) && $_FILES['upload']['error'] == 0) {
    $fileName = time() . '_' . basename($_FILES['upload']['name']);
    $targetFile = $uploadDir . $fileName;

    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $ext = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        header('Content-Type: application/json');
        echo json_encode([
            "uploaded" => 0,
            "error" => ["message" => "❌ Chỉ cho phép file ảnh JPG, JPEG, PNG, GIF, WEBP."]
        ]);
        exit;
    }
    if (move_uploaded_file($_FILES['upload']['tmp_name'], $targetFile)) {
        $url = $uploadUrl . $fileName;
        header('Content-Type: application/json');
        echo json_encode([
            "uploaded" => 1,
            "fileName" => $fileName,
            "url" => $url
        ]);
        exit;
    } else {
        header('Content-Type: application/json');
        echo json_encode([
            "uploaded" => 0,
            "error" => ["message" => "❌ Không thể lưu file lên server. Kiểm tra quyền thư mục uploads."]
        ]);
        exit;
    }
} else {
    header('Content-Type: application/json');
    echo json_encode([
        "uploaded" => 0,
        "error" => ["message" => "❌ Không nhận được file upload."]
    ]);
    exit;
}
?>
