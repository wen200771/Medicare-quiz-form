<?php
/**
 * 緊急修復題目顯示問題
 * 診斷並修復題目管理頁面的嚴重錯誤
 */

echo '<h1>🚨 緊急修復題目顯示問題</h1>';
echo '<p><strong>修復時間：</strong>' . date('Y-m-d H:i:s') . '</p>';

// 檢查WordPress環境
if (!defined('ABSPATH')) {
    echo '<div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; border: 1px solid #f5c6cb; margin: 20px 0;">';
    echo '<strong>❌ 錯誤：此腳本必須在WordPress環境中執行</strong>';
    echo '</div>';
    exit;
}

global $wpdb;

echo '<h2>🔍 系統診斷</h2>';

// 1. 檢查資料庫連接
echo '<div style="background: #e7f3ff; padding: 15px; border-radius: 5px; border: 1px solid #b3d9ff; margin: 20px 0;">';
echo '<strong>1. 資料庫連接檢查：</strong><br>';

if ($wpdb && $wpdb->db_connect()) {
    echo '✅ 資料庫連接正常<br>';
    echo '資料庫名稱：' . DB_NAME . '<br>';
    echo '資料表前綴：' . $wpdb->prefix . '<br>';
} else {
    echo '❌ 資料庫連接失敗<br>';
}
echo '</div>';

// 2. 檢查題目資料表
$table_name = $wpdb->prefix . 'skin_quiz_questions';
$table_exists = $wpdb->get_var("SHOW TABLES LIKE '$table_name'") == $table_name;

echo '<div style="background: #e7f3ff; padding: 15px; border-radius: 5px; border: 1px solid #b3d9ff; margin: 20px 0;">';
echo '<strong>2. 題目資料表檢查：</strong><br>';

if ($table_exists) {
    echo '✅ 題目資料表存在<br>';
    echo '資料表名稱：' . $table_name . '<br>';
    
    // 檢查資料表結構
    $columns = $wpdb->get_results("DESCRIBE $table_name");
    echo '<strong>資料表欄位：</strong><br>';
    foreach ($columns as $column) {
        echo '- ' . $column->Field . ' (' . $column->Type . ')<br>';
    }
    
    // 檢查資料數量
    $count = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
    echo '<strong>現有題目數量：</strong>' . $count . '<br>';
    
    // 檢查是否有損壞的JSON資料
    $corrupted_count = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE options_json IS NULL OR scores_json IS NULL");
    echo '<strong>損壞的JSON資料：</strong>' . $corrupted_count . ' 筆<br>';
    
} else {
    echo '❌ 題目資料表不存在<br>';
}
echo '</div>';

// 3. 檢查具體的題目資料
if ($table_exists) {
    echo '<div style="background: #e7f3ff; padding: 15px; border-radius: 5px; border: 1px solid #b3d9ff; margin: 20px 0;">';
    echo '<strong>3. 題目資料檢查：</strong><br>';
    
    $questions = $wpdb->get_results("SELECT * FROM $table_name ORDER BY id LIMIT 5");
    
    foreach ($questions as $index => $question) {
        echo '<strong>題目 ' . ($index + 1) . ' (ID: ' . $question->id . ')：</strong><br>';
        echo '- 分類：' . esc_html($question->category_key) . '<br>';
        echo '- 順序：' . esc_html($question->question_order) . '<br>';
        echo '- 啟用：' . ($question->is_active ? '是' : '否') . '<br>';
        
        // 檢查JSON資料
        $options_valid = !empty($question->options_json) && json_decode($question->options_json) !== null;
        $scores_valid = !empty($question->scores_json) && json_decode($question->scores_json) !== null;
        
        echo '- 選項JSON：' . ($options_valid ? '✅ 有效' : '❌ 無效') . '<br>';
        echo '- 配分JSON：' . ($scores_valid ? '✅ 有效' : '❌ 無效') . '<br>';
        
        if (!$options_valid || !$scores_valid) {
            echo '<div style="background: #fff3cd; padding: 10px; border-radius: 3px; margin: 5px 0;">';
            echo '<strong>⚠️ 發現損壞的JSON資料：</strong><br>';
            if (!$options_valid) {
                echo '選項JSON：' . esc_html(substr($question->options_json, 0, 100)) . '<br>';
            }
            if (!$scores_valid) {
                echo '配分JSON：' . esc_html(substr($question->scores_json, 0, 100)) . '<br>';
            }
            echo '</div>';
        }
        echo '<br>';
    }
    echo '</div>';
}

