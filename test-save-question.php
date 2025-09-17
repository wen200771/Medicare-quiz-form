<?php
/**
 * 測試儲存題目功能
 * 用於診斷儲存失敗的問題
 */

echo '<h1>🧪 儲存題目功能測試</h1>';
echo '<p><strong>測試時間：</strong>' . date('Y-m-d H:i:s') . '</p>';

// 檢查資料庫連接
global $wpdb;
if ($wpdb) {
    echo '<div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; border: 1px solid #c3e6cb; margin: 20px 0;">';
    echo '<strong>✅ 資料庫連接正常</strong><br>';
    echo '資料庫名稱：' . DB_NAME . '<br>';
    echo '資料表前綴：' . $wpdb->prefix . '<br>';
    echo '</div>';
} else {
    echo '<div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; border: 1px solid #f5c6cb; margin: 20px 0;">';
    echo '<strong>❌ 資料庫連接失敗</strong><br>';
    echo '</div>';
}

// 檢查題目資料表
$table_name = $wpdb->prefix . 'skin_quiz_questions';
$table_exists = $wpdb->get_var("SHOW TABLES LIKE '$table_name'") == $table_name;

if ($table_exists) {
    echo '<div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; border: 1px solid #c3e6cb; margin: 20px 0;">';
    echo '<strong>✅ 題目資料表存在</strong><br>';
    echo '資料表名稱：' . $table_name . '<br>';
    
    // 檢查資料表結構
    $columns = $wpdb->get_results("DESCRIBE $table_name");
    echo '<strong>資料表欄位：</strong><br>';
    foreach ($columns as $column) {
        echo '- ' . $column->Field . ' (' . $column->Type . ')<br>';
    }
    
    // 檢查現有資料
    $count = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
    echo '<strong>現有題目數量：</strong>' . $count . '<br>';
    echo '</div>';
} else {
    echo '<div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; border: 1px solid #f5c6cb; margin: 20px 0;">';
    echo '<strong>❌ 題目資料表不存在</strong><br>';
    echo '請檢查外掛是否正確啟用<br>';
    echo '</div>';
}

// 檢查AJAX處理器
echo '<h2>🔧 AJAX處理器檢查</h2>';
echo '<div style="background: #e7f3ff; padding: 15px; border-radius: 5px; border: 1px solid #b3d9ff; margin: 20px 0;">';
echo '<strong>已註冊的AJAX處理器：</strong><br>';

$ajax_actions = array(
    'skin_quiz_save_question',
    'skin_quiz_delete_question',
    'skin_quiz_get_question',
    'skin_quiz_save_scoring',
    'skin_quiz_delete_scoring',
    'skin_quiz_get_scoring'
);

foreach ($ajax_actions as $action) {
    if (has_action("wp_ajax_$action")) {
        echo '✅ ' . $action . '<br>';
    } else {
        echo '❌ ' . $action . ' (未註冊)<br>';
    }
}
echo '</div>';

// 檢查nonce
echo '<h2>🔐 安全驗證檢查</h2>';
echo '<div style="background: #fff3cd; padding: 15px; border-radius: 5px; border: 1px solid #ffeaa7; margin: 20px 0;">';
echo '<strong>Nonce檢查：</strong><br>';

$nonce = wp_create_nonce('skin_quiz_admin_nonce');
echo '生成的nonce：' . $nonce . '<br>';

if (wp_verify_nonce($nonce, 'skin_quiz_admin_nonce')) {
    echo '✅ Nonce驗證正常<br>';
} else {
    echo '❌ Nonce驗證失敗<br>';
}
echo '</div>';

// 測試資料庫操作
echo '<h2>📝 資料庫操作測試</h2>';
echo '<div style="background: #f8f9fa; padding: 15px; border-radius: 5px; border: 1px solid #dee2e6; margin: 20px 0;">';

if ($table_exists) {
    // 測試插入操作
    $test_data = array(
        'category_key' => 'TEST',
        'category_title' => '測試分類',
        'question_text' => '這是一個測試題目',
        'options_json' => json_encode(['選項1', '選項2']),
        'scores_json' => json_encode([1, 2]),
        'question_order' => 999,
        'is_active' => 0
    );
    
    $insert_result = $wpdb->insert($table_name, $test_data);
    
    if ($insert_result !== false) {
        echo '✅ 測試插入成功<br>';
        
        // 獲取插入的ID
        $test_id = $wpdb->insert_id;
        
        // 測試更新操作
        $update_data = array(
            'question_text' => '這是更新後的測試題目'
        );
        
        $update_result = $wpdb->update($table_name, $update_data, array('id' => $test_id));
        
        if ($update_result !== false) {
            echo '✅ 測試更新成功<br>';
        } else {
            echo '❌ 測試更新失敗：' . $wpdb->last_error . '<br>';
        }
        
        // 測試刪除操作
        $delete_result = $wpdb->delete($table_name, array('id' => $test_id));
        
        if ($delete_result !== false) {
            echo '✅ 測試刪除成功<br>';
        } else {
            echo '❌ 測試刪除失敗：' . $wpdb->last_error . '<br>';
        }
        
    } else {
        echo '❌ 測試插入失敗：' . $wpdb->last_error . '<br>';
    }
} else {
    echo '❌ 無法測試資料庫操作，資料表不存在<br>';
}

echo '</div>';

// 提供修復建議
echo '<h2>💡 修復建議</h2>';
echo '<div style="background: #d1ecf1; color: #0c5460; padding: 15px; border-radius: 5px; border: 1px solid #bee5eb; margin: 20px 0;">';
echo '<strong>如果儲存仍然失敗，請檢查：</strong><br><br>';
echo '1. <strong>瀏覽器控制台：</strong>按F12查看是否有JavaScript錯誤<br>';
echo '2. <strong>網路標籤：</strong>檢查AJAX請求是否正確發送<br>';
echo '3. <strong>伺服器錯誤日誌：</strong>檢查WordPress錯誤日誌<br>';
echo '4. <strong>資料庫權限：</strong>確保WordPress有寫入資料庫的權限<br>';
echo '5. <strong>外掛衝突：</strong>暫時停用其他外掛測試<br>';
echo '</div>';

echo '<h2>🔧 手動測試</h2>';
echo '<div style="background: #e7f3ff; padding: 15px; border-radius: 5px; border: 1px solid #b3d9ff; margin: 20px 0;">';
echo '<strong>請按照以下步驟測試：</strong><br><br>';
echo '1. 前往題目管理頁面<br>';
echo '2. 點擊「➕ 新增題目」按鈕<br>';
echo '3. 填寫完整表單<br>';
echo '4. 點擊「儲存題目」按鈕<br>';
echo '5. 檢查是否顯示成功訊息<br>';
echo '6. 如果失敗，請查看瀏覽器控制台的錯誤訊息<br>';
echo '</div>';

echo '<p><a href="' . admin_url('admin.php?page=skin-quiz-questions') . '" style="background: #0073aa; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">前往題目管理頁面</a></p>';
?>
