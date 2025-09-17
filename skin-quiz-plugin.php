<?php
// 測試20250701
/*
Plugin Name: 鮑曼16型皮膚分型測驗
Description: 提供專業的皮膚分型測驗，幫助用戶了解自己的膚質類型
Version: 1.8.0
Author: Wen
*/

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// 啟用時建立資料表
register_activation_hook(__FILE__, 'skin_quiz_plugin_activate');
function skin_quiz_plugin_activate() {
    global $wpdb;
    $charset_collate = $wpdb->get_charset_collate();
    
    // 測驗結果資料表
    $table_name = $wpdb->prefix . 'skin_quiz_results';
    $sql = "CREATE TABLE $table_name (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        phone VARCHAR(20),
        gender VARCHAR(20),
        age VARCHAR(20),
        location VARCHAR(50),
        occupation VARCHAR(50),
        income_level VARCHAR(50),
        source VARCHAR(50),
        sleep_hours VARCHAR(50),
        stress_level VARCHAR(20),
        sun_exposure VARCHAR(20),
        exercise_frequency VARCHAR(50),
        diet_habit VARCHAR(20),
        water_intake VARCHAR(20),
        skincare_habit VARCHAR(50),
        skincare_budget VARCHAR(50),
        skincare_frequency VARCHAR(50),
        skin_concerns LONGTEXT,
        o_score FLOAT,
        s_score FLOAT,
        p_score FLOAT,
        t_score FLOAT,
        final_type VARCHAR(10),
        answers_json LONGTEXT,
        remark LONGTEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) $charset_collate;";
    
    // 題目管理資料表
    $questions_table = $wpdb->prefix . 'skin_quiz_questions';
    $questions_sql = "CREATE TABLE $questions_table (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        category_key VARCHAR(10) NOT NULL,
        category_title VARCHAR(50) NOT NULL,
        question_text LONGTEXT NOT NULL,
        options_json LONGTEXT NOT NULL,
        scores_json LONGTEXT NOT NULL,
        question_order INT DEFAULT 0,
        is_active TINYINT(1) DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY category_key (category_key),
        KEY question_order (question_order),
        KEY is_active (is_active)
    ) $charset_collate;";
    
    // 膚質類型配分設定資料表
    $scoring_table = $wpdb->prefix . 'skin_quiz_scoring';
    $scoring_sql = "CREATE TABLE $scoring_table (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        skin_type VARCHAR(10) NOT NULL,
        o_min FLOAT DEFAULT 0,
        o_max FLOAT DEFAULT 44,
        s_min FLOAT DEFAULT 0,
        s_max FLOAT DEFAULT 77,
        p_min FLOAT DEFAULT 0,
        p_max FLOAT DEFAULT 45,
        t_min FLOAT DEFAULT 0,
        t_max FLOAT DEFAULT 85,
        description LONGTEXT,
        advice LONGTEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY skin_type (skin_type)
    ) $charset_collate;";
    
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql); // 測驗結果資料表
    dbDelta($questions_sql); // 題目管理資料表
    dbDelta($scoring_sql); // 配分設定資料表
    
    // 初始化預設題目資料
    skin_quiz_init_default_questions();
    
    // 初始化預設配分設定
    skin_quiz_init_default_scoring();
}

