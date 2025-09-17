<?php
/**
 * 版本號管理檔案
 * 每次重大更新時，只需要修改這個檔案的版本號
 * 然後執行 update-versions.php 來同步更新所有檔案
 */

if (!defined('ABSPATH')) exit;

// 當前版本號
$SKIN_QUIZ_VERSION = '1.8.0';

// 需要更新版本號的檔案清單
$version_files = [
    'skin-quiz-plugin.php' => [
        'pattern' => '/Version:\s*\d+\.\d+\.\d+/',
        'replacement' => 'Version: ' . $SKIN_QUIZ_VERSION
    ],
    'includes/class-skin-quiz-public.php' => [
        'patterns' => [
            '/wp_enqueue_style\(\'skin-quiz-design-system\',[^,]+,\s*array\(\)\s*,\s*\'[^\']+\'\)/',
            '/wp_enqueue_style\(\'skin-quiz-style\',[^,]+,\s*array\([^)]*\)\s*,\s*\'[^\']+\'\)/',
            '/wp_enqueue_script\(\'skin-quiz-script\',[^,]+,\s*array\([^)]*\)\s*,\s*\'[^\']+\'[^)]*\)/'
        ],
        'replacements' => [
            'wp_enqueue_style(\'skin-quiz-design-system\', plugin_dir_url(__FILE__) . \'../public/css/design-system.css\', array(), \'' . $SKIN_QUIZ_VERSION . '\')',
            'wp_enqueue_style(\'skin-quiz-style\', plugin_dir_url(__FILE__) . \'../public/css/quiz-style.css\', array(\'skin-quiz-design-system\'), \'' . $SKIN_QUIZ_VERSION . '\')',
            'wp_enqueue_script(\'skin-quiz-script\', plugin_dir_url(__FILE__) . \'../public/js/quiz-script.js\', array(\'jquery\'), \'' . $SKIN_QUIZ_VERSION . '\', true)'
        ]
    ],
    'includes/class-skin-quiz-admin.php' => [
        'patterns' => [
            '/wp_enqueue_style\(\'skin-quiz-design-system\',[^,]+,\s*array\(\)\s*,\s*\'[^\']+\'\)/',
            '/wp_enqueue_style\(\'skin-quiz-admin-style\',[^,]+,\s*array\([^)]*\)\s*,\s*\'[^\']+\'\)/',
            '/wp_enqueue_script\(\'skin-quiz-admin-script\',[^,]+,\s*array\([^)]*\)\s*,\s*\'[^\']+\'[^)]*\)/'
        ],
        'replacements' => [
            'wp_enqueue_style(\'skin-quiz-design-system\', plugin_dir_url(__FILE__) . \'../public/css/design-system.css\', array(), \'" . $SKIN_QUIZ_VERSION . "\')',
            'wp_enqueue_style(\'skin-quiz-admin-style\', plugin_dir_url(__FILE__) . \'../admin/css/admin-style.css\', array(\'skin-quiz-design-system\'), \'" . $SKIN_QUIZ_VERSION . "\')',
            'wp_enqueue_script(\'skin-quiz-admin-script\', plugin_dir_url(__FILE__) . \'../admin/js/admin-script.js\', array(\'jquery\'), \'" . $SKIN_QUIZ_VERSION . "\', true)'
        ]
    ]
];

