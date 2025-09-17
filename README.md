# Medicare Quiz Form（Bowman 16 型膚質測驗外掛）

此外掛為 WordPress 打造完整的鮑曼 16 型膚質測驗解決方案，包含前台互動測驗、後台管理面板、資料統計與建議輸出，協助美容顧問與行銷團隊快速掌握顧客膚況。

## 功能特色
- **互動式測驗體驗**：`public/js/quiz-script.js` 驅動作答流程，動態計算 O/S/P/T 四大向度分數並回傳膚質類型。
- **自訂資料庫結構**：啟用時建立 `skin_quiz_results`、`skin_quiz_questions`、`skin_quiz_scoring` 三張表，確保資料讀寫效率與生命週期控管。
- **後台管理主控台**：`includes/class-skin-quiz-admin.php` 提供儀表板、批次操作、備註紀錄、題庫與評分規則維護等功能。
- **共用設計系統**：前台與後台共用 `public/css/design-system.css`，運用 OKLCH 色彩變數與一致字體設定，維持品牌識別。
- **統計與匯出工具**：整合 Chart.js 與 Flatpickr，支援族群統計、時間範圍篩選與 CSV 式下載，協助行銷分析。
- **繁體中文在地化**：系統語系、題目文案與建議文字皆為繁體中文，符合臺灣市場需求。

## 快速開始
1. 將專案放入 `wp-content/plugins/medicare-quiz-form`，或其他外掛資料夾（維持原始結構即可）。
2. 確認 WordPress 主機支援 PHP 7.4 以上並允許建立資料表。
3. 於 WordPress 後台啟用「Medicare Quiz Form」。
4. 在需要顯示測驗的頁面或文章插入短碼：

   ```php
   [skin_quiz_form]
   ```

   外掛會自動載入必要的 CSS、JS 與 AJAX 端點。

## 後台操作流程
- 由側邊選單進入 **測驗管理**，可瀏覽儀表板、題庫管理、膚質設定與外掛設定等頁面。
- 設定頁可開關「隨機測驗」、「隨機題目」、「批次測驗」等功能，對應 `skin_quiz_options`。
- 詳細檢視作答紀錄、撰寫內部備註、批次刪除資料皆透過 `includes/class-skin-quiz-admin.php` 的 AJAX 端點處理。
- 於 **膚質設定** 調整 Bowman 評分上下限，決定 O/S/P/T 分數如何映射成最終四字母膚質。

## 資料模型
- `wp_skin_quiz_results`：儲存基本資料、分數、最終膚質與原始作答 JSON。
- `wp_skin_quiz_questions`：題庫維護表，包含題目內容、選項與對應分數。
- `wp_skin_quiz_scoring`：膚質類型界線、描述與建議文案。

啟用外掛時的 `skin_quiz_plugin_activate()` 會建立資料表並於首次執行時匯入預設題目與評分設定。

## 專案結構
```
admin/            後台樣式、腳本與儀表板元件
docs/             題庫原始文案與說明資料
includes/         公用與後台類別、AJAX 控制器、啟用邏輯
public/           前台元件的樣式與腳本
skin-quiz-plugin.php   主外掛啟動程式與資料表安裝
questions-management-test.php 題庫 AJAX 儲存測試工具
test-save-question.php        題庫儲存流程測試腳本
version-config.php            版本號設定與資產同步規則
```

## 開發注意事項
- 外掛版本號集中管理於 `version-config.php` 的 `SKIN_QUIZ_VERSION`，更新時請同步調整相關資產版本。
- 前台與後台腳本引用 Chart.js、Flatpickr 等 CDN，若部署環境禁止外連可改為自備檔案。
- 修改題庫或評分時，建議同步更新 `docs/表單題目.md` 以維持文案一致性。

## 貢獻方式
歡迎透過 Pull Request 提交改善：
- 調整 UI/UX 時可附上截圖或操作說明。
- 新增使用者可見文字時，請以繁體中文撰寫並保留在地化語氣。
- 程式碼請遵循現有風格（PHP 採 PSR-2，JS/CSS 保持既有縮排）。

## 授權
版權所有 (c) Wen。
商業使用或授權需求請直接聯絡作者。
