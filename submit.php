<?php
// 获取表单数据
$name = isset($_POST['name']) ? $_POST['name'] : '';
$company = isset($_POST['company']) ? $_POST['company'] : '';
$phone = isset($_POST['phone']) ? $_POST['phone'] : '';
$service = isset($_POST['service']) ? $_POST['service'] : '';
$email = isset($_POST['email']) ? $_POST['email'] : '';
$own = isset($_POST['own']) ? $_POST['own'] : '';
$submit_time = date('Y-m-d H:i:s');

// 记录数据
$record = [
    'id' => uniqid(),
    'name' => $name,
    'company' => $company,
    'phone' => $phone,
    'service' => $service,
    'email' => $email,
    'own' => $own,
    'time' => $submit_time,
    'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
];

// 获取现有数据
$json_file = '/var/www/v4/data.json';
$existing = [];
if (file_exists($json_file)) {
    $content = file_get_contents($json_file);
    if ($content) {
        $existing = json_decode($content, true) ?: [];
    }
}

// 添加新记录
$existing[] = $record;

// 写入文件
file_put_contents($json_file, json_encode($existing, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), LOCK_EX);

// ========== 飞书机器人推送 ==========
$feishu_webhook = 'https://open.feishu.cn/open-apis/bot/v2/hook/8a3faff5-65f1-473e-93dc-1a8b0655e9bf';

$message = "=?青商H5表单提交=\n".
    "=?姓名：=" . $name . "\n".
    "=?公司：=" . $company . "\n".
    "=?手机：=" . $phone . "\n".
    "=?预约服务：=" . $service . "\n".
    "=?来源平台：=" . $own . "\n".
    "=?提交时间：=" . $submit_time;

$payload = json_encode([
    'msg_type' => 'text',
    'content' => ['text' => $message]
]);

$ch = curl_init($feishu_webhook);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_exec($ch);
curl_close($ch);

// 跳转到成功页面
header('Location: /success.html');
exit;
?>