// 版本更新記錄
$version_history = [
    '1.0.0' => '初始版本',
    '1.0.1' => '修復AJAX提交問題',
    '1.0.2' => '新增統計分析功能',
    '1.0.3' => '建立版本號管理機制，優化程式結構',
    '1.0.4' => '重新設計美容師專業統計分析，加入實用數據和建議',
    '1.0.5' => '細部優化後台統計圖表顯示與版面問題',
    '1.0.6' => '修正後台統計圖表顯示與區塊排版間距，提升可讀性',
    '1.0.7' => '優化後台統計頁設計、字體、間距、圖例與響應式，提升美觀與可讀性',
    '1.0.8' => '建立現代化設計系統，統一前後台UI/UX風格，使用OKLCH色彩與CSS變數',
    '1.0.9' => '完整題庫更新，四大分類題目擴充至完整版（O:11題、S:19題、P:11題、T:21題），更新計分標準',
    '1.1.0' => '後台測驗紀錄支援批次/全選/全部刪除，性別僅男/女，統計圖表兩欄排版與美化，TOP5區塊修正，全面UI/UX優化',
    '1.2.4' => '移除後台詳細視窗中的作答內容區塊和備註功能，簡化介面',
    '1.2.5' => '修正所有統計數據來源與膚質分布區塊，確保與紀錄表格一致，UI合併優化',
    '1.2.6' => '優化隨機填寫與全型號覆蓋功能，確保16型分布完整，資料流與統計全面連通',
    '1.2.7' => '年齡層分布細分為每5歲一區間，紀錄頁右上角顯示總人數與男女統計',
    '1.2.8' => '年齡分布圖表區間與標籤修正，性別分布顏色明顯區分',
    '1.2.9' => '修正 dashboard canvas id，確保年齡與性別分布圖表正確顯示',
    '1.3.0' => '後台膚質型號欄位與統計分析型號皆加上滑鼠提示，tooltip 顯示速度加快',
    '1.3.1' => '修正膚質測驗紀錄表格型號提示，滑鼠顯示正確中文解說',
    '1.3.2' => '前台結果區塊加 rgb fallback，解決 html2canvas 不支援 oklch 導致無法截圖問題',
    '1.3.3' => '修正結果頁型號連結、前台截圖 fallback、後台型號 tooltip 顯示',
    '1.3.4' => '修復查看詳細說明按鈕連結、下載截圖功能、新增LINE群組按鈕、修正題目顯示位置',
    '1.3.5' => '優化截圖功能穩定性，加強錯誤處理與相容性，修正CSS fallback設定',
    '1.3.6' => '修正水分分類最大分數顯示錯誤，從90分修正為85分',
    '1.3.7' => '全面檢查前後台配分標準，確認所有計分邏輯正確',
    '1.3.8' => '修正隨機填寫功能，確保分數不會超過上限',
    '1.3.9' => '修正P分類缺少第11題，修正加分題計分邏輯',
    '1.4.0' => '改善隨機填寫隨機性，恢復主色調#73B6E4',
    '1.4.1' => '強制設定主色調#73B6E4，改善隨機年齡分布讓年輕族群更多',
    '1.4.2' => '修復後台統計分析儀表板圖表顯示問題，優化設計使用主色調#73B6E4，確保文字最小16px，支援多個數據圖表切換',
    '1.4.3' => '修復圖表顏色轉換問題，改善錯誤處理，優化文字大小設定，確保圖表正常顯示',
    '1.4.4' => '修復標題顯示問題，移除重複統計卡片，簡化設計，強制字體16-18px',
    '1.4.5' => '更新查看詳細說明按鈕連結至新網址 https://medicareoffical.com/bsti-skin-type-solutions/',
    '1.4.6' => '修復儀表板標題顯示問題和字體大小衝突，優化CSS樣式選擇器',
    '1.4.7' => '強制覆蓋外部CSS檔案的字體大小衝突，確保儀表板樣式正確顯示',
    '1.4.8' => '優化字間距和行高，標題放大至32px，改善整體可讀性和視覺效果',
    '1.4.9' => '更新P/N題庫，使用更精確的題目描述和選項，改善測驗準確性',
    '1.5.0' => '更新T/W題庫，優化題目文字更符合台灣人用詞習慣，改善測驗理解度',
    '1.6.0' => '修正結果頁型號連結、前台截圖 fallback、後台型號 tooltip 顯示',
    '1.6.1' => '修正測驗題目：移除第19題分數標示、日曬問題加入五到十年選項、日曬機問題加入五到十次選項',
    '1.6.2' => '修正LINE群組按鈕顏色為#3A4972',
    '1.6.3' => '移除所有題目選項中的加分標示，保持選項簡潔',
    '1.6.4' => '移除個人資料頁面的生活習慣、飲食習慣、保養習慣三個區塊，簡化表單',
    '1.6.5' => '更新結果頁面LINE按鈕文字和提示文字，強調專屬解析與$500折價券',
    '1.6.6' => '修正LINE按鈕顏色強制覆蓋和測驗結果送出訊息置中',
    '1.6.7' => '新增LINE按鈕專用樣式和每頁上一步功能',
    '1.6.8' => '強化LINE按鈕顏色覆蓋，使用多重選擇器確保樣式生效',
    '1.6.9' => '修正測驗配分標準：O分類乾性範圍修正為11-26分，S分類耐受範圍修正為17-29分，確保與文檔標準一致',
    '1.7.0' => '修正T分類最大分數從85分更新為89分，反映21題4分制加加分題的實際最大分數',
    '1.7.1' => '修正結果頁面水分小標題顯示格式，從「水分（T/W）」改為「水分（圖）鬆弛/緊緻」',
    '1.7.2' => '修正LINE按鈕在手機版文字超出問題，添加響應式樣式支援文字換行和縮小',
    '1.7.3' => '根據客戶提供的正確配分標準修正所有分類配分邏輯：O分類增加非常乾區間，S分類增加非常耐受區間，T分類最大分數修正為85分',
    '1.7.4' => '修正T分類標題顯示格式：從「水分（圖）鬆弛」改為「鬆弛 W/T」，並統一與其他三個區塊的顯示格式',
    '1.8.0' => '全面整理檔案結構，刪除不必要的測試檔案，更新所有檔案版本號至1.8.0，修復後台載入問題並優化用戶體驗',
];
?> 