// 4. 修復損壞的JSON資料
if ($table_exists) {
    echo '<h2>🔧 自動修復</h2>';
    echo '<div style="background: #d4edda; padding: 15px; border-radius: 5px; border: 1px solid #c3e6cb; margin: 20px 0;">';
    echo '<strong>4. 修復損壞的JSON資料：</strong><br>';
    
    // 修復空的JSON欄位
    $fixed_count = 0;
    
    // 修復空的options_json
    $result = $wpdb->query("UPDATE $table_name SET options_json = '[]' WHERE options_json IS NULL OR options_json = ''");
    if ($result !== false) {
        $fixed_count += $result;
        echo '✅ 修復了 ' . $result . ' 個空的選項JSON<br>';
    }
    
    // 修復空的scores_json
    $result = $wpdb->query("UPDATE $table_name SET scores_json = '[]' WHERE scores_json IS NULL OR scores_json = ''");
    if ($result !== false) {
        $fixed_count += $result;
        echo '✅ 修復了 ' . $result . ' 個空的配分JSON<br>';
    }
    
    // 修復無效的JSON格式
    $invalid_questions = $wpdb->get_results("SELECT id, options_json, scores_json FROM $table_name WHERE JSON_VALID(options_json) = 0 OR JSON_VALID(scores_json) = 0");
    
    foreach ($invalid_questions as $question) {
        $fixed_options = '[]';
        $fixed_scores = '[]';
        
        if (!empty($question->options_json) && json_decode($question->options_json) === null) {
            $fixed_options = '[]';
        }
        
        if (!empty($question->scores_json) && json_decode($question->scores_json) === null) {
            $fixed_scores = '[]';
        }
        
        $wpdb->update($table_name, 
            array(
                'options_json' => $fixed_options,
                'scores_json' => $fixed_scores
            ), 
            array('id' => $question->id)
        );
        $fixed_count++;
    }
    
    if ($fixed_count > 0) {
        echo '✅ 總共修復了 ' . $fixed_count . ' 個損壞的JSON資料<br>';
    } else {
        echo '✅ 沒有發現需要修復的JSON資料<br>';
    }
    echo '</div>';
}

// 5. 檢查外掛狀態
echo '<h2>🔌 外掛狀態檢查</h2>';
echo '<div style="background: #e7f3ff; padding: 15px; border-radius: 5px; border: 1px solid #b3d9ff; margin: 20px 0;">';
echo '<strong>5. 外掛狀態：</strong><br>';

$plugin_file = 'skin-quiz-plugin/skin-quiz-plugin.php';
if (is_plugin_active($plugin_file)) {
    echo '✅ 皮膚測驗外掛已啟用<br>';
} else {
    echo '❌ 皮膚測驗外掛未啟用<br>';
}

// 檢查外掛檔案是否存在
$plugin_path = WP_PLUGIN_DIR . '/' . $plugin_file;
if (file_exists($plugin_path)) {
    echo '✅ 外掛檔案存在<br>';
} else {
    echo '❌ 外掛檔案不存在<br>';
}
echo '</div>';

// 6. 提供修復建議
echo '<h2>💡 修復建議</h2>';
echo '<div style="background: #d1ecf1; color: #0c5460; padding: 15px; border-radius: 5px; border: 1px solid #bee5eb; margin: 20px 0;">';
echo '<strong>如果問題仍然存在，請嘗試：</strong><br><br>';
echo '1. <strong>重新啟用外掛：</strong>停用後重新啟用皮膚測驗外掛<br>';
echo '2. <strong>清除快取：</strong>清除WordPress快取和瀏覽器快取<br>';
echo '3. <strong>檢查錯誤日誌：</strong>查看WordPress錯誤日誌<br>';
echo '4. <strong>停用其他外掛：</strong>暫時停用其他外掛測試是否有衝突<br>';
echo '5. <strong>檢查主題：</strong>切換到預設主題測試<br>';
echo '</div>';

// 7. 手動修復按鈕
echo '<h2>🔧 手動修復</h2>';
echo '<div style="background: #fff3cd; padding: 15px; border-radius: 5px; border: 1px solid #ffeaa7; margin: 20px 0;">';
echo '<strong>點擊以下按鈕進行手動修復：</strong><br><br>';

echo '<a href="' . admin_url('admin.php?page=skin-quiz-questions') . '" style="background: #0073aa; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-right: 10px;">前往題目管理</a>';
echo '<a href="' . admin_url('plugins.php') . '" style="background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-right: 10px;">管理外掛</a>';
echo '<a href="' . admin_url('admin.php?page=skin-quiz-results') . '" style="background: #17a2b8; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">測驗結果</a>';

echo '</div>';

echo '<h2>✅ 修復完成</h2>';
echo '<div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; border: 1px solid #c3e6cb; margin: 20px 0;">';
echo '<strong>🎉 緊急修復程序已完成！</strong><br>';
echo '請前往題目管理頁面檢查是否已修復。<br>';
echo '如果問題仍然存在，請聯繫技術支援。';
echo '</div>';
?>