// 初始化預設題目資料
function skin_quiz_init_default_questions() {
    global $wpdb;
    $table = $wpdb->prefix . 'skin_quiz_questions';
    
    // 檢查是否已有資料
    $existing = $wpdb->get_var("SELECT COUNT(*) FROM $table");
    if ($existing > 0) {
        return; // 已有資料，不重複初始化
    }
    
    // 預設題目資料
    $default_questions = [
        // O/D 油脂題目
        [
            'category_key' => 'O',
            'category_title' => '油脂 O/D',
            'question_text' => '洗完臉後，不要擦任何乳液、防曬、化妝水、蜜粉或其他產品。兩到三小時後，在明亮的光線下照鏡子。你的額頭和臉頰摸起來或看起來是：',
            'options_json' => json_encode([
                '非常粗糙、脫屑或灰灰的',
                '緊繃',
                '水潤，沒有反光',
                '油亮，會反光'
            ]),
            'scores_json' => json_encode([0, 1, 2, 3]),
            'question_order' => 1
        ],
        [
            'category_key' => 'O',
            'category_title' => '油脂 O/D',
            'question_text' => '拍照時，你的臉看起來油亮：',
            'options_json' => json_encode([
                '從來沒有，或從沒注意到',
                '有時候',
                '經常',
                '總是'
            ]),
            'scores_json' => json_encode([0, 1, 2, 3]),
            'question_order' => 2
        ],
        // S/R 敏感題目
        [
            'category_key' => 'S',
            'category_title' => '敏感 S/R',
            'question_text' => '你的臉上會長紅紅的痘痘或疹子嗎？',
            'options_json' => json_encode([
                '從來沒有',
                '很少',
                '至少一個月一次',
                '至少一週一次'
            ]),
            'scores_json' => json_encode([0, 1, 2, 3]),
            'question_order' => 1
        ],
        [
            'category_key' => 'S',
            'category_title' => '敏感 S/R',
            'question_text' => '使用護膚產品（包含洗面乳、乳液、化妝水和化妝品）會讓你的臉長痘、長疹子、發癢或刺痛嗎？',
            'options_json' => json_encode([
                '從來不會',
                '很少會',
                '經常會',
                '總是會',
                '我臉上不用這些產品'
            ]),
            'scores_json' => json_encode([0, 1, 2, 3, 0]),
            'question_order' => 2
        ],
        // P/N 色素題目
        [
            'category_key' => 'P',
            'category_title' => '色素 P/N',
            'question_text' => '你的臉上長了痘痘或內生毛髮之後，會留下黑色的疤痕嗎？',
            'options_json' => json_encode([
                '從來沒有，或我從沒注意過',
                '有時候會',
                '經常會',
                '總是會',
                '我臉上從來沒長過痘痘或內生毛髮'
            ]),
            'scores_json' => json_encode([0, 1, 2, 3, 0]),
            'question_order' => 1
        ],
        [
            'category_key' => 'P',
            'category_title' => '色素 P/N',
            'question_text' => '如果你割傷自己，棕色（不是粉紅色）的痕跡會留多久？',
            'options_json' => json_encode([
                '一個禮拜',
                '幾個禮拜',
                '幾個月',
                '好幾個月'
            ]),
            'scores_json' => json_encode([0, 1, 2, 3]),
            'question_order' => 2
        ],
        // T/W 緊緻題目
        [
            'category_key' => 'T',
            'category_title' => '緊緻/皺紋 T/W',
            'question_text' => '你臉上有皺紋嗎？',
            'options_json' => json_encode([
                '沒有，就算笑、皺眉或挑眉時也沒有',
                '只有我笑、皺眉或挑眉時才有',
                '有，有表情的時候很明顯，沒表情時也有一些',
                '有，就算我沒有笑、皺眉或挑眉，皺紋還是很明顯'
            ]),
            'scores_json' => json_encode([0, 1, 2, 3]),
            'question_order' => 1
        ],
        [
            'category_key' => 'T',
            'category_title' => '緊緻/皺紋 T/W',
            'question_text' => '你媽媽的臉部肌膚看起來幾歲？',
            'options_json' => json_encode([
                '比她的實際年齡年輕五到十年',
                '像她的實際年齡',
                '比她的實際年齡大五歲',
                '比她的實際年齡大超過五歲',
                '不適用；我被領養，或是我不記得'
            ]),
            'scores_json' => json_encode([0, 1, 2, 3, 1]),
            'question_order' => 2
        ]
    ];
    
    // 插入預設題目
    foreach ($default_questions as $question) {
        $wpdb->insert($table, $question);
    }
}

// 初始化預設配分設定
function skin_quiz_init_default_scoring() {
    global $wpdb;
    $table = $wpdb->prefix . 'skin_quiz_scoring';
    
    // 檢查是否已有資料
    $existing = $wpdb->get_var("SELECT COUNT(*) FROM $table");
    if ($existing > 0) {
        return; // 已有資料，不重複初始化
    }
    
    // 預設配分設定
    $default_scoring = [
        [
            'skin_type' => 'OSPT',
            'o_min' => 27,
            'o_max' => 44,
            's_min' => 30,
            's_max' => 77,
            'p_min' => 30,
            'p_max' => 45,
            't_min' => 40,
            't_max' => 85,
            'description' => '油性敏感色素緊緻型',
            'advice' => '控油+舒緩+美白+抗老'
        ],
        [
            'skin_type' => 'OSPW',
            'o_min' => 27,
            'o_max' => 44,
            's_min' => 30,
            's_max' => 77,
            'p_min' => 30,
            'p_max' => 45,
            't_min' => 0,
            't_max' => 40,
            'description' => '油性敏感色素鬆弛型',
            'advice' => '控油+舒緩+美白+緊緻'
        ],
        [
            'skin_type' => 'OSNT',
            'o_min' => 27,
            'o_max' => 44,
            's_min' => 30,
            's_max' => 77,
            'p_min' => 0,
            'p_max' => 30,
            't_min' => 40,
            't_max' => 85,
            'description' => '油性敏感非色素緊緻型',
            'advice' => '控油+舒緩+抗老'
        ],
        [
            'skin_type' => 'OSNW',
            'o_min' => 27,
            'o_max' => 44,
            's_min' => 30,
            's_max' => 77,
            'p_min' => 0,
            'p_max' => 30,
            't_min' => 0,
            't_max' => 40,
            'description' => '油性敏感非色素鬆弛型',
            'advice' => '控油+舒緩+緊緻'
        ]
    ];
    
    // 插入預設配分設定
    foreach ($default_scoring as $scoring) {
        $wpdb->insert($table, $scoring);
    }
}

// 載入前台與後台功能
require_once plugin_dir_path(__FILE__) . 'includes/class-skin-quiz-public.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-skin-quiz-admin.php'; 