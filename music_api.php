<?php
// 允许所有域名访问（开发环境用，生产环境需指定具体域名）
header("Access-Control-Allow-Origin: *");
// 允许的请求方法
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
// 允许的请求头
header("Access-Control-Allow-Headers: Content-Type");
// 设置响应类型为JSON
header('Content-Type: application/json');

require_once 'Meting.php';

use Metowolf\Meting;

// 设置响应类型为JSON
header('Content-Type: application/json');

// 获取请求参数
$action = $_POST['action'] ?? '';
$server = $_POST['server'] ?? 'netease';
$id = $_POST['id'] ?? '';
$keyword = $_POST['keyword'] ?? '';
$br = $_POST['br'] ?? 320;

// 初始化Meting
$api = new Meting($server);
$api->format(true);

try {
    $result = [];
    switch ($action) {
        case 'search':
            if (empty($keyword)) {
                throw new Exception('请输入搜索关键词');
            }
            $result = $api->search($keyword, ['limit' => 10]);
            break;
            
        case 'lyric':
            if (empty($id)) {
                throw new Exception('请输入歌曲ID');
            }
            $result = $api->lyric($id);
            break;
            
        case 'url':
            if (empty($id)) {
                throw new Exception('请输入歌曲ID');
            }
            // 转换比特率格式
            if ($br === 'flac') $br = 999;
            $result = $api->url($id, (int)$br);
            break;
            
        default:
            throw new Exception('无效的操作');
    }
    
    echo $result;
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}