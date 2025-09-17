<?php
if (!defined('ABSPATH')) exit;

class Skin_Quiz_Admin {
    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_pages'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
        add_action('admin_init', array($this, 'init_settings'));
        add_action('wp_ajax_skin_quiz_save_settings', array($this, 'save_settings'));
        add_action('wp_ajax_skin_quiz_detail', array($this, 'ajax_detail'));
        add_action('wp_ajax_skin_quiz_save_remark', array($this, 'ajax_save_remark'));
        add_action('wp_ajax_skin_quiz_get_remarks_batch', array($this, 'ajax_get_remarks_batch'));
        add_action('wp_ajax_skin_quiz_save_question', array($this, 'ajax_save_question'));
        add_action('wp_ajax_skin_quiz_delete_question', array($this, 'ajax_delete_question'));
        add_action('wp_ajax_skin_quiz_save_scoring', array($this, 'ajax_save_scoring'));
        add_action('wp_ajax_skin_quiz_delete_scoring', array($this, 'ajax_delete_scoring'));
        add_action('wp_ajax_skin_quiz_get_question', array($this, 'ajax_get_question'));
        add_action('wp_ajax_skin_quiz_get_scoring', array($this, 'ajax_get_scoring'));
    }
    public function add_admin_pages() {
        add_menu_page('測驗管理', '測驗管理', 'manage_options', 'skin-quiz-results', array($this, 'render_results_page'), 'dashicons-admin-users');
        add_submenu_page('skin-quiz-results', '統計分析', '統計分析', 'manage_options', 'skin-quiz-dashboard', array($this, 'render_dashboard_page'));
        add_submenu_page('skin-quiz-results', '題目管理', '題目管理', 'manage_options', 'skin-quiz-questions', array($this, 'render_questions_page'));
        add_submenu_page('skin-quiz-results', '配分設定', '配分設定', 'manage_options', 'skin-quiz-scoring', array($this, 'render_scoring_page'));
        add_submenu_page('skin-quiz-results', '設定', '設定', 'manage_options', 'skin-quiz-settings', array($this, 'render_settings_page'));
    }
    public function enqueue_admin_scripts() {
        wp_enqueue_style('skin-quiz-design-system', plugin_dir_url(__FILE__) . '../public/css/design-system.css', array(), '1.8.0');
        wp_enqueue_style('skin-quiz-admin-style', plugin_dir_url(__FILE__) . '../admin/css/admin-style.css', array('skin-quiz-design-system'), '1.8.0');
        wp_enqueue_style('flatpickr', 'https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css', array(), null);
        wp_enqueue_script('flatpickr', 'https://cdn.jsdelivr.net/npm/flatpickr', array(), null, true);
        wp_enqueue_script('flatpickr-zh', 'https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/zh.js', array('flatpickr'), null, true);
        wp_enqueue_script('skin-quiz-admin-script', plugin_dir_url(__FILE__) . '../admin/js/admin-script.js', array('jquery', 'flatpickr'), '1.8.0', true);
        wp_enqueue_script('chart-js', 'https://cdn.jsdelivr.net/npm/chart.js', array(), null, true);
        
        // 傳遞 AJAX URL 到 JavaScript
        wp_localize_script('skin-quiz-admin-script', 'skinQuizAdmin', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('skin_quiz_admin_nonce')
        ));
    }
    public function render_results_page() {
        global $wpdb;
        $table = $wpdb->prefix . 'skin_quiz_results';
        
        // 獲取總人數統計（不限制數量）
        $total_stats = $wpdb->get_results("SELECT gender FROM $table");
        $total_count = count($total_stats);
        $male_count = 0;
        $female_count = 0;
        foreach($total_stats as $r) {
            if($r->gender === '男') $male_count++;
            if($r->gender === '女') $female_count++;
        }
        
        // 獲取所有資料用於表格顯示和搜索
        $results = $wpdb->get_results("SELECT * FROM $table ORDER BY created_at DESC");
        
        // 如果資料量太大，顯示警告
        if(count($results) > 1000) {
            echo '<div style="background:#fff3cd;border:1px solid #ffeaa7;color:#856404;padding:12px;margin-bottom:16px;border-radius:4px;">';
            echo '<strong>注意：</strong>目前載入了 ' . count($results) . ' 筆資料，建議使用篩選功能來縮小範圍以提升效能。';
            echo '</div>';
        }
        echo '<div class="skin-quiz-admin-wrap"><div class="wrap">';
        
        // 標題和統計卡片在同一行
        echo '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">';
        echo '<h1 style="margin:0;">測驗管理</h1>';
        echo '<div style="display:flex;gap:12px;align-items:center;">';
        echo '<div class="skin-quiz-card" style="padding:12px 16px;"><div class="num" style="font-size:20px;font-weight:600;">' . $total_count . '</div><div class="label" style="font-size:14px;">總測驗人數</div></div>';
        echo '<div class="skin-quiz-card" style="padding:12px 16px;"><div class="num" style="font-size:20px;font-weight:600;">' . $male_count . '</div><div class="label" style="font-size:14px;">男</div></div>';
        echo '<div class="skin-quiz-card" style="padding:12px 16px;"><div class="num" style="font-size:20px;font-weight:600;">' . $female_count . '</div><div class="label" style="font-size:14px;">女</div></div>';
        echo '</div>';
        echo '</div>';
        
        // 篩選器區域
        echo '<div style="margin-bottom:12px;background:var(--card);padding:12px;border-radius:var(--radius);border:1px solid var(--border);">';
        // 第一行：篩選器
        echo '<div style="display:flex;gap:16px;align-items:center;flex-wrap:nowrap;overflow-x:auto;font-size:16px;">';
        
        // 搜索框
        echo '<div style="display:flex;align-items:center;gap:8px;">';
        echo '<label style="font-size:16px;color:var(--muted-foreground);">搜索：</label>';
        echo '<input type="text" id="filter-search" style="padding:6px 10px;border:1px solid var(--border);border-radius:4px;font-size:16px;width:200px;" placeholder="搜尋所有資料內容...">';
        echo '</div>';
        
        // 性別篩選
        echo '<div style="display:flex;align-items:center;gap:8px;">';
        echo '<label style="font-size:16px;color:var(--muted-foreground);">性別：</label>';
        echo '<select id="filter-gender" class="filter-select" style="padding:6px 10px;border:1px solid var(--border);border-radius:4px;font-size:16px;">';
        echo '<option value="">全部</option>';
        echo '<option value="男">男</option>';
        echo '<option value="女">女</option>';
        echo '</select>';
        echo '</div>';
        
        // 年齡範圍篩選
        echo '<div style="display:flex;align-items:center;gap:8px;">';
        echo '<label style="font-size:16px;color:var(--muted-foreground);">年齡：</label>';
        echo '<select id="filter-age" class="filter-select" style="padding:6px 10px;border:1px solid var(--border);border-radius:4px;font-size:16px;">';
        echo '<option value="">全部</option>';
        echo '<option value="18-25">18-25歲</option>';
        echo '<option value="26-35">26-35歲</option>';
        echo '<option value="36-45">36-45歲</option>';
        echo '<option value="46-55">46-55歲</option>';
        echo '<option value="56+">56歲以上</option>';
        echo '</select>';
        echo '</div>';
        
        // 皮膚類型篩選
        echo '<div style="display:flex;align-items:center;gap:8px;">';
        echo '<label style="font-size:16px;color:var(--muted-foreground);">膚質：</label>';
        echo '<select id="filter-skin-type" class="filter-select" style="padding:6px 10px;border:1px solid var(--border);border-radius:4px;font-size:16px;">';
        echo '<option value="">全部</option>';
        echo '<option value="OSPT">OSPT (油性敏感色素緊緻)</option>';
        echo '<option value="OSPW">OSPW (油性敏感色素鬆弛)</option>';
        echo '<option value="OSNT">OSNT (油性敏感非色素緊緻)</option>';
        echo '<option value="OSNW">OSNW (油性敏感非色素鬆弛)</option>';
        echo '<option value="ORPT">ORPT (油性耐受色素緊緻)</option>';
        echo '<option value="ORPW">ORPW (油性耐受色素鬆弛)</option>';
        echo '<option value="ORNT">ORNT (油性耐受非色素緊緻)</option>';
        echo '<option value="ORNW">ORNW (油性耐受非色素鬆弛)</option>';
        echo '<option value="DSPT">DSPT (乾性敏感色素緊緻)</option>';
        echo '<option value="DSPW">DSPW (乾性敏感色素鬆弛)</option>';
        echo '<option value="DSNT">DSNT (乾性敏感非色素緊緻)</option>';
        echo '<option value="DSNW">DSNW (乾性敏感非色素鬆弛)</option>';
        echo '<option value="DRPT">DRPT (乾性耐受色素緊緻)</option>';
        echo '<option value="DRPW">DRPW (乾性耐受色素鬆弛)</option>';
        echo '<option value="DRNT">DRNT (乾性耐受非色素緊緻)</option>';
        echo '<option value="DRNW">DRNW (乾性耐受非色素鬆弛)</option>';
        echo '</select>';
        echo '</div>';
        
        // 備註篩選
        echo '<div style="display:flex;align-items:center;gap:8px;">';
        echo '<label style="font-size:16px;color:var(--muted-foreground);">備註：</label>';
        echo '<select id="filter-remark" class="filter-select" style="padding:6px 10px;border:1px solid var(--border);border-radius:4px;font-size:16px;">';
        echo '<option value="">全部</option>';
        echo '<option value="has">有備註</option>';
        echo '<option value="none">無備註</option>';
        echo '</select>';
        echo '</div>';
        
        // 日期範圍篩選
        echo '<div style="display:flex;align-items:center;gap:8px;">';
        echo '<label style="font-size:16px;color:var(--muted-foreground);">日期：</label>';
        echo '<input type="text" id="filter-date-range" style="padding:6px 10px;border:1px solid var(--border);border-radius:4px;font-size:16px;width:200px;" placeholder="選擇日期範圍" readonly>';
        echo '</div>';
        
        // 篩選按鈕
        echo '<div style="display:flex;gap:8px;">';
        echo '<button class="button" id="skin-quiz-apply-filter" style="padding:6px 12px;font-size:16px;">套用篩選</button>';
        echo '<button class="button" id="skin-quiz-clear-filter" style="padding:6px 12px;font-size:16px;background:var(--muted);color:var(--muted-foreground);">清除篩選</button>';
        echo '</div>';
        echo '</div>';
        
        // 第二行：篩選結果計數
        echo '<div style="margin-top:8px;display:flex;align-items:center;gap:8px;">';
        echo '<span style="font-size:16px;color:var(--muted-foreground);">符合條件：</span>';
        echo '<span id="filter-result-count" style="font-size:16px;font-weight:600;color:var(--primary);">'.$total_count.'</span>';
        echo '<span style="font-size:16px;color:var(--muted-foreground);">筆</span>';
        echo '</div>';
        
        echo '</div>';
        
        // 刪除按鈕區域（在表格上方，與篩選器保持距離，切齊表格左邊）
        echo '<div style="margin-top:30px;margin-bottom:8px;display:flex;gap:8px;align-items:center;">';
        echo '<button class="button" id="skin-quiz-delete-selected" style="font-size:14px;padding:4px 8px;">刪除所選</button>';
        echo '<button class="button" id="skin-quiz-delete-all" style="background:var(--destructive);color:#fff;font-size:14px;padding:4px 8px;">全部刪除</button>';
        echo '</div>';
        
        echo '<table class="widefat fixed striped"><thead><tr>';
        echo '<th><input type="checkbox" id="skin-quiz-select-all"></th>';
        echo '<th>編號</th>';
        echo '<th>姓名</th>';
        echo '<th>Email</th>';
        echo '<th class="sortable" data-sort="gender">性別 <span class="sort-arrows">↕</span></th>';
        echo '<th class="sortable" data-sort="age">年齡 <span class="sort-arrows">↕</span></th>';
        echo '<th class="sortable" data-sort="date">填寫時間 <span class="sort-arrows">↕</span></th>';
        echo '<th class="sortable" data-sort="o">O <span class="sort-arrows">↕</span></th>';
        echo '<th class="sortable" data-sort="s">S <span class="sort-arrows">↕</span></th>';
        echo '<th class="sortable" data-sort="p">P <span class="sort-arrows">↕</span></th>';
        echo '<th class="sortable" data-sort="t">T <span class="sort-arrows">↕</span></th>';
        echo '<th class="sortable" data-sort="skin-type">皮膚類型 <span class="sort-arrows">↕</span></th>';
        echo '<th class="sortable" data-sort="remark">備註 <span class="sort-arrows">↕</span></th>';
        echo '<th>操作</th>';
        echo '</tr></thead><tbody>';
        $row_number = 1;
        foreach($results as $r) {
            echo '<tr>';
            echo '<td><input type="checkbox" class="skin-quiz-row-checkbox" value="'.esc_attr($r->id).'"/></td>';
            echo '<td>'.$row_number.'</td>';
            echo '<td>'.esc_html($r->name).'</td>';
            echo '<td>'.esc_html($r->email).'</td>';
            echo '<td>'.esc_html($r->gender).'</td>';
            echo '<td>'.esc_html($r->age).'</td>';
            echo '<td>'.esc_html(date('Y-m-d', strtotime($r->created_at))).'</td>';
            echo '<td>'.esc_html($r->o_score).'</td>';
            echo '<td>'.esc_html($r->s_score).'</td>';
            echo '<td>'.esc_html($r->p_score).'</td>';
            echo '<td>'.esc_html($r->t_score).'</td>';
            $desc = isset($type_descs[$r->final_type]) ? $type_descs[$r->final_type] : '';
            $detail_desc = $this->get_detailed_skin_description($r->o_score, $r->s_score, $r->p_score, $r->t_score);
            echo '<td><span class="skin-quiz-type-tooltip" data-tooltip="'.$desc.'<br><br>詳細分析：'.$detail_desc.'">'.esc_html($r->final_type).'<br><small style="color:#666;">'.$detail_desc.'</small></span></td>';
            echo '<td>'.(!empty($r->remark) ? '<span style="color:#10b981;" title="有備註">✓</span>' : '<span style="color:#ccc;" title="無備註">—</span>').'</td>';
            echo '<td><button class="button skin-quiz-detail-btn" data-id="'.esc_attr($r->id).'">詳情</button></td>';
            echo '</tr>';
            $row_number++;
        }
        echo '</tbody></table>';
        echo '<div id="skin-quiz-detail-modal" style="display:none;"></div>';
        echo '<script>
jQuery(function($){
  // 頁面載入時預載入備註內容
  preloadRemarks();
  
  $(document).on("click", ".skin-quiz-detail-btn", function(){
    var id = $(this).data("id");
    console.log("點擊詳情按鈕，ID:", id);
    $.post(ajaxurl, {action:"skin_quiz_detail", id:id}, function(html){
      console.log("收到詳情回應:", html);
      $("#skin-quiz-detail-modal").html(html).addClass("show").show();
      console.log("模態框已顯示");
    }).fail(function(xhr, status, error) {
      console.error("詳情請求失敗:", error);
      alert("載入詳情失敗，請重試");
    });
  });
  $(document).on("click", "#skin-quiz-detail-close", function(){
    $("#skin-quiz-detail-modal").removeClass("show").hide();
  });
  
  // 點擊背景關閉模態框
  $(document).on("click", "#skin-quiz-detail-modal", function(e){
    if(e.target === this) {
      $(this).removeClass("show").hide();
    }
  });
  
  // 儲存備註
  $(document).on("click", "#skin-quiz-save-remark", function(){
    var id = $(this).data("id");
    var remark = $("#skin-quiz-remark").val();
    var $btn = $(this);
    var $status = $("#skin-quiz-remark-status");
    
    $btn.prop("disabled", true).text("儲存中...");
    $status.text("").removeClass("error success");
    
    $.post(ajaxurl, {
      action: "skin_quiz_save_remark",
      id: id,
      remark: remark
    }, function(response){
      if(response.success) {
        $status.text("✓ " + response.data).addClass("success").css("color", "#10b981");
        setTimeout(function(){
          $status.text("").removeClass("success");
        }, 3000);
      } else {
        $status.text("✗ " + response.data).addClass("error").css("color", "#ef4444");
      }
    }).fail(function(){
      $status.text("✗ 網路錯誤，請重試").addClass("error").css("color", "#ef4444");
    }).always(function(){
      $btn.prop("disabled", false).text("儲存備註");
    });
  });
  
  // 全選
  $(document).on("change", "#skin-quiz-select-all", function(){
    $(".skin-quiz-row-checkbox").prop("checked", this.checked);
  });
  // 刪除所選
  $(document).on("click", "#skin-quiz-delete-selected", function(){
    var ids = $(".skin-quiz-row-checkbox:checked").map(function(){return this.value;}).get();
    if(ids.length===0) { alert("請先勾選要刪除的資料"); return; }
    if(!confirm("確定要刪除所選資料？")) return;
    $.post(ajaxurl, {action:"skin_quiz_delete", ids:ids}, function(res){ location.reload(); });
  });
  // 全部刪除
  $(document).on("click", "#skin-quiz-delete-all", function(){
    if(!confirm("確定要刪除全部資料？此操作無法還原！")) return;
    $.post(ajaxurl, {action:"skin_quiz_delete_all"}, function(res){ location.reload(); });
  });
  
  // 初始化日期範圍選擇器
  if(typeof flatpickr !== "undefined") {
    flatpickr("#filter-date-range", {
      mode: "range",
      dateFormat: "Y-m-d",
      locale: "zh",
      placeholder: "選擇日期範圍",
      allowInput: false,
      clickOpens: true,
      onChange: function(selectedDates, dateStr, instance) {
        // 當日期選擇改變時，可以觸發篩選
        if(selectedDates.length === 2) {
          console.log("選擇的日期範圍:", selectedDates[0], "至", selectedDates[1]);
        }
      }
    });
  }
  
  // 篩選功能
  $(document).on("click", "#skin-quiz-apply-filter", function(){
    var searchText = $("#filter-search").val().toLowerCase().trim();
    var gender = $("#filter-gender").val();
    var age = $("#filter-age").val();
    var skinType = $("#filter-skin-type").val();
    var remark = $("#filter-remark").val();
    
    // 從日期範圍選擇器獲取日期
    var dateRange = $("#filter-date-range").val();
    var dateFrom = "";
    var dateTo = "";
    if(dateRange) {
      var dates = dateRange.split(" 至 ");
      if(dates.length === 2) {
        dateFrom = dates[0];
        dateTo = dates[1];
      }
    }
    
    console.log("篩選條件:", {searchText, gender, age, skinType, remark, dateFrom, dateTo});
    
    var visibleCount = 0;
    
    $("table tbody tr").each(function(){
      var $row = $(this);
      var show = true;
      
      // 搜索篩選 (搜索所有欄位內容)
      if(searchText && show) {
        var allText = "";
        // 收集所有欄位的文字內容（除了勾選框和操作按鈕）
        for(var i = 1; i <= 12; i++) {
          allText += $row.find("td:eq(" + i + ")").text().toLowerCase().trim() + " ";
        }
        
        // 特別處理備註內容 - 從詳情視窗中獲取
        var rowId = $row.find("td:eq(0) input").val();
        var remarkText = getRemarkText(rowId);
        if(remarkText) {
          allText += remarkText.toLowerCase() + " ";
        }
        
        console.log("搜索比較:", allText, searchText);
        if(!allText.includes(searchText)) {
          show = false;
        }
      }
      
      // 性別篩選 (第5欄，索引4)
      if(gender && show) {
        var rowGender = $row.find("td:eq(4)").text().trim();
        console.log("性別比較:", rowGender, gender, rowGender === gender);
        if(rowGender !== gender) {
          show = false;
        }
      }
      
      // 年齡篩選 (第6欄，索引5)
      if(age && show) {
        var ageText = $row.find("td:eq(5)").text().trim();
        var ageValue = parseInt(ageText);
        console.log("年齡比較:", ageValue, age);
        
        if(age === "18-25" && (ageValue < 18 || ageValue > 25)) show = false;
        else if(age === "26-35" && (ageValue < 26 || ageValue > 35)) show = false;
        else if(age === "36-45" && (ageValue < 36 || ageValue > 45)) show = false;
        else if(age === "46-55" && (ageValue < 46 || ageValue > 55)) show = false;
        else if(age === "56+" && ageValue < 56) show = false;
      }
      
      // 膚質篩選 (第12欄，索引11) - 檢查膚質類型代碼
      if(skinType && show) {
        var skinTypeCode = $row.find("td:eq(11)").text().trim().split(" ")[0]; // 取膚質代碼部分
        console.log("膚質比較:", skinTypeCode, skinType, skinTypeCode.includes(skinType));
        if(!skinTypeCode.includes(skinType)) {
          show = false;
        }
      }
      
      // 備註篩選 (第13欄，索引12)
      if(remark && show) {
        var hasRemark = $row.find("td:eq(12)").text().trim() === "✓";
        console.log("備註比較:", hasRemark, remark);
        if(remark === "has" && !hasRemark) show = false;
        else if(remark === "none" && hasRemark) show = false;
      }
      
      // 日期篩選 (第7欄，索引6)
      if((dateFrom || dateTo) && show) {
        var dateText = $row.find("td:eq(6)").text().trim();
        var rowDate = new Date(dateText);
        console.log("日期比較:", dateText, rowDate, dateFrom, dateTo);
        
        if(dateFrom) {
          var fromDate = new Date(dateFrom);
          if(rowDate < fromDate) show = false;
        }
        
        if(dateTo) {
          var toDate = new Date(dateTo);
          toDate.setHours(23, 59, 59); // 設定為當天結束
          if(rowDate > toDate) show = false;
        }
      }
      
      $row.toggle(show);
      if(show) visibleCount++;
    });
    
    // 更新編號
    updateRowNumbers();
    
    // 更新篩選結果計數
    $("#filter-result-count").text(visibleCount);
  });
  
  // 清除篩選
  $(document).on("click", "#skin-quiz-clear-filter", function(){
    $("#filter-search, #filter-gender, #filter-age, #filter-skin-type, #filter-remark").val("");
    $("#filter-date-range").val("");
    $("table tbody tr").show();
    updateRowNumbers();
    
    // 更新篩選結果計數為總數
    var totalRows = $("table tbody tr").length;
    $("#filter-result-count").text(totalRows);
  });
  
  // 即時搜索功能
  $(document).on("input", "#filter-search", function(){
    var searchText = $(this).val().toLowerCase().trim();
    var visibleCount = 0;
    
    $("table tbody tr").each(function(){
      var $row = $(this);
      var show = true;
      
      if(searchText) {
        var allText = "";
        // 收集所有欄位的文字內容（除了勾選框和操作按鈕）
        for(var i = 1; i <= 12; i++) {
          allText += $row.find("td:eq(" + i + ")").text().toLowerCase().trim() + " ";
        }
        
        // 特別處理備註內容
        var rowId = $row.find("td:eq(0) input").val();
        var remarkText = getRemarkText(rowId);
        if(remarkText) {
          allText += remarkText.toLowerCase() + " ";
        }
        
        if(!allText.includes(searchText)) {
          show = false;
        }
      }
      
      $row.toggle(show);
      if(show) visibleCount++;
    });
    
    updateRowNumbers();
    $("#filter-result-count").text(visibleCount);
  });
  

  
  // 排序功能
  var currentSort = { column: null, direction: "asc" };
  
  $(document).on("click", ".sortable", function(){
    var column = $(this).data("sort");
    var $arrow = $(this).find(".sort-arrows");
    
    // 清除其他欄位的排序狀態
    $(".sortable .sort-arrows").text("↕").removeClass("sort-asc sort-desc");
    
         // 切換排序方向
     if(currentSort.column === column) {
       if(currentSort.direction === "asc") {
         currentSort.direction = "desc";
         $arrow.text("↓").addClass("sort-desc");
       } else if(currentSort.direction === "desc") {
         currentSort.column = null;
         currentSort.direction = "asc";
         $arrow.text("↕");
         // 恢復預設排序（按填寫時間倒序）
         sortTable("date", "desc");
         return;
       }
     } else {
       currentSort.column = column;
       currentSort.direction = "asc";
       $arrow.text("↑").addClass("sort-asc");
     }
    
    sortTable(column, currentSort.direction);
  });
  
  // 排序表格函數
  function sortTable(column, direction) {
    var $tbody = $("table tbody");
    var rows = $tbody.find("tr").get();
    
    rows.sort(function(a, b) {
      var aVal, bVal;
      
      switch(column) {
        case "number":
          aVal = parseInt($(a).find("td:eq(1)").text());
          bVal = parseInt($(b).find("td:eq(1)").text());
          break;
        case "name":
          aVal = $(a).find("td:eq(2)").text().toLowerCase();
          bVal = $(b).find("td:eq(2)").text().toLowerCase();
          break;
        case "email":
          aVal = $(a).find("td:eq(3)").text().toLowerCase();
          bVal = $(b).find("td:eq(3)").text().toLowerCase();
          break;
        case "gender":
          aVal = $(a).find("td:eq(4)").text();
          bVal = $(b).find("td:eq(4)").text();
          break;
        case "age":
          aVal = parseInt($(a).find("td:eq(5)").text());
          bVal = parseInt($(b).find("td:eq(5)").text());
          break;
        case "date":
          aVal = new Date($(a).find("td:eq(6)").text());
          bVal = new Date($(b).find("td:eq(6)").text());
          break;
        case "o":
          aVal = parseFloat($(a).find("td:eq(7)").text());
          bVal = parseFloat($(b).find("td:eq(7)").text());
          break;
        case "s":
          aVal = parseFloat($(a).find("td:eq(8)").text());
          bVal = parseFloat($(b).find("td:eq(8)").text());
          break;
        case "p":
          aVal = parseFloat($(a).find("td:eq(9)").text());
          bVal = parseFloat($(b).find("td:eq(9)").text());
          break;
        case "t":
          aVal = parseFloat($(a).find("td:eq(10)").text());
          bVal = parseFloat($(b).find("td:eq(10)").text());
          break;
        case "skin-type":
          aVal = $(a).find("td:eq(11)").text().split(" ")[0];
          bVal = $(b).find("td:eq(11)").text().split(" ")[0];
          break;
        case "remark":
          aVal = $(a).find("td:eq(12)").text().trim() === "✓" ? 1 : 0;
          bVal = $(b).find("td:eq(12)").text().trim() === "✓" ? 1 : 0;
          break;
        default:
          return 0;
      }
      
      if(direction === "asc") {
        return aVal > bVal ? 1 : -1;
      } else {
        return aVal < bVal ? 1 : -1;
      }
    });
    
    // 重新插入排序後的行
    $tbody.empty();
    $.each(rows, function(index, row) {
      $tbody.append(row);
    });
    
    // 更新編號
    updateRowNumbers();
  }
  
  // 備註快取
  var remarkCache = {};
  
  // 獲取備註文字函數
  function getRemarkText(rowId) {
    if(remarkCache[rowId] !== undefined) {
      return remarkCache[rowId];
    }
    
    // 如果快取中沒有，返回空字串（避免阻塞搜索）
    return "";
  }
  
  // 預載入所有備註內容
  function preloadRemarks() {
    var ids = [];
    $("table tbody tr").each(function(){
      var rowId = $(this).find("td:eq(0) input").val();
      ids.push(rowId);
    });
    
    if(ids.length > 0) {
      $.post(ajaxurl, {
        action: "skin_quiz_get_remarks_batch",
        ids: ids
      }, function(response){
        if(response.success) {
          remarkCache = response.data;
        }
      });
    }
  }
  
  // 更新編號函數
  function updateRowNumbers() {
    var visibleRows = $("table tbody tr:visible");
    visibleRows.each(function(index){
      $(this).find("td:eq(1)").text(index + 1);
    });
  }
});
</script>';
        echo '</div></div>';
        echo '<style>.skin-quiz-type-tooltip[data-tooltip]{position:relative;cursor:pointer;}
.skin-quiz-type-tooltip[data-tooltip]:hover:after{content:attr(data-tooltip);position:absolute;left:50%;top:120%;transform:translateX(-50%);background:#222;color:#fff;padding:4px 10px;border-radius:4px;white-space:nowrap;font-size:13px;z-index:99;box-shadow:0 2px 8px rgba(0,0,0,0.15);transition-delay:0s;}</style>';
    }

    
    // 獲取詳細膚質描述
    private function get_detailed_skin_description($o_score, $s_score, $p_score, $t_score) {
        $descriptions = [];
        
        // O/D 描述
        if ($o_score >= 34) {
            $descriptions[] = "非常油性";
        } elseif ($o_score >= 27) {
            $descriptions[] = "輕微油性";
        } elseif ($o_score >= 17) {
            $descriptions[] = "輕微乾性";
        } else {
            $descriptions[] = "非常乾性";
        }
        
        // S/R 描述
        if ($s_score >= 34) {
            $descriptions[] = "非常敏感";
        } elseif ($s_score >= 30) {
            $descriptions[] = "輕微敏感";
        } elseif ($s_score >= 25) {
            $descriptions[] = "輕微耐受";
        } else {
            $descriptions[] = "非常耐受";
        }
        
        // P/N 描述
        if ($p_score > 30) {
            $descriptions[] = "色素沉著";
        } else {
            $descriptions[] = "非色素沉著";
        }
        
        // T/W 描述
        if ($t_score > 40) {
            $descriptions[] = "鬆弛型";
        } else {
            $descriptions[] = "緊緻型";
        }
        
        return implode("、", $descriptions);
    }
    
    // 新增膚質類型建議方法
    private function get_skin_type_advice($type) {
        $advice_map = [
            'OSPT' => '油性敏感色素緊緻：控油+舒緩+美白+抗老',
            'OSPW' => '油性敏感色素鬆弛：控油+舒緩+美白+緊緻',
            'OSNT' => '油性敏感非色素緊緻：控油+舒緩+抗老',
            'OSNW' => '油性敏感非色素鬆弛：控油+舒緩+緊緻',
            'ORPT' => '油性耐受色素緊緻：控油+美白+抗老',
            'ORPW' => '油性耐受色素鬆弛：控油+美白+緊緻',
            'ORNT' => '油性耐受非色素緊緻：控油+抗老',
            'ORNW' => '油性耐受非色素鬆弛：控油+緊緻',
            'DSPT' => '乾性敏感色素緊緻：保濕+舒緩+美白+抗老',
            'DSPW' => '乾性敏感色素鬆弛：保濕+舒緩+美白+緊緻',
            'DSNT' => '乾性敏感非色素緊緻：保濕+舒緩+抗老',
            'DSNW' => '乾性敏感非色素鬆弛：保濕+舒緩+緊緻',
            'DRPT' => '乾性耐受色素緊緻：保濕+美白+抗老',
            'DRPW' => '乾性耐受色素鬆弛：保濕+美白+緊緻',
            'DRNT' => '乾性耐受非色素緊緻：保濕+抗老',
            'DRNW' => '乾性耐受非色素鬆弛：保濕+緊緻'
        ];
        
        return $advice_map[$type] ?? '一般保養建議';
    }
    
    private function get_comprehensive_skin_analysis($type, $o, $s, $p, $t, $o_detail_type, $s_detail_type, $p_detail_type, $t_detail_type) {
        $analysis = '';
        
        // 根據膚質型號和分數提供詳細分析
        switch($type) {
            case 'OSPT':
                $analysis = '<strong>🔍 膚質特徵分析：</strong><br>';
                $analysis .= '您的膚質屬於 <strong>油性敏感型</strong>，具有以下特點：<br>';
                $analysis .= '• <strong>油脂分泌：</strong> 分數 '.$o.'/44，屬於輕微油性，皮膚會產生適量的皮脂維持屏障功能<br>';
                $analysis .= '• <strong>敏感程度：</strong> 分數 '.$s.'/77，屬於輕微敏感，皮膚容易受到刺激而發炎<br>';
                $analysis .= '• <strong>色素沉著：</strong> 分數 '.$p.'/45，屬於色素沉著型，容易產生色斑和膚色不均<br>';
                $analysis .= '• <strong>緊緻程度：</strong> 分數 '.$t.'/85，屬於鬆弛型，皮膚較薄且易長皺紋<br><br>';
                
                $analysis .= '<strong>💡 綜合護理建議：</strong><br>';
                $analysis .= '1. <strong>清潔：</strong> 使用溫和的氨基酸潔面產品，避免過度清潔造成刺激<br>';
                $analysis .= '2. <strong>控油：</strong> 選擇輕盈的控油產品，如含有水楊酸或茶樹精油的產品<br>';
                $analysis .= '3. <strong>抗炎：</strong> 使用含有積雪草、洋甘菊等抗炎成分的修復霜<br>';
                $analysis .= '4. <strong>美白：</strong> 注重防曬，使用維生素C、377等亮白成分<br>';
                $analysis .= '5. <strong>抗老：</strong> 使用類維生素A、咖啡因等抗老成分，但需逐步建立耐受性<br>';
                $analysis .= '6. <strong>保濕：</strong> 選擇輕盈的保濕產品，避免過度滋潤<br><br>';
                
                $analysis .= '<strong>⚠️ 注意事項：</strong><br>';
                $analysis .= '• 避免使用含有酒精、香料等刺激性成分的產品<br>';
                $analysis .= '• 嚴格防曬，避免紫外線加重色素沉著<br>';
                $analysis .= '• 新產品使用前先進行皮膚測試<br>';
                $analysis .= '• 建議每週進行1-2次溫和去角質';
                break;
                
            case 'OSPW':
                $analysis = '<strong>🔍 膚質特徵分析：</strong><br>';
                $analysis .= '您的膚質屬於 <strong>油性敏感鬆弛型</strong>，具有以下特點：<br>';
                $analysis .= '• <strong>油脂分泌：</strong> 分數 '.$o.'/44，屬於輕微油性，皮膚會產生適量的皮脂<br>';
                $analysis .= '• <strong>敏感程度：</strong> 分數 '.$s.'/77，屬於輕微敏感，皮膚容易受到刺激<br>';
                $analysis .= '• <strong>色素沉著：</strong> 分數 '.$p.'/45，屬於色素沉著型，容易產生色斑<br>';
                $analysis .= '• <strong>緊緻程度：</strong> 分數 '.$t.'/85，屬於鬆弛型，皮膚較薄且易長皺紋<br><br>';
                
                $analysis .= '<strong>💡 綜合護理建議：</strong><br>';
                $analysis .= '1. <strong>清潔：</strong> 使用溫和的氨基酸潔面產品<br>';
                $analysis .= '2. <strong>控油：</strong> 選擇含有水楊酸、茶樹精油的控油產品<br>';
                $analysis .= '3. <strong>抗炎：</strong> 使用含有積雪草、洋甘菊的抗炎修復霜<br>';
                $analysis .= '4. <strong>美白：</strong> 注重防曬，使用維生素C、377等亮白成分<br>';
                $analysis .= '5. <strong>抗老：</strong> 使用類維生素A、咖啡因、胜肽等抗老成分<br>';
                $analysis .= '6. <strong>保濕：</strong> 選擇輕盈的保濕產品<br><br>';
                
                $analysis .= '<strong>⚠️ 注意事項：</strong><br>';
                $analysis .= '• 避免刺激性成分，新產品需逐步建立耐受性<br>';
                $analysis .= '• 嚴格防曬，避免紫外線傷害<br>';
                $analysis .= '• 建議每週進行1次溫和去角質<br>';
                $analysis .= '• 可考慮使用含有外泌體等高端抗老成分';
                break;
                
            case 'OSNT':
                $analysis = '<strong>🔍 膚質特徵分析：</strong><br>';
                $analysis .= '您的膚質屬於 <strong>油性敏感緊緻型</strong>，具有以下特點：<br>';
                $analysis .= '• <strong>油脂分泌：</strong> 分數 '.$o.'/44，屬於輕微油性，皮膚會產生適量的皮脂<br>';
                $analysis .= '• <strong>敏感程度：</strong> 分數 '.$s.'/77，屬於輕微敏感，皮膚容易受到刺激<br>';
                $analysis .= '• <strong>色素沉著：</strong> 分數 '.$p.'/45，屬於非色素沉著型，膚色較為均勻<br>';
                $analysis .= '• <strong>緊緻程度：</strong> 分數 '.$t.'/85，屬於緊緻型，皮膚彈性較好<br><br>';
                
                $analysis .= '<strong>💡 綜合護理建議：</strong><br>';
                $analysis .= '1. <strong>清潔：</strong> 使用溫和的氨基酸潔面產品<br>';
                $analysis .= '2. <strong>控油：</strong> 選擇含有水楊酸、茶樹精油的控油產品<br>';
                $analysis .= '3. <strong>抗炎：</strong> 使用含有積雪草、洋甘菊的抗炎修復霜<br>';
                $analysis .= '4. <strong>保濕：</strong> 選擇輕盈的保濕產品<br>';
                $analysis .= '5. <strong>防護：</strong> 仍需注重防曬，維持皮膚健康<br><br>';
                
                $analysis .= '<strong>⚠️ 注意事項：</strong><br>';
                $analysis .= '• 避免刺激性成分，新產品需逐步建立耐受性<br>';
                $analysis .= '• 維持良好的生活習慣，保持皮膚緊緻<br>';
                $analysis .= '• 建議每週進行1次溫和去角質';
                break;
                
            case 'OSNW':
                $analysis = '<strong>🔍 膚質特徵分析：</strong><br>';
                $analysis .= '您的膚質屬於 <strong>油性敏感鬆弛型</strong>，具有以下特點：<br>';
                $analysis .= '• <strong>油脂分泌：</strong> 分數 '.$o.'/44，屬於輕微油性，皮膚會產生適量的皮脂<br>';
                $analysis .= '• <strong>敏感程度：</strong> 分數 '.$s.'/77，屬於輕微敏感，皮膚容易受到刺激<br>';
                $analysis .= '• <strong>色素沉著：</strong> 分數 '.$p.'/45，屬於非色素沉著型，膚色較為均勻<br>';
                $analysis .= '• <strong>緊緻程度：</strong> 分數 '.$t.'/85，屬於鬆弛型，皮膚較薄且易長皺紋<br><br>';
                
                $analysis .= '<strong>💡 綜合護理建議：</strong><br>';
                $analysis .= '1. <strong>清潔：</strong> 使用溫和的氨基酸潔面產品<br>';
                $analysis .= '2. <strong>控油：</strong> 選擇含有水楊酸、茶樹精油的控油產品<br>';
                $analysis .= '3. <strong>抗炎：</strong> 使用含有積雪草、洋甘菊的抗炎修復霜<br>';
                $analysis .= '4. <strong>抗老：</strong> 使用類維生素A、咖啡因、胜肽等抗老成分<br>';
                $analysis .= '5. <strong>保濕：</strong> 選擇輕盈的保濕產品<br><br>';
                
                $analysis .= '<strong>⚠️ 注意事項：</strong><br>';
                $analysis .= '• 避免刺激性成分，新產品需逐步建立耐受性<br>';
                $analysis .= '• 注重防曬，避免紫外線加速老化<br>';
                $analysis .= '• 建議每週進行1次溫和去角質<br>';
                $analysis .= '• 可考慮使用含有外泌體等高端抗老成分';
                break;
                
            case 'ORPT':
                $analysis = '<strong>🔍 膚質特徵分析：</strong><br>';
                $analysis .= '您的膚質屬於 <strong>油性耐受色素緊緻型</strong>，具有以下特點：<br>';
                $analysis .= '• <strong>油脂分泌：</strong> 分數 '.$o.'/44，屬於輕微油性，皮膚會產生適量的皮脂<br>';
                $analysis .= '• <strong>敏感程度：</strong> 分數 '.$s.'/77，屬於輕微耐受，皮膚較為穩定<br>';
                $analysis .= '• <strong>色素沉著：</strong> 分數 '.$p.'/45，屬於色素沉著型，容易產生色斑和膚色不均<br>';
                $analysis .= '• <strong>緊緻程度：</strong> 分數 '.$t.'/85，屬於鬆弛型，皮膚較薄且易長皺紋<br><br>';
                
                $analysis .= '<strong>💡 綜合護理建議：</strong><br>';
                $analysis .= '1. <strong>清潔：</strong> 可以使用較強的潔面產品，如含有水楊酸的潔面<br>';
                $analysis .= '2. <strong>控油：</strong> 選擇含有水楊酸、茶樹精油、維生素B3的控油產品<br>';
                $analysis .= '3. <strong>美白：</strong> 注重防曬，使用維生素C、377、熊果素等亮白成分<br>';
                $analysis .= '4. <strong>抗老：</strong> 使用類維生素A、咖啡因、胜肽等抗老成分<br>';
                $analysis .= '5. <strong>保濕：</strong> 選擇輕盈的保濕產品<br><br>';
                
                $analysis .= '<strong>⚠️ 注意事項：</strong><br>';
                $analysis .= '• 可以接受較強的護理成分，但仍需逐步建立耐受性<br>';
                $analysis .= '• 嚴格防曬，避免紫外線加重色素沉著<br>';
                $analysis .= '• 建議每週進行2-3次去角質<br>';
                $analysis .= '• 可考慮使用含有果酸、維生素A等強效成分';
                break;
                
            case 'ORPW':
                $analysis = '<strong>🔍 膚質特徵分析：</strong><br>';
                $analysis .= '您的膚質屬於 <strong>油性耐受色素鬆弛型</strong>，具有以下特點：<br>';
                $analysis .= '• <strong>油脂分泌：</strong> 分數 '.$o.'/44，屬於輕微油性，皮膚會產生適量的皮脂<br>';
                $analysis .= '• <strong>敏感程度：</strong> 分數 '.$s.'/77，屬於輕微耐受，皮膚較為穩定<br>';
                $analysis .= '• <strong>色素沉著：</strong> 分數 '.$p.'/45，屬於色素沉著型，容易產生色斑<br>';
                $analysis .= '• <strong>緊緻程度：</strong> 分數 '.$t.'/85，屬於鬆弛型，皮膚較薄且易長皺紋<br><br>';
                
                $analysis .= '<strong>💡 綜合護理建議：</strong><br>';
                $analysis .= '1. <strong>清潔：</strong> 可以使用較強的潔面產品<br>';
                $analysis .= '2. <strong>控油：</strong> 選擇含有水楊酸、茶樹精油、維生素B3的控油產品<br>';
                $analysis .= '3. <strong>美白：</strong> 注重防曬，使用維生素C、377、熊果素等亮白成分<br>';
                $analysis .= '4. <strong>抗老：</strong> 使用類維生素A、咖啡因、胜肽、外泌體等抗老成分<br>';
                $analysis .= '5. <strong>保濕：</strong> 選擇輕盈的保濕產品<br><br>';
                
                $analysis .= '<strong>⚠️ 注意事項：</strong><br>';
                $analysis .= '• 可以接受較強的護理成分，但仍需逐步建立耐受性<br>';
                $analysis .= '• 嚴格防曬，避免紫外線傷害<br>';
                $analysis .= '• 建議每週進行2-3次去角質<br>';
                $analysis .= '• 可考慮使用含有果酸、維生素A、胜肽等高端成分';
                break;
                
            case 'ORNT':
                $analysis = '<strong>🔍 膚質特徵分析：</strong><br>';
                $analysis .= '您的膚質屬於 <strong>油性耐受非色素緊緻型</strong>，具有以下特點：<br>';
                $analysis .= '• <strong>油脂分泌：</strong> 分數 '.$o.'/44，屬於輕微油性，皮膚會產生適量的皮脂<br>';
                $analysis .= '• <strong>敏感程度：</strong> 分數 '.$s.'/77，屬於輕微耐受，皮膚較為穩定<br>';
                $analysis .= '• <strong>色素沉著：</strong> 分數 '.$p.'/45，屬於非色素沉著型，膚色較為均勻<br>';
                $analysis .= '• <strong>緊緻程度：</strong> 分數 '.$t.'/85，屬於緊緻型，皮膚彈性較好<br><br>';
                
                $analysis .= '<strong>💡 綜合護理建議：</strong><br>';
                $analysis .= '1. <strong>清潔：</strong> 可以使用較強的潔面產品<br>';
                $analysis .= '2. <strong>控油：</strong> 選擇含有水楊酸、茶樹精油、維生素B3的控油產品<br>';
                $analysis .= '3. <strong>保濕：</strong> 選擇輕盈的保濕產品<br>';
                $analysis .= '4. <strong>防護：</strong> 仍需注重防曬，維持皮膚健康<br>';
                $analysis .= '5. <strong>維持：</strong> 保持良好生活習慣，維持皮膚緊緻<br><br>';
                
                $analysis .= '<strong>⚠️ 注意事項：</strong><br>';
                $analysis .= '• 可以接受較強的護理成分<br>';
                $analysis .= '• 維持良好的生活習慣，保持皮膚緊緻<br>';
                $analysis .= '• 建議每週進行2-3次去角質<br>';
                $analysis .= '• 可考慮使用含有果酸等控油成分';
                break;
                
            case 'ORNW':
                $analysis = '<strong>🔍 膚質特徵分析：</strong><br>';
                $analysis .= '您的膚質屬於 <strong>油性耐受非色素鬆弛型</strong>，具有以下特點：<br>';
                $analysis .= '• <strong>油脂分泌：</strong> 分數 '.$o.'/44，屬於輕微油性，皮膚會產生適量的皮脂<br>';
                $analysis .= '• <strong>敏感程度：</strong> 分數 '.$s.'/77，屬於輕微耐受，皮膚較為穩定<br>';
                $analysis .= '• <strong>色素沉著：</strong> 分數 '.$p.'/45，屬於非色素沉著型，膚色較為均勻<br>';
                $analysis .= '• <strong>緊緻程度：</strong> 分數 '.$t.'/85，屬於鬆弛型，皮膚較薄且易長皺紋<br><br>';
                
                $analysis .= '<strong>💡 綜合護理建議：</strong><br>';
                $analysis .= '1. <strong>清潔：</strong> 可以使用較強的潔面產品<br>';
                $analysis .= '2. <strong>控油：</strong> 選擇含有水楊酸、茶樹精油、維生素B3的控油產品<br>';
                $analysis .= '3. <strong>抗老：</strong> 使用類維生素A、咖啡因、胜肽、外泌體等抗老成分<br>';
                $analysis .= '4. <strong>保濕：</strong> 選擇輕盈的保濕產品<br>';
                $analysis .= '5. <strong>防護：</strong> 注重防曬，避免紫外線加速老化<br><br>';
                
                $analysis .= '<strong>⚠️ 注意事項：</strong><br>';
                $analysis .= '• 可以接受較強的護理成分<br>';
                $analysis .= '• 注重防曬，避免紫外線加速老化<br>';
                $analysis .= '• 建議每週進行2-3次去角質<br>';
                $analysis .= '• 可考慮使用含有果酸、維生素A、胜肽等高端抗老成分';
                break;
                
            case 'DSPT':
                $analysis = '<strong>🔍 膚質特徵分析：</strong><br>';
                $analysis .= '您的膚質屬於 <strong>乾性敏感色素緊緻型</strong>，具有以下特點：<br>';
                $analysis .= '• <strong>油脂分泌：</strong> 分數 '.$o.'/44，屬於輕微乾性，皮膚屏障功能稍弱<br>';
                $analysis .= '• <strong>敏感程度：</strong> 分數 '.$s.'/77，屬於輕微敏感，皮膚容易受到刺激<br>';
                $analysis .= '• <strong>色素沉著：</strong> 分數 '.$p.'/45，屬於色素沉著型，容易產生色斑和膚色不均<br>';
                $analysis .= '• <strong>緊緻程度：</strong> 分數 '.$t.'/85，屬於鬆弛型，皮膚較薄且易長皺紋<br><br>';
                
                $analysis .= '<strong>💡 綜合護理建議：</strong><br>';
                $analysis .= '1. <strong>清潔：</strong> 使用溫和的氨基酸潔面產品，避免過度清潔<br>';
                $analysis .= '2. <strong>保濕：</strong> 使用含有神經醯胺、乳木果油的修復霜<br>';
                $analysis .= '3. <strong>抗炎：</strong> 使用含有積雪草、洋甘菊的抗炎修復霜<br>';
                $analysis .= '4. <strong>美白：</strong> 注重防曬，使用維生素C、377等亮白成分<br>';
                $analysis .= '5. <strong>抗老：</strong> 使用類維生素A、咖啡因等抗老成分，但需逐步建立耐受性<br><br>';
                
                $analysis .= '<strong>⚠️ 注意事項：</strong><br>';
                $analysis .= '• 避免使用含有酒精、香料等刺激性成分的產品<br>';
                $analysis .= '• 嚴格防曬，避免紫外線加重色素沉著<br>';
                $analysis .= '• 新產品使用前先進行皮膚測試<br>';
                $analysis .= '• 建議每週進行1次溫和去角質';
                break;
                
            case 'DSPW':
                $analysis = '<strong>🔍 膚質特徵分析：</strong><br>';
                $analysis .= '您的膚質屬於 <strong>乾性敏感色素鬆弛型</strong>，具有以下特點：<br>';
                $analysis .= '• <strong>油脂分泌：</strong> 分數 '.$o.'/44，屬於輕微乾性，皮膚屏障功能稍弱<br>';
                $analysis .= '• <strong>敏感程度：</strong> 分數 '.$s.'/77，屬於輕微敏感，皮膚容易受到刺激<br>';
                $analysis .= '• <strong>色素沉著：</strong> 分數 '.$p.'/45，屬於色素沉著型，容易產生色斑<br>';
                $analysis .= '• <strong>緊緻程度：</strong> 分數 '.$t.'/85，屬於鬆弛型，皮膚較薄且易長皺紋<br><br>';
                
                $analysis .= '<strong>💡 綜合護理建議：</strong><br>';
                $analysis .= '1. <strong>清潔：</strong> 使用溫和的氨基酸潔面產品，避免過度清潔<br>';
                $analysis .= '2. <strong>保濕：</strong> 使用含有神經醯胺、乳木果油的修復霜<br>';
                $analysis .= '3. <strong>抗炎：</strong> 使用含有積雪草、洋甘菊的抗炎修復霜<br>';
                $analysis .= '4. <strong>美白：</strong> 注重防曬，使用維生素C、377等亮白成分<br>';
                $analysis .= '5. <strong>抗老：</strong> 使用類維生素A、咖啡因、胜肽等抗老成分<br><br>';
                
                $analysis .= '<strong>⚠️ 注意事項：</strong><br>';
                $analysis .= '• 避免刺激性成分，新產品需逐步建立耐受性<br>';
                $analysis .= '• 嚴格防曬，避免紫外線傷害<br>';
                $analysis .= '• 建議每週進行1次溫和去角質<br>';
                $analysis .= '• 可考慮使用含有外泌體等高端抗老成分';
                break;
                
            case 'DSNT':
                $analysis = '<strong>🔍 膚質特徵分析：</strong><br>';
                $analysis .= '您的膚質屬於 <strong>乾性敏感非色素緊緻型</strong>，具有以下特點：<br>';
                $analysis .= '• <strong>油脂分泌：</strong> 分數 '.$o.'/44，屬於輕微乾性，皮膚屏障功能稍弱<br>';
                $analysis .= '• <strong>敏感程度：</strong> 分數 '.$s.'/77，屬於輕微敏感，皮膚容易受到刺激<br>';
                $analysis .= '• <strong>色素沉著：</strong> 分數 '.$p.'/45，屬於非色素沉著型，膚色較為均勻<br>';
                $analysis .= '• <strong>緊緻程度：</strong> 分數 '.$t.'/85，屬於緊緻型，皮膚彈性較好<br><br>';
                
                $analysis .= '<strong>💡 綜合護理建議：</strong><br>';
                $analysis .= '1. <strong>清潔：</strong> 使用溫和的氨基酸潔面產品，避免過度清潔<br>';
                $analysis .= '2. <strong>保濕：</strong> 使用含有神經醯胺、乳木果油的修復霜<br>';
                $analysis .= '3. <strong>抗炎：</strong> 使用含有積雪草、洋甘菊的抗炎修復霜<br>';
                $analysis .= '4. <strong>防護：</strong> 仍需注重防曬，維持皮膚健康<br>';
                $analysis .= '5. <strong>維持：</strong> 保持良好生活習慣，維持皮膚緊緻<br><br>';
                
                $analysis .= '<strong>⚠️ 注意事項：</strong><br>';
                $analysis .= '• 避免刺激性成分，新產品需逐步建立耐受性<br>';
                $analysis .= '• 維持良好的生活習慣，保持皮膚緊緻<br>';
                $analysis .= '• 建議每週進行1次溫和去角質<br>';
                $analysis .= '• 注重保濕和修復，避免皮膚屏障受損';
                break;
                
            case 'DSNW':
                $analysis = '<strong>🔍 膚質特徵分析：</strong><br>';
                $analysis .= '您的膚質屬於 <strong>乾性敏感非色素鬆弛型</strong>，具有以下特點：<br>';
                $analysis .= '• <strong>油脂分泌：</strong> 分數 '.$o.'/44，屬於輕微乾性，皮膚屏障功能稍弱<br>';
                $analysis .= '• <strong>敏感程度：</strong> 分數 '.$s.'/77，屬於輕微敏感，皮膚容易受到刺激<br>';
                $analysis .= '• <strong>色素沉著：</strong> 分數 '.$p.'/45，屬於非色素沉著型，膚色較為均勻<br>';
                $analysis .= '• <strong>緊緻程度：</strong> 分數 '.$t.'/85，屬於鬆弛型，皮膚較薄且易長皺紋<br><br>';
                
                $analysis .= '<strong>💡 綜合護理建議：</strong><br>';
                $analysis .= '1. <strong>清潔：</strong> 使用溫和的氨基酸潔面產品，避免過度清潔<br>';
                $analysis .= '2. <strong>保濕：</strong> 使用含有神經醯胺、乳木果油的修復霜<br>';
                $analysis .= '3. <strong>抗炎：</strong> 使用含有積雪草、洋甘菊的抗炎修復霜<br>';
                $analysis .= '4. <strong>抗老：</strong> 使用類維生素A、咖啡因、胜肽等抗老成分<br>';
                $analysis .= '5. <strong>防護：</strong> 注重防曬，避免紫外線加速老化<br><br>';
                
                $analysis .= '<strong>⚠️ 注意事項：</strong><br>';
                $analysis .= '• 避免刺激性成分，新產品需逐步建立耐受性<br>';
                $analysis .= '• 注重防曬，避免紫外線加速老化<br>';
                $analysis .= '• 建議每週進行1次溫和去角質<br>';
                $analysis .= '• 可考慮使用含有外泌體等高端抗老成分';
                break;
                
            case 'DRPT':
                $analysis = '<strong>🔍 膚質特徵分析：</strong><br>';
                $analysis .= '您的膚質屬於 <strong>乾性耐受色素緊緻型</strong>，具有以下特點：<br>';
                $analysis .= '• <strong>油脂分泌：</strong> 分數 '.$o.'/44，屬於輕微乾性，皮膚屏障功能稍弱<br>';
                $analysis .= '• <strong>敏感程度：</strong> 分數 '.$s.'/77，屬於輕微耐受，皮膚較為穩定<br>';
                $analysis .= '• <strong>色素沉著：</strong> 分數 '.$p.'/45，屬於色素沉著型，容易產生色斑和膚色不均<br>';
                $analysis .= '• <strong>緊緻程度：</strong> 分數 '.$t.'/85，屬於鬆弛型，皮膚較薄且易長皺紋<br><br>';
                
                $analysis .= '<strong>💡 綜合護理建議：</strong><br>';
                $analysis .= '1. <strong>清潔：</strong> 可以使用較強的潔面產品，但避免過度清潔<br>';
                $analysis .= '2. <strong>保濕：</strong> 使用含有神經醯胺、乳木果油、透明質酸的修復霜<br>';
                $analysis .= '3. <strong>美白：</strong> 注重防曬，使用維生素C、377、熊果素等亮白成分<br>';
                $analysis .= '4. <strong>抗老：</strong> 使用類維生素A、咖啡因、胜肽等抗老成分<br>';
                $analysis .= '5. <strong>修復：</strong> 使用含有泛醇、煙醯胺等修復成分<br><br>';
                
                $analysis .= '<strong>⚠️ 注意事項：</strong><br>';
                $analysis .= '• 可以接受較強的護理成分，但仍需逐步建立耐受性<br>';
                $analysis .= '• 嚴格防曬，避免紫外線加重色素沉著<br>';
                $analysis .= '• 建議每週進行1-2次去角質<br>';
                $analysis .= '• 可考慮使用含有果酸、維生素A等強效成分';
                break;
                
            case 'DRPW':
                $analysis = '<strong>🔍 膚質特徵分析：</strong><br>';
                $analysis .= '您的膚質屬於 <strong>乾性耐受色素鬆弛型</strong>，具有以下特點：<br>';
                $analysis .= '• <strong>油脂分泌：</strong> 分數 '.$o.'/44，屬於輕微乾性，皮膚屏障功能稍弱<br>';
                $analysis .= '• <strong>敏感程度：</strong> 分數 '.$s.'/77，屬於輕微耐受，皮膚較為穩定<br>';
                $analysis .= '• <strong>色素沉著：</strong> 分數 '.$p.'/45，屬於色素沉著型，容易產生色斑<br>';
                $analysis .= '• <strong>緊緻程度：</strong> 分數 '.$t.'/85，屬於鬆弛型，皮膚較薄且易長皺紋<br><br>';
                
                $analysis .= '<strong>💡 綜合護理建議：</strong><br>';
                $analysis .= '1. <strong>清潔：</strong> 可以使用較強的潔面產品，但避免過度清潔<br>';
                $analysis .= '2. <strong>保濕：</strong> 使用含有神經醯胺、乳木果油、透明質酸的修復霜<br>';
                $analysis .= '3. <strong>美白：</strong> 注重防曬，使用維生素C、377、熊果素等亮白成分<br>';
                $analysis .= '4. <strong>抗老：</strong> 使用類維生素A、咖啡因、胜肽、外泌體等抗老成分<br>';
                $analysis .= '5. <strong>修復：</strong> 使用含有泛醇、煙醯胺等修復成分<br><br>';
                
                $analysis .= '<strong>⚠️ 注意事項：</strong><br>';
                $analysis .= '• 可以接受較強的護理成分，但仍需逐步建立耐受性<br>';
                $analysis .= '• 嚴格防曬，避免紫外線傷害<br>';
                $analysis .= '• 建議每週進行1-2次去角質<br>';
                $analysis .= '• 可考慮使用含有果酸、維生素A、胜肽等高端成分';
                break;
                
            case 'DRNT':
                $analysis = '<strong>🔍 膚質特徵分析：</strong><br>';
                $analysis .= '您的膚質屬於 <strong>乾性耐受非色素緊緻型</strong>，具有以下特點：<br>';
                $analysis .= '• <strong>油脂分泌：</strong> 分數 '.$o.'/44，屬於輕微乾性，皮膚屏障功能稍弱<br>';
                $analysis .= '• <strong>敏感程度：</strong> 分數 '.$s.'/77，屬於輕微耐受，皮膚較為穩定<br>';
                $analysis .= '• <strong>色素沉著：</strong> 分數 '.$p.'/45，屬於非色素沉著型，膚色較為均勻<br>';
                $analysis .= '• <strong>緊緻程度：</strong> 分數 '.$t.'/85，屬於緊緻型，皮膚彈性較好<br><br>';
                
                $analysis .= '<strong>💡 綜合護理建議：</strong><br>';
                $analysis .= '1. <strong>清潔：</strong> 可以使用較強的潔面產品，但避免過度清潔<br>';
                $analysis .= '2. <strong>保濕：</strong> 使用含有神經醯胺、乳木果油、透明質酸的修復霜<br>';
                $analysis .= '3. <strong>防護：</strong> 仍需注重防曬，維持皮膚健康<br>';
                $analysis .= '4. <strong>維持：</strong> 保持良好生活習慣，維持皮膚緊緻<br>';
                $analysis .= '5. <strong>修復：</strong> 使用含有泛醇、煙醯胺等修復成分<br><br>';
                
                $analysis .= '<strong>⚠️ 注意事項：</strong><br>';
                $analysis .= '• 可以接受較強的護理成分<br>';
                $analysis .= '• 維持良好的生活習慣，保持皮膚緊緻<br>';
                $analysis .= '• 建議每週進行1-2次去角質<br>';
                $analysis .= '• 注重保濕和修復，避免皮膚屏障受損';
                break;
                
            case 'DRNW':
                $analysis = '<strong>🔍 膚質特徵分析：</strong><br>';
                $analysis .= '您的膚質屬於 <strong>乾性耐受非色素鬆弛型</strong>，具有以下特點：<br>';
                $analysis .= '• <strong>油脂分泌：</strong> 分數 '.$o.'/44，屬於輕微乾性，皮膚屏障功能稍弱<br>';
                $analysis .= '• <strong>敏感程度：</strong> 分數 '.$s.'/77，屬於輕微耐受，皮膚較為穩定<br>';
                $analysis .= '• <strong>色素沉著：</strong> 分數 '.$p.'/45，屬於非色素沉著型，膚色較為均勻<br>';
                $analysis .= '• <strong>緊緻程度：</strong> 分數 '.$t.'/85，屬於鬆弛型，皮膚較薄且易長皺紋<br><br>';
                
                $analysis .= '<strong>💡 綜合護理建議：</strong><br>';
                $analysis .= '1. <strong>清潔：</strong> 可以使用較強的潔面產品，但避免過度清潔<br>';
                $analysis .= '2. <strong>保濕：</strong> 使用含有神經醯胺、乳木果油、透明質酸的修復霜<br>';
                $analysis .= '3. <strong>抗老：</strong> 使用類維生素A、咖啡因、胜肽、外泌體等抗老成分<br>';
                $analysis .= '4. <strong>防護：</strong> 注重防曬，避免紫外線加速老化<br>';
                $analysis .= '5. <strong>修復：</strong> 使用含有泛醇、煙醯胺等修復成分<br><br>';
                
                $analysis .= '<strong>⚠️ 注意事項：</strong><br>';
                $analysis .= '• 可以接受較強的護理成分<br>';
                $analysis .= '• 注重防曬，避免紫外線加速老化<br>';
                $analysis .= '• 建議每週進行1-2次去角質<br>';
                $analysis .= '• 可考慮使用含有果酸、維生素A、胜肽等高端抗老成分';
                break;
                
            default:
                // 其他膚質型號的通用分析
                $analysis = '<strong>🔍 膚質特徵分析：</strong><br>';
                $analysis .= '您的膚質型號為 <strong>'.esc_html($type).'</strong>，具有以下特點：<br>';
                $analysis .= '• <strong>油脂分泌：</strong> 分數 '.$o.'/44，屬於'.$this->get_oil_description($o_detail_type).'<br>';
                $analysis .= '• <strong>敏感程度：</strong> 分數 '.$s.'/77，屬於'.$this->get_sensitivity_description($s_detail_type).'<br>';
                $analysis .= '• <strong>色素沉著：</strong> 分數 '.$p.'/45，屬於'.($p_detail_type == 'P' ? '色素沉著型' : '非色素沉著型').'<br>';
                $analysis .= '• <strong>緊緻程度：</strong> 分數 '.$t.'/85，屬於'.($t_detail_type == 'W' ? '鬆弛型' : '緊緻型').'<br><br>';
                
                $analysis .= '<strong>💡 綜合護理建議：</strong><br>';
                $analysis .= $this->get_general_advice($o_detail_type, $s_detail_type, $p_detail_type, $t_detail_type);
                break;
        }
        
        return $analysis;
    }
    
    private function get_oil_description($o_detail_type) {
        switch($o_detail_type) {
            case 'VO': return '非常油性';
            case 'SO': return '輕微油性';
            case 'SD': return '輕微乾性';
            case 'VD': return '非常乾性';
            default: return '中性';
        }
    }
    
    private function get_sensitivity_description($s_detail_type) {
        switch($s_detail_type) {
            case 'VS': return '非常敏感';
            case 'SS': return '輕微敏感';
            case 'SR': return '輕微耐受';
            case 'VR': return '非常耐受';
            default: return '中性';
        }
    }
    
    private function get_general_advice($o_detail_type, $s_detail_type, $p_detail_type, $t_detail_type) {
        $advice = '';
        
        // 油脂建議
        if (in_array($o_detail_type, ['VO', 'SO'])) {
            $advice .= '1. <strong>控油：</strong> 選擇含有水楊酸、茶樹精油的控油產品<br>';
        } else {
            $advice .= '1. <strong>保濕：</strong> 使用修復霜和溫和保濕產品<br>';
        }
        
        // 敏感建議
        if (in_array($s_detail_type, ['VS', 'SS'])) {
            $advice .= '2. <strong>抗炎：</strong> 使用含有積雪草、洋甘菊的抗炎修復霜<br>';
        } else {
            $advice .= '2. <strong>穩定：</strong> 避免刺激性保養品<br>';
        }
        
        // 色素建議
        if ($p_detail_type == 'P') {
            $advice .= '3. <strong>美白：</strong> 注重防曬，使用維生素C、377等亮白成分<br>';
        } else {
            $advice .= '3. <strong>防護：</strong> 仍需注重防曬保護<br>';
        }
        
        // 緊緻建議
        if ($t_detail_type == 'W') {
            $advice .= '4. <strong>抗老：</strong> 使用類維生素A、咖啡因等抗老成分<br>';
        } else {
            $advice .= '4. <strong>維持：</strong> 保持良好生活習慣，維持皮膚緊緻<br>';
        }
        
        $advice .= '<br><strong>⚠️ 注意事項：</strong><br>';
        $advice .= '• 新產品使用前先進行皮膚測試<br>';
        $advice .= '• 嚴格防曬，避免紫外線傷害<br>';
        $advice .= '• 建議每週進行1-2次溫和去角質';
        
        return $advice;
    }

    // 初始化設定
    public function init_settings() {
        register_setting('skin_quiz_settings', 'skin_quiz_options');
    }

    // 儲存設定
    public function save_settings() {
        if (!current_user_can('manage_options')) {
            wp_die('權限不足');
        }

        $options = array(
            'enable_random_test' => isset($_POST['enable_random_test']) ? 1 : 0,
            'enable_random_questions' => isset($_POST['enable_random_questions']) ? 1 : 0,
            'enable_bulk_test' => isset($_POST['enable_bulk_test']) ? 1 : 0
        );

        update_option('skin_quiz_options', $options);
        wp_send_json_success('設定已儲存');
    }

    // 渲染設定頁面
    public function render_dashboard_page() {
        global $wpdb;
        $table = $wpdb->prefix . 'skin_quiz_results';
        
        // 獲取所有數據
        $results = $wpdb->get_results("SELECT * FROM $table ORDER BY created_at DESC");
        
        // 基礎統計
        $total_count = count($results);
        $male_count = 0;
        $female_count = 0;
        $age_sum = 0;
        $age_count = 0;
        $this_month_count = 0;
        $last_month_count = 0;
        
        // 膚質類型統計
        $skin_types = array();
        $age_groups = array('18-25' => 0, '26-35' => 0, '36-45' => 0, '46-55' => 0, '56+' => 0);
        $occupations = array();
        $locations = array();
        $income_levels = array();

        $skin_concerns = array();
        
        // 最新客戶（前5個）
        $latest_clients = array_slice($results, 0, 5);
        
        // 有備註的客戶
        $clients_with_remarks = array();
        
        foreach ($results as $r) {
            // 性別統計
            if ($r->gender == '男') $male_count++;
            if ($r->gender == '女') $female_count++;
            
            // 年齡統計
            if (!empty($r->age) && is_numeric($r->age)) {
                $age_sum += $r->age;
                $age_count++;
                
                // 年齡分組
                if ($r->age <= 25) $age_groups['18-25']++;
                elseif ($r->age <= 35) $age_groups['26-35']++;
                elseif ($r->age <= 45) $age_groups['36-45']++;
                elseif ($r->age <= 55) $age_groups['46-55']++;
                else $age_groups['56+']++;
            }
            
            // 膚質類型統計
            if (!empty($r->final_type)) {
                $skin_types[$r->final_type] = isset($skin_types[$r->final_type]) ? $skin_types[$r->final_type] + 1 : 1;
            }
            
            // 職業統計
            if (!empty($r->occupation)) {
                $occupations[$r->occupation] = isset($occupations[$r->occupation]) ? $occupations[$r->occupation] + 1 : 1;
            }
            
            // 地區統計
            if (!empty($r->location)) {
                $locations[$r->location] = isset($locations[$r->location]) ? $locations[$r->location] + 1 : 1;
            }
            
            // 收入水平統計
            if (!empty($r->income_level)) {
                $income_levels[$r->income_level] = isset($income_levels[$r->income_level]) ? $income_levels[$r->income_level] + 1 : 1;
            }
            

            
            // 皮膚問題統計
            if (!empty($r->skin_concerns)) {
                $concerns = json_decode($r->skin_concerns, true);
                if (is_array($concerns)) {
                    foreach ($concerns as $concern) {
                        $skin_concerns[$concern] = isset($skin_concerns[$concern]) ? $skin_concerns[$concern] + 1 : 1;
                    }
                }
            }
            
            // 本月和上月統計
            $created_date = date('Y-m', strtotime($r->created_at));
            if ($created_date == date('Y-m')) {
                $this_month_count++;
            } elseif ($created_date == date('Y-m', strtotime('-1 month'))) {
                $last_month_count++;
            }
            
            // 有備註的客戶
            if (!empty($r->remark)) {
                $clients_with_remarks[] = $r;
            }
        }
        
        // 計算平均年齡
        $average_age = $age_count > 0 ? round($age_sum / $age_count, 1) : 0;
        
        // 計算本月增長率
        $growth_rate = $last_month_count > 0 ? round((($this_month_count - $last_month_count) / $last_month_count) * 100, 1) : 0;
        
        // 膚質類型TOP5
        arsort($skin_types);
        $top_skin_types = array_slice($skin_types, 0, 5, true);
        
        // 職業TOP5
        arsort($occupations);
        $top_occupations = array_slice($occupations, 0, 5, true);
        
        // 皮膚問題TOP5
        arsort($skin_concerns);
        $top_skin_concerns = array_slice($skin_concerns, 0, 5, true);
        
        // 有備註的客戶（前5個）
        $clients_with_remarks = array_slice($clients_with_remarks, 0, 5);
        
        ?>
        <div class="skin-quiz-admin-wrap">
            <div class="wrap">
                <!-- 頂部導航欄 -->
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:2rem;padding:1.5rem;background:linear-gradient(135deg, #73B6E4 0%, #5A9BC8 100%);border-radius:16px;box-shadow:0 8px 32px rgba(115,182,228,0.3);">
                    <div style="display:flex;align-items:center;">
                        <h1 style="margin:0;font-size:28px;font-weight:700;color:white;">統計分析儀表板</h1>
                    </div>
                    <div style="display:flex;align-items:center;gap:1.5rem;">
                        <!-- 年份選擇器 -->
                        <div style="display:flex;align-items:center;gap:0.5rem;">
                            <label style="font-size:16px;color:white;font-weight:600;">年份：</label>
                            <select id="year-selector" style="padding:8px 12px;border:none;border-radius:8px;font-size:16px;background:rgba(255,255,255,0.95);color:#333;min-width:100px;font-weight:600;">
                                <?php
                                $current_year = date('Y');
                                for ($year = $current_year; $year >= $current_year - 5; $year--) {
                                    $selected = ($year == $current_year) ? 'selected' : '';
                                    echo "<option value='$year' $selected>$year 年</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <!-- 月份選擇器 -->
                        <div style="display:flex;align-items:center;gap:0.5rem;">
                            <label style="font-size:16px;color:white;font-weight:600;">月份：</label>
                            <select id="month-selector" style="padding:8px 12px;border:none;border-radius:8px;font-size:16px;background:rgba(255,255,255,0.95);color:#333;min-width:100px;font-weight:600;">
                                <?php
                                $current_month = date('Y-m');
                                for ($i = 0; $i < 12; $i++) {
                                    $date = date('Y-m', strtotime("-$i months"));
                                    $selected = ($date == $current_month) ? 'selected' : '';
                                    $display_date = date('m月', strtotime($date));
                                    echo "<option value='$date' $selected>$display_date</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </div>
                

                
                <!-- 核心指標卡片 -->
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1.5rem;margin-bottom:2rem;">
                    <!-- 總客戶數 -->
                    <div style="background:#ffffff;padding:2rem;border-radius:12px;border:1px solid #e0e0e0;box-shadow:0 4px 12px rgba(0,0,0,0.1);">
                        <div style="font-size:18px;color:#666;margin-bottom:0.5rem;font-weight:600;">總客戶數</div>
                        <div style="font-size:3rem;font-weight:700;color:#333;margin-bottom:0.5rem;" id="total-customers"><?php echo number_format($total_count); ?></div>
                        <div style="display:flex;align-items:center;gap:0.5rem;font-size:16px;color:#666;">
                            <span id="growth-arrow" style="color:<?php echo $growth_rate >= 0 ? '#10b981' : '#ef4444'; ?>;"><?php echo $growth_rate >= 0 ? '↗' : '↘'; ?></span>
                            <span id="growth-rate" style="color:<?php echo $growth_rate >= 0 ? '#10b981' : '#ef4444'; ?>;"><?php echo abs($growth_rate); ?>%</span>
                            <span>vs 上月</span>
                        </div>
                    </div>
                    
                    <!-- 本月新增 -->
                    <div style="background:#ffffff;padding:2rem;border-radius:12px;border:1px solid #e0e0e0;box-shadow:0 4px 12px rgba(0,0,0,0.1);">
                        <div style="font-size:18px;color:#666;margin-bottom:0.5rem;font-weight:600;">本月新增</div>
                        <div style="font-size:3rem;font-weight:700;color:#333;margin-bottom:0.5rem;" id="month-new"><?php echo number_format($this_month_count); ?></div>
                        <div style="font-size:16px;color:#666;">
                            平均每日 <?php echo $this_month_count > 0 ? round($this_month_count / date('d'), 1) : 0; ?> 人
                        </div>
                    </div>
                    
                    <!-- 平均年齡 -->
                    <div style="background:#ffffff;padding:2rem;border-radius:12px;border:1px solid #e0e0e0;box-shadow:0 4px 12px rgba(0,0,0,0.1);">
                        <div style="font-size:18px;color:#666;margin-bottom:0.5rem;font-weight:600;">平均年齡</div>
                        <div style="font-size:3rem;font-weight:700;color:#333;margin-bottom:0.5rem;" id="avg-age"><?php echo $average_age; ?></div>
                        <div style="font-size:16px;color:#666;">歲</div>
                    </div>
                    
                    <!-- 性別分布 -->
                    <div style="background:#ffffff;padding:2rem;border-radius:12px;border:1px solid #e0e0e0;box-shadow:0 4px 12px rgba(0,0,0,0.1);">
                        <div style="font-size:18px;color:#666;margin-bottom:0.5rem;font-weight:600;">性別分布</div>
                        <div style="font-size:3rem;font-weight:700;color:#333;margin-bottom:0.5rem;" id="gender-ratio"><?php echo $female_count; ?>:<?php echo $male_count; ?></div>
                        <div style="font-size:16px;color:#666;">女:男</div>
                    </div>
                </div>
                
                <!-- 圖表分析區塊 -->
                <div style="display:grid;grid-template-columns:2fr 1fr;gap:2rem;margin-bottom:2rem;">
                    <!-- 膚質分型分布圖 -->
                    <div style="background:linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);padding:2rem;border-radius:20px;border:2px solid #73B6E4;box-shadow:0 8px 32px rgba(115,182,228,0.15);">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;">
                            <h3 style="font-size:20px;font-weight:800;color:#73B6E4;margin:0;display:flex;align-items:center;gap:0.8rem;">
                                <span style="font-size:24px;">📊</span>
                                膚質分型分布分析
                            </h3>
                            <div style="display:flex;gap:0.5rem;">
                                <button class="chart-switch-btn active" data-chart="skin-type" style="padding:8px 16px;border:2px solid #73B6E4;border-radius:8px;background:#73B6E4;color:white;font-size:16px;font-weight:600;cursor:pointer;transition:all 0.3s ease;">膚質分布</button>
                                <button class="chart-switch-btn" data-chart="gender" style="padding:8px 16px;border:2px solid #e0e0e0;border-radius:8px;background:#ffffff;color:#333;font-size:16px;font-weight:600;cursor:pointer;transition:all 0.3s ease;">性別分布</button>
                                <button class="chart-switch-btn" data-chart="occupation" style="padding:8px 16px;border:2px solid #e0e0e0;border-radius:8px;background:#ffffff;color:#333;font-size:16px;font-weight:600;cursor:pointer;transition:all 0.3s ease;">職業分布</button>
                            </div>
                        </div>
                        <div style="height:350px;position:relative;">
                            <canvas id="mainChart"></canvas>
                        </div>
                        <div style="margin-top:1rem;display:flex;justify-content:center;gap:1rem;">
                            <div style="display:flex;align-items:center;gap:0.8rem;padding:0.8rem 1.5rem;background:#73B6E4;border-radius:12px;color:white;">
                                <div style="width:16px;height:16px;background:white;border-radius:50%;"></div>
                                <span style="font-size:16px;font-weight:600;">總計 <?php echo $total_count; ?> 人</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- 年齡層分布圖 -->
                    <div style="background:linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);padding:2rem;border-radius:20px;border:2px solid #73B6E4;box-shadow:0 8px 32px rgba(115,182,228,0.15);">
                        <h3 style="font-size:20px;font-weight:800;color:#73B6E4;margin:0 0 1.5rem 0;display:flex;align-items:center;gap:0.8rem;">
                            <span style="font-size:24px;">🎂</span>
                            年齡層分布
                        </h3>
                        <div style="height:350px;position:relative;">
                            <canvas id="ageChart"></canvas>
                        </div>
                        <div style="margin-top:1rem;display:flex;justify-content:center;">
                            <div style="display:flex;align-items:center;gap:0.8rem;padding:0.8rem 1.5rem;background:#73B6E4;border-radius:12px;color:white;">
                                <span style="font-size:16px;font-weight:600;">年齡分析</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- 詳細分析面板 -->
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(350px,1fr));gap:2rem;margin-bottom:2rem;">
                    <!-- 最新客戶 -->
                    <div style="background:#ffffff;padding:2rem;border-radius:16px;border:1px solid #e0e0e0;box-shadow:0 4px 20px rgba(0,0,0,0.1);">
                        <h3 style="font-size:20px;font-weight:700;color:#333;margin:0 0 1.5rem 0;display:flex;align-items:center;gap:0.5rem;">
                            <span style="font-size:24px;">👥</span>
                            最新客戶
                        </h3>
                        <div style="display:flex;flex-direction:column;gap:1rem;">
                            <?php foreach ($latest_clients as $client): ?>
                            <div style="display:flex;align-items:center;gap:1rem;padding:1.2rem;background:#f8f9fa;border-radius:12px;transition:all 0.3s ease;cursor:pointer;" onclick="showClientDetail(<?php echo esc_attr($client->id); ?>)">
                                <div style="width:50px;height:50px;background:linear-gradient(135deg, #73B6E4 0%, #5A9BC8 100%);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:18px;box-shadow:0 4px 12px rgba(115,182,228,0.3);">
                                    <?php echo substr($client->name, 0, 1); ?>
                                </div>
                                <div style="flex:1;">
                                    <div style="font-weight:700;color:#333;font-size:18px;margin-bottom:0.3rem;"><?php echo esc_html($client->name); ?></div>
                                    <div style="font-size:16px;color:#666;display:flex;align-items:center;gap:1rem;">
                                        <span style="background:#73B6E4;color:white;padding:0.2rem 0.6rem;border-radius:6px;font-size:14px;font-weight:600;"><?php echo esc_html($client->final_type); ?></span>
                                        <span><?php echo date('m/d', strtotime($client->created_at)); ?></span>
                                    </div>
                                </div>
                                <div style="font-size:20px;color:#999;">→</div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <!-- 熱門膚質排行 -->
                    <div style="background:#ffffff;padding:2rem;border-radius:16px;border:1px solid #e0e0e0;box-shadow:0 4px 20px rgba(0,0,0,0.1);">
                        <h3 style="font-size:20px;font-weight:700;color:#333;margin:0 0 1.5rem 0;display:flex;align-items:center;gap:0.5rem;">
                            <span style="font-size:24px;">🏆</span>
                            熱門膚質排行
                        </h3>
                        <div style="display:flex;flex-direction:column;gap:1rem;">
                            <?php $rank = 1; foreach ($top_skin_types as $type => $count): ?>
                            <div style="display:flex;align-items:center;gap:1rem;padding:1.2rem;background:var(--accent);border-radius:12px;transition:all 0.3s ease;">
                                <div style="width:40px;height:40px;background:linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:1.1rem;box-shadow:0 4px 12px rgba(0,0,0,0.2);">
                                    <?php echo $rank; ?>
                                </div>
                                <div style="flex:1;">
                                    <div style="font-weight:700;color:var(--foreground);font-size:1.1rem;margin-bottom:0.3rem;"><?php echo esc_html($type); ?></div>
                                    <div style="font-size:0.9rem;color:var(--muted-foreground);"><?php echo $count; ?> 人</div>
                                </div>
                                <div style="font-size:1.5rem;font-weight:700;color:var(--primary);">
                                    <?php echo round(($count / $total_count) * 100, 1); ?>%
                                </div>
                            </div>
                            <?php $rank++; endforeach; ?>
                        </div>
                    </div>
                    
                    <!-- 待處理備註 -->
                    <div style="background:var(--card);padding:2rem;border-radius:16px;border:1px solid var(--border);box-shadow:0 4px 20px rgba(0,0,0,0.1);">
                        <h3 style="font-size:1.5rem;font-weight:700;color:var(--foreground);margin:0 0 1.5rem 0;display:flex;align-items:center;gap:0.5rem;">
                            <span style="font-size:1.8rem;">📝</span>
                            待處理備註
                        </h3>
                        <div style="display:flex;flex-direction:column;gap:1rem;">
                            <?php if (empty($clients_with_remarks)): ?>
                            <div style="text-align:center;padding:3rem;color:var(--muted-foreground);background:var(--accent);border-radius:12px;">
                                <div style="font-size:4rem;margin-bottom:1rem;">📝</div>
                                <div style="font-size:1.1rem;font-weight:600;">暫無備註記錄</div>
                                <div style="font-size:0.9rem;margin-top:0.5rem;">所有客戶資料都已處理完成</div>
                            </div>
                            <?php else: ?>
                            <?php foreach ($clients_with_remarks as $client): ?>
                            <div style="padding:1.2rem;background:var(--accent);border-radius:12px;border-left:4px solid var(--primary);transition:all 0.3s ease;cursor:pointer;" onclick="showClientDetail(<?php echo esc_attr($client->id); ?>)">
                                <div style="font-weight:700;color:var(--foreground);margin-bottom:0.5rem;font-size:1.1rem;"><?php echo esc_html($client->name); ?></div>
                                <div style="font-size:0.9rem;color:var(--muted-foreground);margin-bottom:0.8rem;"><?php echo date('m/d', strtotime($client->created_at)); ?></div>
                                <div style="font-size:0.95rem;color:var(--foreground);line-height:1.5;background:rgba(255,255,255,0.5);padding:0.8rem;border-radius:8px;">
                                    <?php echo esc_html(substr($client->remark, 0, 80)); ?><?php echo strlen($client->remark) > 80 ? '...' : ''; ?>
                                </div>
                                <div style="margin-top:0.8rem;font-size:0.9rem;color:var(--primary);font-weight:600;">點擊查看詳情 →</div>
                            </div>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                

                
                <!-- 皮膚問題分析面板 -->
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:2rem;margin-bottom:2rem;">
                    <!-- 熱門皮膚問題 -->
                    <div style="background:var(--card);padding:1.5rem;border-radius:12px;border:1px solid var(--border);box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                        <h3 style="font-size:1.3rem;font-weight:600;color:var(--foreground);margin:0 0 1rem 0;">🔍 熱門皮膚問題</h3>
                        <div style="display:flex;flex-direction:column;gap:0.8rem;">
                            <?php if (!empty($top_skin_concerns)): ?>
                                <?php $rank = 1; foreach ($top_skin_concerns as $concern => $count): ?>
                                <div style="display:flex;align-items:center;gap:1rem;padding:0.8rem;background:var(--accent);border-radius:8px;">
                                    <div style="width:24px;height:24px;background:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:600;font-size:0.8rem;">
                                        <?php echo $rank; ?>
                                    </div>
                                    <div style="flex:1;">
                                        <div style="font-weight:600;color:var(--foreground);"><?php echo esc_html($concern); ?></div>
                                        <div style="font-size:0.9rem;color:var(--muted-foreground);"><?php echo $count; ?> 人</div>
                                    </div>
                                    <div style="font-size:1rem;font-weight:700;color:var(--primary);">
                                        <?php echo round(($count / $total_count) * 100, 1); ?>%
                                    </div>
                                </div>
                                <?php $rank++; endforeach; ?>
                            <?php else: ?>
                                <div style="text-align:center;padding:2rem;color:var(--muted-foreground);">暫無皮膚問題數據</div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- 職業分布分析 -->
                    <div style="background:var(--card);padding:1.5rem;border-radius:12px;border:1px solid var(--border);box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                        <h3 style="font-size:1.3rem;font-weight:600;color:var(--foreground);margin:0 0 1rem 0;">💼 職業分布分析</h3>
                        <div style="display:flex;flex-direction:column;gap:0.8rem;">
                            <?php if (!empty($top_occupations)): ?>
                                <?php $rank = 1; foreach ($top_occupations as $occupation => $count): ?>
                                <div style="display:flex;align-items:center;gap:1rem;padding:0.8rem;background:var(--accent);border-radius:8px;">
                                    <div style="width:24px;height:24px;background:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:600;font-size:0.8rem;">
                                        <?php echo $rank; ?>
                                    </div>
                                    <div style="flex:1;">
                                        <div style="font-weight:600;color:var(--foreground);"><?php echo esc_html($occupation); ?></div>
                                        <div style="font-size:0.9rem;color:var(--muted-foreground);"><?php echo $count; ?> 人</div>
                                    </div>
                                    <div style="font-size:1rem;font-weight:700;color:var(--primary);">
                                        <?php echo round(($count / $total_count) * 100, 1); ?>%
                                    </div>
                                </div>
                                <?php $rank++; endforeach; ?>
                            <?php else: ?>
                                <div style="text-align:center;padding:2rem;color:var(--muted-foreground);">暫無職業數據</div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- 地區分布分析 -->
                    <div style="background:var(--card);padding:1.5rem;border-radius:12px;border:1px solid var(--border);box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                        <h3 style="font-size:1.3rem;font-weight:600;color:var(--foreground);margin:0 0 1rem 0;">🌍 地區分布分析</h3>
                        <div style="display:flex;flex-direction:column;gap:0.8rem;">
                            <?php if (!empty($locations)): ?>
                                <?php arsort($locations); $top_locations = array_slice($locations, 0, 5, true); ?>
                                <?php $rank = 1; foreach ($top_locations as $location => $count): ?>
                                <div style="display:flex;align-items:center;gap:1rem;padding:0.8rem;background:var(--accent);border-radius:8px;">
                                    <div style="width:24px;height:24px;background:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:600;font-size:0.8rem;">
                                        <?php echo $rank; ?>
                                    </div>
                                    <div style="flex:1;">
                                        <div style="font-weight:600;color:var(--foreground);"><?php echo esc_html($location); ?></div>
                                        <div style="font-size:0.9rem;color:var(--muted-foreground);"><?php echo $count; ?> 人</div>
                                    </div>
                                    <div style="font-size:1rem;font-weight:700;color:var(--primary);">
                                        <?php echo round(($count / $total_count) * 100, 1); ?>%
                                    </div>
                                </div>
                                <?php $rank++; endforeach; ?>
                            <?php else: ?>
                                <div style="text-align:center;padding:2rem;color:var(--muted-foreground);">暫無地區數據</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- 模態框 -->
                <div id="skin-quiz-detail-modal" style="display:none;"></div>
            </div>
        </div>
        
        <script>
        // 圖表數據
        const skinTypeData = <?php echo json_encode($skin_types); ?>;
        const ageData = <?php echo json_encode($age_groups); ?>;
        const occupationData = <?php echo json_encode($occupations); ?>;
        const allData = <?php echo json_encode($results); ?>;
        
        // 獲取主色調
        function getPrimaryColor() {
            return '#73B6E4';
        }
        
        // 生成漸變色彩
        function generateColors(count) {
            const colors = [];
            const baseColor = '#73B6E4';
            
            for (let i = 0; i < count; i++) {
                const alpha = 0.6 + (i * 0.1);
                // 將十六進制轉換為rgba
                const r = parseInt(baseColor.slice(1, 3), 16);
                const g = parseInt(baseColor.slice(3, 5), 16);
                const b = parseInt(baseColor.slice(5, 7), 16);
                colors.push(`rgba(${r}, ${g}, ${b}, ${alpha})`);
            }
            return colors;
        }
        
        // 主圖表實例
        let mainChart = null;
        
        // 初始化主圖表
        function initMainChart() {
            const canvas = document.getElementById('mainChart');
            if (!canvas) {
                console.error('找不到主圖表canvas元素');
                return;
            }
            const ctx = canvas.getContext('2d');
            const colors = generateColors(Object.keys(skinTypeData).length);
            
            mainChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: Object.keys(skinTypeData),
                    datasets: [{
                        label: '客戶數量',
                        data: Object.values(skinTypeData),
                        backgroundColor: colors,
                        borderColor: colors.map(color => {
                            // 將rgba轉換為不透明的rgb
                            return color.replace(/rgba\(([^,]+),([^,]+),([^,]+),[^)]+\)/, 'rgb($1,$2,$3)');
                        }),
                        borderWidth: 3,
                        borderRadius: 12,
                        barPercentage: 0.8,
                        categoryPercentage: 0.9
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.95)',
                            titleColor: 'white',
                            bodyColor: 'white',
                            borderColor: getPrimaryColor(),
                            borderWidth: 3,
                            cornerRadius: 16,
                            titleFont: {
                                size: 18,
                                weight: '700'
                            },
                            bodyFont: {
                                size: 16
                            },
                            callbacks: {
                                label: function(context) {
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = ((context.parsed / total) * 100).toFixed(1);
                                    return `${context.label}: ${context.parsed} 人 (${percentage}%)`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.1)',
                                drawBorder: false
                            },
                            ticks: {
                                font: {
                                    size: 16,
                                    weight: '600'
                                },
                                color: 'rgba(0, 0, 0, 0.7)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    size: 16,
                                    weight: '600'
                                },
                                color: 'rgba(0, 0, 0, 0.7)',
                                maxRotation: 45
                            }
                        }
                    }
                }
            });
        }
        
        // 更新主圖表數據
        function updateMainChart(chartType) {
            if (!mainChart) return;
            
            let labels, data, colors;
            
            switch(chartType) {
                case 'skin-type':
                    labels = Object.keys(skinTypeData);
                    data = Object.values(skinTypeData);
                    colors = generateColors(labels.length);
                    break;
                case 'gender':
                    labels = ['女', '男'];
                    data = [<?php echo $female_count; ?>, <?php echo $male_count; ?>];
                    colors = generateColors(2);
                    break;
                case 'occupation':
                    const topOccupations = Object.entries(occupationData).sort((a, b) => b[1] - a[1]).slice(0, 8);
                    labels = topOccupations.map(item => item[0]);
                    data = topOccupations.map(item => item[1]);
                    colors = generateColors(labels.length);
                    break;
            }
            
            mainChart.data.labels = labels;
            mainChart.data.datasets[0].data = data;
            mainChart.data.datasets[0].backgroundColor = colors;
            mainChart.data.datasets[0].borderColor = colors.map(color => {
                // 將rgba轉換為不透明的rgb
                return color.replace(/rgba\(([^,]+),([^,]+),([^,]+),[^)]+\)/, 'rgb($1,$2,$3)');
            });
            mainChart.update();
        }
        
        // 年齡分布圓環圖
        function initAgeChart() {
            const canvas = document.getElementById('ageChart');
            if (!canvas) {
                console.error('找不到年齡圖表canvas元素');
                return;
            }
            const ctx = canvas.getContext('2d');
            const colors = generateColors(Object.keys(ageData).length);
            
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(ageData),
                    datasets: [{
                        data: Object.values(ageData),
                        backgroundColor: colors,
                        borderColor: colors.map(color => {
                            // 將rgba轉換為不透明的rgb
                            return color.replace(/rgba\(([^,]+),([^,]+),([^,]+),[^)]+\)/, 'rgb($1,$2,$3)');
                        }),
                        borderWidth: 4,
                        hoverBorderWidth: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 24,
                                usePointStyle: true,
                                font: {
                                    size: 16,
                                    weight: '600'
                                },
                                color: 'rgba(0, 0, 0, 0.8)'
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.95)',
                            titleColor: 'white',
                            bodyColor: 'white',
                            borderColor: getPrimaryColor(),
                            borderWidth: 3,
                            cornerRadius: 16,
                            titleFont: {
                                size: 18,
                                weight: '700'
                            },
                            bodyFont: {
                                size: 16
                            },
                            callbacks: {
                                label: function(context) {
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = ((context.parsed / total) * 100).toFixed(1);
                                    return `${context.label}: ${context.parsed} 人 (${percentage}%)`;
                                }
                            }
                        }
                    }
                }
            });
        }
        
        // 初始化圖表
        document.addEventListener('DOMContentLoaded', function() {
            // 確保數據存在
            if (Object.keys(skinTypeData).length > 0) {
                initMainChart();
            } else {
                console.warn('膚質類型數據為空');
            }
            
            if (Object.keys(ageData).length > 0) {
                initAgeChart();
            } else {
                console.warn('年齡數據為空');
            }
        });
        
        // 圖表切換功能
        jQuery(function($) {
            $('.chart-switch-btn').on('click', function() {
                const chartType = $(this).data('chart');
                
                // 更新按鈕狀態
                $('.chart-switch-btn').removeClass('active').css({
                    'background': '#ffffff',
                    'color': '#333',
                    'border-color': '#e0e0e0'
                });
                $(this).addClass('active').css({
                    'background': '#73B6E4',
                    'color': 'white',
                    'border-color': '#73B6E4'
                });
                
                // 更新圖表
                updateMainChart(chartType);
            });
            
            // 時間選擇器功能
            $('#year-selector').on('change', function() {
                const selectedYear = $(this).val();
                updateDashboardData(selectedYear, $('#month-selector').val());
            });
            
            $('#month-selector').on('change', function() {
                const selectedMonth = $(this).val();
                updateDashboardData($('#year-selector').val(), selectedMonth);
            });
            
            // 更新儀表板數據
            function updateDashboardData(year, month) {
                let filteredData = allData.filter(function(client) {
                    const clientDate = new Date(client.created_at);
                    const clientYear = clientDate.getFullYear();
                    const clientMonth = clientDate.getFullYear() + '-' + String(clientDate.getMonth() + 1).padStart(2, '0');
                    
                    if (year && month) {
                        return clientYear == year && clientMonth === month;
                    } else if (year) {
                        return clientYear == year;
                    } else if (month) {
                        return clientMonth === month;
                    }
                    return true;
                });
                
                updateCoreMetrics(filteredData);
            }
            
            // 更新核心指標
            function updateCoreMetrics(data) {
                const total = data.length;
                const maleCount = data.filter(c => c.gender === '男').length;
                const femaleCount = data.filter(c => c.gender === '女').length;
                const ageSum = data.reduce((sum, c) => sum + (parseInt(c.age) || 0), 0);
                const avgAge = data.length > 0 ? (ageSum / data.length).toFixed(1) : 0;
                
                $('#total-customers').text(total.toLocaleString());
                $('#gender-ratio').text(femaleCount + ':' + maleCount);
                $('#avg-age').text(avgAge);
            }
            
            // 客戶詳情功能
            window.showClientDetail = function(clientId) {
                $.post(ajaxurl, {action:"skin_quiz_detail", id:clientId}, function(html){
                    $("#skin-quiz-detail-modal").html(html).addClass("show").show();
                });
            };
        });
        </script>
        <?php
    }

    public function render_settings_page() {
        $options = get_option('skin_quiz_options', array('enable_random_test' => 1, 'enable_bulk_test' => 1, 'enable_random_questions' => 1));
        ?>
        <div class="skin-quiz-admin-wrap">
            <div class="wrap">
                <h1 style="font-size: 2.5rem !important; font-weight: 700 !important; color: var(--primary) !important; margin-bottom: 2rem !important; text-align: center !important;">測驗管理設定</h1>
                
                <div style="background: var(--card) !important; border-radius: var(--radius) !important; box-shadow: var(--shadow) !important; padding: 3rem !important; border: 1px solid var(--border) !important; max-width: 800px !important; margin: 0 auto !important;">
                    <h2 style="font-size: 1.8rem !important; font-weight: 600 !important; color: var(--primary) !important; margin-bottom: 2rem !important; text-align: center !important; border-bottom: 3px solid var(--primary) !important; padding-bottom: 1rem !important;">前台功能控制</h2>
                    
                    <form id="skin-quiz-settings-form" style="font-size: 16px !important;">
                        <div style="display: flex; flex-direction: column; gap: 2rem;">
                            
                            <!-- 隨機型號測試按鈕 -->
                            <div style="background: var(--accent) !important; padding: 2rem !important; border-radius: 12px !important; border: 1px solid var(--border) !important;">
                                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                                    <input type="checkbox" 
                                           id="enable_random_test" 
                                           name="enable_random_test" 
                                           value="1" 
                                           style="width: 20px !important; height: 20px !important;"
                                           <?php checked($options['enable_random_test'], 1); ?>>
                                    <label for="enable_random_test" style="font-size: 18px !important; font-weight: 600 !important; color: var(--primary) !important; margin: 0 !important; cursor: pointer !important;">隨機型號測試按鈕</label>
                                </div>
                                <p style="font-size: 16px !important; color: var(--muted-foreground) !important; margin: 0 !important; line-height: 1.6 !important;">
                                    啟用前台隨機型號測試按鈕。網站上線後建議關閉此功能，以確保用戶進行真實測驗。
                                </p>
                            </div>
                            
                            <!-- 隨機填寫題目按鈕 -->
                            <div style="background: var(--accent) !important; padding: 2rem !important; border-radius: 12px !important; border: 1px solid var(--border) !important;">
                                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                                    <input type="checkbox" 
                                           id="enable_random_questions" 
                                           name="enable_random_questions" 
                                           value="1" 
                                           style="width: 20px !important; height: 20px !important;"
                                           <?php checked($options['enable_random_questions'], 1); ?>>
                                    <label for="enable_random_questions" style="font-size: 18px !important; font-weight: 600 !important; color: var(--primary) !important; margin: 0 !important; cursor: pointer !important;">隨機填寫題目按鈕</label>
                                </div>
                                <p style="font-size: 16px !important; color: var(--muted-foreground) !important; margin: 0 !important; line-height: 1.6 !important;">
                                    啟用前台隨機填寫題目按鈕。此功能會自動填寫所有測驗題目並跳轉到個人資料頁面，方便快速測試，網站上線後建議關閉。
                                </p>
                            </div>
                            
                            <!-- 批量隨機測試按鈕 -->
                            <div style="background: var(--accent) !important; padding: 2rem !important; border-radius: 12px !important; border: 1px solid var(--border) !important;">
                                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                                    <input type="checkbox" 
                                           id="enable_bulk_test" 
                                           name="enable_bulk_test" 
                                           value="1" 
                                           style="width: 20px !important; height: 20px !important;"
                                           <?php checked($options['enable_bulk_test'], 1); ?>>
                                    <label for="enable_bulk_test" style="font-size: 18px !important; font-weight: 600 !important; color: var(--primary) !important; margin: 0 !important; cursor: pointer !important;">批量隨機測試按鈕</label>
                                </div>
                                <p style="font-size: 16px !important; color: var(--muted-foreground) !important; margin: 0 !important; line-height: 1.6 !important;">
                                    啟用前台批量隨機測試按鈕（一次產生100次）。此功能會一次產生100筆測試資料，僅供開發測試使用，網站上線後務必關閉。
                                </p>
                            </div>
                        </div>
                        
                        <div style="margin-top: 3rem; text-align: center;">
                            <button type="submit" class="button button-primary" style="background: var(--primary) !important; color: white !important; border: none !important; padding: 12px 30px !important; border-radius: 8px !important; font-size: 16px !important; font-weight: 600 !important; cursor: pointer !important; transition: all 0.3s ease !important; box-shadow: 0 2px 4px rgba(0,0,0,0.1) !important;">儲存設定</button>
                        </div>
                    </form>
                </div>

                <script>
                jQuery(function($) {
                    $('#skin-quiz-settings-form').on('submit', function(e) {
                        e.preventDefault();
                        
                        var formData = new FormData(this);
                        formData.append('action', 'skin_quiz_save_settings');
                        
                        $.ajax({
                            url: ajaxurl,
                            type: 'POST',
                            data: formData,
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                if (response.success) {
                                    alert('設定已儲存！');
                                } else {
                                    alert('儲存失敗，請重試。');
                                }
                            },
                            error: function() {
                                alert('發生錯誤，請重試。');
                            }
                        });
                    });
                });
                </script>
            </div>
        </div>
        <?php
    }
    
    // AJAX 處理器方法
    public function ajax_detail() {
    global $wpdb;
    $id = intval($_POST['id']);
    $table = $wpdb->prefix . 'skin_quiz_results';
    $r = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id=%d", $id));
    if(!$r) die('紀錄不存在');
    $answers = json_decode($r->answers_json, true);
        
        // 型號與四大類說明
        $type_descs = [
          'OSPT'=>'油性、敏感性、容易色素沉著的緊致型',
          'OSPW'=>'油性、敏感性、容易色素沉著的鬆弛型',
          'OSNT'=>'油性、敏感性、不容易色素沉著的緊致型',
          'OSNW'=>'油性、敏感性、不容易色素沉著的鬆弛型',
          'ORPT'=>'油性、耐受性、容易色素沉著的緊致型',
          'ORPW'=>'油性、耐受性、容易色素沉著的鬆弛型',
          'ORNT'=>'油性、耐受性、不容易色素沉著的緊致型',
          'ORNW'=>'油性、耐受性、不容易色素沉著的鬆弛型',
          'DSPT'=>'乾性、敏感性、容易色素沉著的緊致型',
          'DSPW'=>'乾性、敏感性、容易色素沉著的鬆弛型',
          'DSNT'=>'乾性、敏感性、不容易色素沉著的緊致型',
          'DSNW'=>'乾性、敏感性、不容易色素沉著的鬆弛型',
          'DRPT'=>'乾性、耐受性、容易色素沉著的緊致型',
          'DRPW'=>'乾性、耐受性、容易色素沉著的鬆弛型',
          'DRNT'=>'乾性、耐受性、不容易色素沉著的緊致型',
          'DRNW'=>'乾性、耐受性、不容易色素沉著的鬆弛型',
        ];
        $cat_descs = [
          'VO'=>'非常油性：皮膚會產生過多的皮脂，建議使用控油產品、水楊酸、類維生素A成分，避免過度滋潤的保養品。',
          'SO'=>'輕微油性：皮膚會產生足夠的皮脂(油)保持健康的皮膚屏障，建議使用較輕盈的保養品，必要時可選擇水楊酸、類維生素A成分。',
          'SD'=>'輕微乾性：皮膚屏障功能稍弱，建議使用溫和保濕產品，避免過度清潔。',
          'VD'=>'非常乾性：皮膚和環境之間的保護屏障無法正常工作，建議使用修復霜、補濕舒緩潔面泡沫，避免過度清潔。',
          'VS'=>'非常敏感：皮膚極易敏感或發炎，建議使用抗炎修復霜、溫和氨基酸洗劑，嚴格避免刺激性成分。',
          'SS'=>'輕微敏感：皮膚容易敏感或發炎，建議使用抗炎修復霜、溫和氨基酸洗劑，避免刺激性成分。',
          'SR'=>'輕微耐受：皮膚較為穩定，建議避免使用過度刺激的保養品。',
          'VR'=>'非常耐受：無炎症困擾，建議避免使用刺激或不良保養品。',
          'P'=>'色素沉著：膚色不均，建議做好防曬、使用亮白成分、舒緩皮膚減少色素沉著。',
          'N'=>'不易色素沉著：無色素困擾，仍需防曬。',
          'W'=>'鬆弛型：皮膚較薄、脆弱、易長皺紋，建議使用類維生素A、咖啡因等抗老成分。',
          'T'=>'緊致型：不易產生皺紋，建議保持防曬、健康飲食與生活習慣。',
        ];
        $type = $r->final_type;
        $o = $r->o_score; $s = $r->s_score; $p = $r->p_score; $t = $r->t_score;
        
        // 使用正確的細分分類邏輯
        // 油脂：11-26乾性，27-44油性
        if ($o >= 35) $o_detail_type = 'VO';      // 非常油性：35-44
        elseif ($o >= 27) $o_detail_type = 'SO';  // 輕微油性：27-34
        elseif ($o >= 19) $o_detail_type = 'SD';  // 輕微乾性：19-26
        else $o_detail_type = 'VD';               // 非常乾性：11-18
        
        // 敏感：17-29耐受，30-77敏感
        if ($s >= 54) $s_detail_type = 'VS';      // 非常敏感：54-77
        elseif ($s >= 30) $s_detail_type = 'SS';  // 輕微敏感：30-53
        elseif ($s >= 23) $s_detail_type = 'SR';  // 輕微耐受：23-29
        else $s_detail_type = 'VR';               // 非常耐受：17-22
        
        // 色素：10-30非色素沉著，31-45色素沉著
        $p_detail_type = $p >= 31 ? 'P' : 'N';
        
        // 水分：20-40緊緻，41-85鬆弛
        $t_detail_type = $t >= 41 ? 'W' : 'T';
        
        echo '<div style="background:var(--card);padding:38px 48px;max-width:900px;margin:40px auto;box-shadow:var(--shadow);border-radius:var(--radius);position:relative;font-size:16px !important;line-height:1.9;">';
        echo '<button id="skin-quiz-detail-close" class="button button-primary" style="position:absolute;top:18px;right:24px;font-size:1.1rem;padding:7px 22px;border-radius:8px;">關閉</button>';
        echo '<h2 style="font-size:18px;font-weight:800;margin-bottom:18px;">詳情 - '.esc_html($r->name).' - '.esc_html($type).'</h2>';
        echo '<div style="margin-bottom:24px;">';
        
        // 主要資訊卡片 - 左側
        echo '<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">';
        
        // 左側：基本資料
        echo '<div style="background:var(--card);padding:20px;border-radius:12px;border:1px solid var(--border);">';
        echo '<div style="font-size:18px;font-weight:700;color:var(--primary);margin-bottom:16px;border-bottom:2px solid var(--primary);padding-bottom:8px;">👤 基本資料</div>';
        echo '<div style="display:flex;flex-direction:column;gap:12px;font-size:16px !important;">';
        echo '<div style="display:flex;justify-content:space-between;"><span style="color:var(--muted-foreground);">姓名：</span><span style="font-weight:600;">'.esc_html($r->name).'</span></div>';
        echo '<div style="display:flex;justify-content:space-between;"><span style="color:var(--muted-foreground);">性別：</span><span style="font-weight:600;">'.esc_html($r->gender).'</span></div>';
        echo '<div style="display:flex;justify-content:space-between;"><span style="color:var(--muted-foreground);">年齡：</span><span style="font-weight:600;">'.esc_html($r->age).'歲</span></div>';
        echo '<div style="display:flex;justify-content:space-between;"><span style="color:var(--muted-foreground);">電話：</span><span style="font-weight:600;">'.esc_html($r->phone ?: '未填寫').'</span></div>';
        echo '<div style="display:flex;justify-content:space-between;"><span style="color:var(--muted-foreground);">Email：</span><span style="font-weight:600;word-break:break-all;">'.esc_html($r->email).'</span></div>';
        echo '<div style="display:flex;justify-content:space-between;"><span style="color:var(--muted-foreground);">所在地：</span><span style="font-weight:600;">'.esc_html($r->location ?: '未填寫').'</span></div>';
        echo '</div>';
        echo '</div>';
        
        // 右側：膚質分析（整合膚質代碼解析與分數）
        echo '<div style="background:var(--card);padding:20px;border-radius:12px;border:1px solid var(--border);">';
        echo '<div style="font-size:18px;font-weight:700;color:var(--primary);margin-bottom:16px;border-bottom:2px solid var(--primary);padding-bottom:8px;">🔬 膚質分析</div>';
        echo '<div style="display:flex;flex-direction:column;gap:12px;font-size:16px;">';
        echo '<div style="display:flex;justify-content:space-between;"><span style="color:var(--muted-foreground);">膚質型號：</span><span style="font-weight:600;color:var(--primary);">'.esc_html($type).'</span></div>';
        echo '<div style="display:flex;justify-content:space-between;"><span style="color:var(--muted-foreground);">油脂 (O)：</span><span style="font-weight:600;">'.esc_html($o).'/44</span></div>';
        echo '<div style="display:flex;justify-content:space-between;"><span style="color:var(--muted-foreground);">敏感 (S)：</span><span style="font-weight:600;">'.esc_html($s).'/77</span></div>';
        echo '<div style="display:flex;justify-content:space-between;"><span style="color:var(--muted-foreground);">色素 (P)：</span><span style="font-weight:600;">'.esc_html($p).'/45</span></div>';
        echo '<div style="display:flex;justify-content:space-between;"><span style="color:var(--muted-foreground);">水分 (T)：</span><span style="font-weight:600;">'.esc_html($t).'/85</span></div>';
        
        // 膚質代碼詳細解釋
        if(strlen($type) >= 4) {
            $o_code = substr($type, 0, 1) === 'O' ? '油性 (Oily)' : '乾性 (Dry)';
            $s_code = substr($type, 1, 1) === 'S' ? '敏感 (Sensitive)' : '耐受 (Resistant)';
            $p_code = substr($type, 2, 1) === 'P' ? '色素沉著 (Pigmented)' : '非色素沉著 (Non-pigmented)';
            $t_code = substr($type, 3, 1) === 'T' ? '緊緻 (Tight)' : '鬆弛 (Wrinkled)';
            
            echo '<div style="margin-top:12px;padding:12px;background:var(--accent);border-radius:8px;border-left:4px solid var(--primary);">';
            echo '<div style="font-size:14px;font-weight:600;color:var(--primary);margin-bottom:8px;">📋 膚質代碼解析</div>';
            echo '<div style="font-size:14px;color:var(--muted-foreground);line-height:1.6;">';
            echo '<div><strong>'.substr($type, 0, 1).'</strong>: '.$o_code.'</div>';
            echo '<div><strong>'.substr($type, 1, 1).'</strong>: '.$s_code.'</div>';
            echo '<div><strong>'.substr($type, 2, 1).'</strong>: '.$p_code.'</div>';
            echo '<div><strong>'.substr($type, 3, 1).'</strong>: '.$t_code.'</div>';
            echo '</div>';
            echo '</div>';
        }
        
        echo '<div style="margin-top:8px;padding:8px;background:var(--accent);border-radius:6px;font-size:14px;color:var(--muted-foreground);">';
        echo '<strong>'.($type_descs[$type]??'').'</strong>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        
        // 生活習慣與保養 - 單行顯示
        echo '<div style="background:var(--card);padding:20px;border-radius:12px;border:1px solid var(--border);margin-bottom:20px;">';
        echo '<div style="font-size:18px;font-weight:700;color:var(--primary);margin-bottom:16px;border-bottom:2px solid var(--primary);padding-bottom:8px;">🌿 生活習慣與保養</div>';
        echo '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;font-size:16px !important;">';
        echo '<div><span style="color:var(--muted-foreground);">職業：</span><span style="font-weight:600;">'.esc_html($r->occupation ?: '未填寫').'</span></div>';
        echo '<div><span style="color:var(--muted-foreground);">收入：</span><span style="font-weight:600;">'.esc_html($r->income_level ?: '未填寫').'</span></div>';

        echo '<div><span style="color:var(--muted-foreground);">了解來源：</span><span style="font-weight:600;">'.esc_html($r->source ?: '未填寫').'</span></div>';
        echo '</div>';
        echo '</div>';
        
        // 皮膚困擾
        if ($r->skin_concerns) {
            $concerns = json_decode($r->skin_concerns, true);
            if (is_array($concerns) && !empty($concerns)) {
                echo '<div style="background:var(--card);padding:20px;border-radius:12px;border:1px solid var(--border);margin-bottom:20px;">';
                echo '<div style="font-size:18px;font-weight:700;color:var(--primary);margin-bottom:16px;border-bottom:2px solid var(--primary);padding-bottom:8px;">😰 主要皮膚困擾</div>';
                echo '<div style="display:flex;flex-wrap:wrap;gap:8px;">';
                foreach ($concerns as $concern) {
                    echo '<span style="background:var(--accent);color:var(--accent-foreground);padding:6px 12px;border-radius:20px;font-size:16px !important;font-weight:500;">'.esc_html($concern).'</span>';
                }
                echo '</div>';
                echo '</div>';
            }
        }
        
        echo '</div>';
        

        
        // 膚質建議分析
        echo '<div style="background:var(--card);padding:20px;border-radius:12px;border:1px solid var(--border);margin-bottom:20px;">';
        echo '<div style="font-size:18px;font-weight:700;color:var(--primary);margin-bottom:16px;border-bottom:2px solid var(--primary);padding-bottom:8px;">💡 '.esc_html($type).' 型膚質建議分析</div>';
        
        // 簡化的分數條
        echo '<div style="display:grid;grid-template-columns:repeat(2,1fr);gap:16px;margin-bottom:16px;font-size:16px !important;">';
        
        // 油脂分析 - 正確配分：27-44油性，11-26乾性
        echo '<div style="background:var(--accent);padding:12px;border-radius:8px;">';
        echo '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">';
        echo '<span style="font-weight:600;color:var(--primary);">油脂 (O)</span>';
        echo '<span style="font-size:16px;font-weight:700;">'.$o.'/44</span>';
        echo '</div>';
        echo '<div style="width:100%;height:6px;background:var(--muted);border-radius:3px;overflow:hidden;">';
        echo '<div style="width:'.min(100, ($o / 44) * 100).'%;height:100%;background:var(--primary);border-radius:3px;"></div>';
        echo '</div>';
        echo '<div style="margin-top:6px;font-size:16px;color:var(--muted-foreground);">'.$cat_descs[$o_detail_type].'</div>';
        echo '</div>';
        
        // 敏感分析 - 正確配分：30-77敏感，17-29耐受
        echo '<div style="background:var(--accent);padding:12px;border-radius:8px;">';
        echo '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">';
        echo '<span style="font-weight:600;color:var(--primary);">敏感 (S)</span>';
        echo '<span style="font-size:16px;font-weight:700;">'.$s.'/77</span>';
        echo '</div>';
        echo '<div style="width:100%;height:6px;background:var(--muted);border-radius:3px;overflow:hidden;">';
        echo '<div style="width:'.min(100, ($s / 77) * 100).'%;height:100%;background:var(--primary);border-radius:3px;"></div>';
        echo '</div>';
        echo '<div style="margin-top:6px;font-size:16px;color:var(--muted-foreground);">'.$cat_descs[$s_detail_type].'</div>';
        echo '</div>';
        
        // 色素分析 - 正確配分：31-45色素沉著，10-30非色素沉著
        echo '<div style="background:var(--accent);padding:12px;border-radius:8px;">';
        echo '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">';
        echo '<span style="font-weight:600;color:var(--primary);">色素 (P)</span>';
        echo '<span style="font-size:16px;font-weight:700;">'.$p.'/45</span>';
        echo '</div>';
        echo '<div style="width:100%;height:6px;background:var(--muted);border-radius:3px;overflow:hidden;">';
        echo '<div style="width:'.min(100, ($p / 45) * 100).'%;height:100%;background:var(--primary);border-radius:3px;"></div>';
        echo '</div>';
        echo '<div style="margin-top:6px;font-size:16px;color:var(--muted-foreground);">'.$cat_descs[$p_detail_type].'</div>';
        echo '</div>';
        
        // 水分分析 - 正確配分：41-85鬆弛，20-40緊緻
        echo '<div style="background:var(--accent);padding:12px;border-radius:8px;">';
        echo '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">';
        echo '<span style="font-weight:600;color:var(--primary);">水分 (T)</span>';
        echo '<span style="font-size:16px;font-weight:700;">'.$t.'/85</span>';
        echo '</div>';
        echo '<div style="width:100%;height:6px;background:var(--muted);border-radius:3px;overflow:hidden;">';
        echo '<div style="width:'.min(100, ($t / 85) * 100).'%;height:100%;background:var(--primary);border-radius:3px;"></div>';
        echo '</div>';
        echo '<div style="margin-top:6px;font-size:16px;color:var(--muted-foreground);">'.$cat_descs[$t_detail_type].'</div>';
        echo '</div>';
        
        echo '</div>';
        
        echo '<div style="background:var(--muted);padding:16px;border-radius:8px;font-size:16px;color:var(--muted-foreground);text-align:left;line-height:1.7;">';
        echo '<strong>🎯 '.esc_html($type).' 型膚質綜合分析與建議：</strong><br><br>';
        
        // 根據膚質型號提供綜合分析
        $analysis = $this->get_comprehensive_skin_analysis($type, $o, $s, $p, $t, $o_detail_type, $s_detail_type, $p_detail_type, $t_detail_type);
        echo $analysis;
        echo '</div>';
        echo '</div>';
        
        // 備註欄位
        echo '<div style="background:var(--card);padding:20px;border-radius:12px;border:1px solid var(--border);margin-bottom:20px;">';
        echo '<div style="font-size:18px;font-weight:700;color:var(--primary);margin-bottom:16px;border-bottom:2px solid var(--primary);padding-bottom:8px;">📝 美容師備註</div>';
        echo '<textarea id="skin-quiz-remark" style="width:100%;min-height:120px;padding:12px;border:1px solid var(--border);border-radius:var(--radius);font-size:16px;font-family:var(--font-sans);resize:vertical;background:var(--background);" placeholder="請輸入客戶的膚質狀況、保養建議、注意事項等備註資訊...">'.esc_textarea($r->remark).'</textarea>';
        echo '<div style="margin-top:12px;display:flex;gap:12px;align-items:center;">';
        echo '<button id="skin-quiz-save-remark" class="button button-primary" data-id="'.$id.'" style="padding:8px 20px;font-size:14px;">儲存備註</button>';
        echo '<span id="skin-quiz-remark-status" style="font-size:13px;color:var(--muted-foreground);"></span>';
        echo '</div>';
        echo '</div>';
        
        echo '<div style="background:var(--muted);padding:12px;border-radius:8px;font-size:16px !important;color:var(--muted-foreground);text-align:center;">';
        echo '<b>測驗日期：</b>'.date('Y-m-d', strtotime($r->created_at));
        echo '</div>';
    echo '</div>';
    exit;
    }
    
    public function ajax_save_remark() {
        if(!current_user_can('manage_options')) exit;
        global $wpdb;
        $id = intval($_POST['id']);
        $remark = sanitize_textarea_field($_POST['remark']);
        $table = $wpdb->prefix . 'skin_quiz_results';
        $result = $wpdb->update($table, array('remark' => $remark), array('id' => $id));
        if($result !== false) {
            wp_send_json_success('備註已儲存');
        } else {
            wp_send_json_error('儲存失敗，請重試');
        }
    }
    
    public function ajax_get_remarks_batch() {
        if(!current_user_can('manage_options')) exit;
        global $wpdb;
        $ids = array_map('intval', $_POST['ids']);
        if(empty($ids)) {
            wp_send_json_success(array());
            return;
        }
        
        $table = $wpdb->prefix . 'skin_quiz_results';
        $placeholders = implode(',', array_fill(0, count($ids), '%d'));
        $query = $wpdb->prepare("SELECT id, remark FROM $table WHERE id IN ($placeholders)", $ids);
        $results = $wpdb->get_results($query);
        
        $remarks = array();
        foreach($results as $row) {
            $remarks[$row->id] = $row->remark ?: '';
        }
        
        wp_send_json_success($remarks);
    }
    
    // 題目管理頁面
    public function render_questions_page() {
        try {
        global $wpdb;
        $table = $wpdb->prefix . 'skin_quiz_questions';
            
            // 檢查資料表是否存在
            $table_exists = $wpdb->get_var("SHOW TABLES LIKE '$table'") == $table;
            if (!$table_exists) {
                echo '<div class="skin-quiz-admin-wrap">';
                echo '<div class="wrap">';
                echo '<h1 style="font-size: 2.5rem !important; font-weight: 700 !important; color: var(--primary) !important; margin-bottom: 2rem !important; text-align: center !important;">題目管理</h1>';
                echo '<div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; border: 1px solid #f5c6cb; margin: 20px 0;">';
                echo '<strong>❌ 錯誤：題目資料表不存在</strong><br>';
                echo '請檢查外掛是否正確啟用，或重新啟用外掛。<br>';
                echo '資料表名稱：' . $table;
                echo '</div>';
                echo '</div>';
                echo '</div>';
                return;
            }
            
        $questions = $wpdb->get_results("SELECT * FROM $table ORDER BY category_key, question_order");
        
            if ($wpdb->last_error) {
        echo '<div class="skin-quiz-admin-wrap">';
        echo '<div class="wrap">';
        echo '<h1 style="font-size: 2.5rem !important; font-weight: 700 !important; color: var(--primary) !important; margin-bottom: 2rem !important; text-align: center !important;">題目管理</h1>';
                echo '<div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; border: 1px solid #f5c6cb; margin: 20px 0;">';
                echo '<strong>❌ 資料庫錯誤：</strong><br>';
                echo $wpdb->last_error;
                echo '</div>';
                echo '</div>';
                echo '</div>';
                return;
            }
        
        echo '<div class="skin-quiz-admin-wrap">';
        echo '<div class="wrap">';
        echo '<h1 style="font-size: 2.5rem !important; font-weight: 700 !important; color: var(--primary) !important; margin-bottom: 2rem !important; text-align: center !important;">題目管理</h1>';
        
        // 統計資訊
        $total_questions = count($questions);
        $active_questions = count(array_filter($questions, function($q) { return $q->is_active; }));
        
        echo '<div style="display: flex; gap: 1rem; margin-bottom: 2rem; justify-content: center;">';
        echo '<div style="background: var(--card); padding: 1rem 2rem; border-radius: 8px; border: 1px solid var(--border); text-align: center;">';
        echo '<div style="font-size: 2rem; font-weight: 700; color: var(--primary);">' . $total_questions . '</div>';
        echo '<div style="color: var(--muted-foreground);">總題目數</div>';
        echo '</div>';
        echo '<div style="background: var(--card); padding: 1rem 2rem; border-radius: 8px; border: 1px solid var(--border); text-align: center;">';
        echo '<div style="font-size: 2rem; font-weight: 700; color: var(--success);">' . $active_questions . '</div>';
        echo '<div style="color: var(--muted-foreground);">啟用題目</div>';
        echo '</div>';
        echo '</div>';
        
        // 操作按鈕區域
        echo '<div style="margin-bottom: 2rem; text-align: center;">';
        echo '<button id="add-question-btn" class="button button-primary" style="padding: 12px 24px; font-size: 16px; font-weight: 600; margin-right: 1rem;">➕ 新增題目</button>';
        echo '<button id="bulk-actions-btn" class="button" style="padding: 12px 24px; font-size: 16px; font-weight: 600; margin-right: 1rem;">批量操作</button>';
        echo '<button id="fix-loading-btn" class="button" style="padding: 12px 24px; font-size: 16px; font-weight: 600; background: #dc3545; color: white;">🔧 修復載入問題</button>';
        echo '</div>';
        
        // 篩選器
        echo '<div style="background: var(--card); padding: 1rem; border-radius: 8px; border: 1px solid var(--border); margin-bottom: 2rem;">';
        echo '<div style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;">';
        echo '<div>';
        echo '<label style="font-weight: 600; margin-right: 0.5rem;">分類篩選：</label>';
        echo '<select id="category-filter" style="padding: 0.5rem; border: 1px solid var(--border); border-radius: 4px;">';
        echo '<option value="">全部分類</option>';
        echo '<option value="O">油脂 O/D</option>';
        echo '<option value="S">敏感 S/R</option>';
        echo '<option value="P">色素 P/N</option>';
        echo '<option value="T">緊緻/皺紋 T/W</option>';
        echo '</select>';
        echo '</div>';
        echo '<div>';
        echo '<label style="font-weight: 600; margin-right: 0.5rem;">狀態篩選：</label>';
        echo '<select id="status-filter" style="padding: 0.5rem; border: 1px solid var(--border); border-radius: 4px;">';
        echo '<option value="">全部狀態</option>';
        echo '<option value="1">啟用</option>';
        echo '<option value="0">停用</option>';
        echo '</select>';
        echo '</div>';
        echo '<div>';
        echo '<label style="font-weight: 600; margin-right: 0.5rem;">搜尋：</label>';
        echo '<input type="text" id="search-filter" placeholder="搜尋題目內容..." style="padding: 0.5rem; border: 1px solid var(--border); border-radius: 4px; width: 200px;">';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        
        // 題目列表
        echo '<div id="questions-container">';
        
        $categories = ['O' => '油脂 O/D', 'S' => '敏感 S/R', 'P' => '色素 P/N', 'T' => '緊緻/皺紋 T/W'];
        
        foreach ($categories as $key => $title) {
            echo '<div class="category-section" data-category="' . $key . '" style="margin-bottom: 3rem;">';
            echo '<h2 style="font-size: 1.5rem; font-weight: 700; color: var(--primary); margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 2px solid var(--primary); display: flex; justify-content: space-between; align-items: center;">';
            echo '<span>' . esc_html($title) . '</span>';
            echo '<span style="font-size: 1rem; color: var(--muted-foreground);">' . count(array_filter($questions, function($q) use ($key) { return $q->category_key === $key; })) . ' 題</span>';
            echo '</h2>';
            
            $category_questions = array_filter($questions, function($q) use ($key) {
                return $q->category_key === $key;
            });
            
            if (empty($category_questions)) {
                echo '<div style="text-align: center; padding: 3rem; color: var(--muted-foreground); background: var(--accent); border-radius: 8px; border: 2px dashed var(--border);">';
                echo '<div style="font-size: 3rem; margin-bottom: 1rem;">📝</div>';
                echo '<div style="font-size: 1.2rem; margin-bottom: 0.5rem;">此分類暫無題目</div>';
                echo '<div>點擊上方「新增題目」按鈕來新增第一題</div>';
                echo '</div>';
            } else {
                echo '<div class="questions-grid" style="display: grid; gap: 1rem;">';
                foreach ($category_questions as $question) {
                    // 安全地解析JSON，避免錯誤
                    $options = array();
                    $scores = array();
                    
                    if (!empty($question->options_json)) {
                        $decoded_options = json_decode($question->options_json, true);
                        if (is_array($decoded_options)) {
                            $options = $decoded_options;
                        }
                    }
                    
                    if (!empty($question->scores_json)) {
                        $decoded_scores = json_decode($question->scores_json, true);
                        if (is_array($decoded_scores)) {
                            $scores = $decoded_scores;
                        }
                    }
                    
                    echo '<div class="question-card" data-id="' . esc_attr($question->id) . '" data-category="' . esc_attr($question->category_key) . '" data-status="' . esc_attr($question->is_active) . '" style="background: var(--card); padding: 1.5rem; border-radius: 12px; border: 1px solid var(--border); transition: all 0.3s ease; position: relative;">';
                    
                    // 狀態標籤
                    echo '<div style="position: absolute; top: 1rem; right: 1rem;">';
                    echo '<span style="padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem; font-weight: 600; ' . ($question->is_active ? 'background: var(--success); color: white;' : 'background: var(--destructive); color: white;') . '">' . ($question->is_active ? '啟用' : '停用') . '</span>';
                    echo '</div>';
                    
                    // 題目標題和內容
                    echo '<div style="margin-bottom: 1rem;">';
                    echo '<div style="font-weight: 700; color: var(--primary); margin-bottom: 0.5rem; font-size: 1.1rem;">題目 ' . esc_html($question->question_order) . '</div>';
                    echo '<div style="color: var(--foreground); line-height: 1.6; max-height: 4.8em; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical;">' . esc_html($question->question_text) . '</div>';
                    echo '</div>';
                    
                    // 選項預覽
                    echo '<div style="background: var(--accent); padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">';
                    echo '<div style="font-weight: 600; color: var(--foreground); margin-bottom: 0.5rem; font-size: 0.9rem;">選項預覽 (' . count($options) . ' 個選項)：</div>';
                    foreach (array_slice($options, 0, 3) as $index => $option) {
                        $score = isset($scores[$index]) ? $scores[$index] : 0;
                        echo '<div style="display: flex; justify-content: space-between; align-items: center; padding: 0.25rem 0; font-size: 0.9rem;">';
                        echo '<span style="color: var(--foreground);">' . esc_html(substr($option, 0, 30)) . (strlen($option) > 30 ? '...' : '') . '</span>';
                        echo '<span style="font-weight: 600; color: var(--primary);">' . esc_html($score) . ' 分</span>';
                        echo '</div>';
                    }
                    if (count($options) > 3) {
                        echo '<div style="text-align: center; color: var(--muted-foreground); font-size: 0.8rem; margin-top: 0.5rem;">還有 ' . (count($options) - 3) . ' 個選項...</div>';
                    }
                    echo '</div>';
                    
                    // 操作按鈕
                    echo '<div style="display: flex; gap: 0.5rem; justify-content: flex-end;">';
                    echo '<button class="edit-question-btn button button-secondary" data-id="' . esc_attr($question->id) . '" style="padding: 8px 16px; font-size: 14px;">✏️ 編輯</button>';
                    echo '<button class="duplicate-question-btn button" data-id="' . esc_attr($question->id) . '" style="padding: 8px 16px; font-size: 14px; background: var(--accent); color: var(--foreground);">📋 複製</button>';
                    echo '<button class="delete-question-btn button" data-id="' . esc_attr($question->id) . '" style="padding: 8px 16px; font-size: 14px; background: var(--destructive); color: white;">🗑️ 刪除</button>';
                    echo '</div>';
                    
                    echo '</div>';
                }
                echo '</div>';
            }
            
            echo '</div>';
        }
        
        echo '</div>';
        echo '</div>';
        echo '</div>';
        
        // 改進的題目編輯模態框
        echo '<div id="question-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 9999; backdrop-filter: blur(4px);">';
        echo '<div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: var(--background); padding: 2rem; border-radius: 16px; width: 95%; max-width: 900px; max-height: 95vh; overflow-y: auto; box-shadow: 0 20px 40px rgba(0,0,0,0.3);">';
        
        // 模態框標題
        echo '<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; padding-bottom: 1rem; border-bottom: 2px solid var(--border);">';
        echo '<h3 id="modal-title" style="margin: 0; font-size: 1.8rem; font-weight: 700; color: var(--foreground);">新增題目</h3>';
        echo '<button id="close-modal" style="background: none; border: none; font-size: 2rem; cursor: pointer; color: var(--muted-foreground); padding: 0; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 50%; transition: background-color 0.3s;">&times;</button>';
        echo '</div>';
        
        echo '<form id="question-form">';
        echo '<input type="hidden" id="question-id" value="">';
        
        // 表單內容
        echo '<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">';
        
        // 左側：基本資訊
        echo '<div>';
        echo '<h4 style="font-size: 1.2rem; font-weight: 600; color: var(--foreground); margin-bottom: 1rem;">基本資訊</h4>';
        
        echo '<div style="margin-bottom: 1.5rem;">';
        echo '<label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--foreground);">分類：</label>';
        echo '<select id="question-category" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius); background: var(--background); font-size: 1rem;">';
        echo '<option value="">請選擇分類</option>';
        foreach ($categories as $key => $title) {
            echo '<option value="' . esc_attr($key) . '">' . esc_html($title) . '</option>';
        }
        echo '</select>';
        echo '</div>';
        
        echo '<div style="margin-bottom: 1.5rem;">';
        echo '<label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--foreground);">題目順序：</label>';
        echo '<input type="number" id="question-order" min="1" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius); background: var(--background); font-size: 1rem;">';
        echo '</div>';
        
        echo '<div style="margin-bottom: 1.5rem;">';
        echo '<label style="display: flex; align-items: center; gap: 0.5rem; font-weight: 600; color: var(--foreground);">';
        echo '<input type="checkbox" id="question-active" checked style="transform: scale(1.2);">';
        echo '啟用此題目';
        echo '</label>';
        echo '</div>';
        echo '</div>';
        
        // 右側：題目內容
        echo '<div>';
        echo '<h4 style="font-size: 1.2rem; font-weight: 600; color: var(--foreground); margin-bottom: 1rem;">題目內容</h4>';
        
        echo '<div style="margin-bottom: 1.5rem;">';
        echo '<label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--foreground);">題目文字：</label>';
        echo '<textarea id="question-text" required style="width: 100%; min-height: 120px; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius); background: var(--background); resize: vertical; font-size: 1rem; line-height: 1.5;" placeholder="請輸入題目內容..."></textarea>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        
        // 選項與配分區域
        echo '<div style="margin-bottom: 2rem;">';
        echo '<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">';
        echo '<h4 style="font-size: 1.2rem; font-weight: 600; color: var(--foreground); margin: 0;">選項與配分</h4>';
        echo '<button type="button" id="add-option-btn" style="padding: 0.5rem 1rem; background: var(--primary); color: white; border: none; border-radius: var(--radius); cursor: pointer; font-size: 0.9rem;">➕ 新增選項</button>';
        echo '</div>';
        
        echo '<div id="options-container" style="background: var(--accent); padding: 1rem; border-radius: 8px; border: 1px solid var(--border);">';
        echo '<div class="option-row" style="display: grid; grid-template-columns: 1fr 100px 80px; gap: 1rem; margin-bottom: 1rem; align-items: center;">';
        echo '<input type="text" class="option-text" placeholder="選項內容" style="padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius); background: var(--background); font-size: 1rem;">';
        echo '<input type="number" class="option-score" placeholder="配分" min="0" style="padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius); background: var(--background); font-size: 1rem;">';
        echo '<button type="button" class="remove-option-btn" style="padding: 0.75rem; background: var(--destructive); color: white; border: none; border-radius: var(--radius); cursor: pointer; font-size: 1rem;">🗑️</button>';
        echo '</div>';
        echo '</div>';
        
        echo '<div style="font-size: 0.9rem; color: var(--muted-foreground); margin-top: 0.5rem;">💡 提示：至少需要 2 個選項，配分建議使用 0-5 的整數</div>';
        echo '</div>';
        
        // 按鈕區域
        echo '<div style="display: flex; gap: 1rem; justify-content: flex-end; padding-top: 1rem; border-top: 1px solid var(--border);">';
        echo '<button type="button" id="cancel-question" style="padding: 0.75rem 1.5rem; background: var(--muted); color: var(--muted-foreground); border: none; border-radius: var(--radius); cursor: pointer; font-size: 1rem;">取消</button>';
        echo '<button type="submit" style="padding: 0.75rem 2rem; background: var(--primary); color: white; border: none; border-radius: var(--radius); cursor: pointer; font-size: 1rem; font-weight: 600;">儲存題目</button>';
        echo '</div>';
        echo '</form>';
        echo '</div>';
        echo '</div>';
        
        // 載入中指示器
        echo '<div id="loading-overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 10000; align-items: center; justify-content: center;">';
        echo '<div style="background: white; padding: 2rem; border-radius: 8px; text-align: center; box-shadow: 0 4px 20px rgba(0,0,0,0.3);">';
        echo '<div style="font-size: 2rem; margin-bottom: 1rem;">⏳</div>';
        echo '<div style="font-size: 1.1rem; color: #333;">處理中，請稍候...</div>';
        echo '</div>';
        echo '</div>';
        
        // 緊急修復按鈕
        echo '<button id="emergency-fix-btn" style="position: fixed; top: 10px; right: 10px; z-index: 10001; background: #dc3545; color: white; border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer; font-size: 12px;">🚨 緊急修復</button>';
        } catch (Exception $e) {
            echo '<div class="skin-quiz-admin-wrap">';
            echo '<div class="wrap">';
            echo '<h1 style="font-size: 2.5rem !important; font-weight: 700 !important; color: var(--primary) !important; margin-bottom: 2rem !important; text-align: center !important;">題目管理</h1>';
            echo '<div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; border: 1px solid #f5c6cb; margin: 20px 0;">';
            echo '<strong>❌ 系統錯誤：</strong><br>';
            echo $e->getMessage();
            echo '</div>';
            echo '</div>';
            echo '</div>';
        }
    }
    
    // 配分設定頁面
    public function render_scoring_page() {
        global $wpdb;
        $table = $wpdb->prefix . 'skin_quiz_scoring';
        $scoring = $wpdb->get_results("SELECT * FROM $table ORDER BY skin_type");
        
        echo '<div class="skin-quiz-admin-wrap">';
        echo '<div class="wrap">';
        echo '<h1 style="font-size: 2.5rem !important; font-weight: 700 !important; color: var(--primary) !important; margin-bottom: 2rem !important; text-align: center !important;">配分設定</h1>';
        
        // 新增配分按鈕
        echo '<div style="margin-bottom: 2rem; text-align: center;">';
        echo '<button id="add-scoring-btn" class="button button-primary" style="padding: 12px 24px; font-size: 16px; font-weight: 600;">➕ 新增配分設定</button>';
        echo '</div>';
        
        // 配分設定列表
        echo '<div style="background: var(--card); border-radius: var(--radius); box-shadow: var(--shadow); padding: 2rem; border: 1px solid var(--border);">';
        
        if (empty($scoring)) {
            echo '<div style="text-align: center; padding: 3rem; color: var(--muted-foreground);">暫無配分設定</div>';
        } else {
            foreach ($scoring as $score) {
                echo '<div style="background: var(--accent); padding: 1.5rem; border-radius: 12px; margin-bottom: 1rem; border: 1px solid var(--border);">';
                echo '<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">';
                echo '<div style="flex: 1;">';
                echo '<div style="font-weight: 700; color: var(--primary); font-size: 1.2rem; margin-bottom: 0.5rem;">' . esc_html($score->skin_type) . '</div>';
                echo '<div style="color: var(--foreground); margin-bottom: 0.5rem;">' . esc_html($score->description) . '</div>';
                echo '<div style="color: var(--muted-foreground); font-size: 0.9rem;">' . esc_html($score->advice) . '</div>';
                echo '</div>';
                echo '<div style="display: flex; gap: 0.5rem; margin-left: 1rem;">';
                echo '<button class="edit-scoring-btn button" data-id="' . esc_attr($score->id) . '" style="padding: 6px 12px; font-size: 12px;">編輯</button>';
                echo '<button class="delete-scoring-btn button" data-id="' . esc_attr($score->id) . '" style="padding: 6px 12px; font-size: 12px; background: var(--destructive); color: white;">刪除</button>';
                echo '</div>';
                echo '</div>';
                
                echo '<div style="background: var(--background); padding: 1rem; border-radius: 8px;">';
                echo '<div style="font-weight: 600; color: var(--foreground); margin-bottom: 0.5rem;">分數範圍：</div>';
                echo '<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">';
                echo '<div><strong>O (油脂)：</strong> ' . esc_html($score->o_min) . ' - ' . esc_html($score->o_max) . '</div>';
                echo '<div><strong>S (敏感)：</strong> ' . esc_html($score->s_min) . ' - ' . esc_html($score->s_max) . '</div>';
                echo '<div><strong>P (色素)：</strong> ' . esc_html($score->p_min) . ' - ' . esc_html($score->p_max) . '</div>';
                echo '<div><strong>T (緊緻)：</strong> ' . esc_html($score->t_min) . ' - ' . esc_html($score->t_max) . '</div>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
            }
        }
        
        echo '</div>';
        echo '</div>';
        echo '</div>';
        
        // 配分編輯模態框
        echo '<div id="scoring-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999;">';
        echo '<div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: var(--background); padding: 2rem; border-radius: 12px; width: 90%; max-width: 600px; max-height: 90vh; overflow-y: auto;">';
        echo '<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">';
        echo '<h3 id="scoring-modal-title" style="margin: 0; font-size: 1.5rem; font-weight: 700; color: var(--foreground);">新增配分設定</h3>';
        echo '<button id="close-scoring-modal" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--muted-foreground);">&times;</button>';
        echo '</div>';
        
        echo '<form id="scoring-form">';
        echo '<input type="hidden" id="scoring-id" value="">';
        
        echo '<div style="margin-bottom: 1.5rem;">';
        echo '<label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--foreground);">膚質類型代碼：</label>';
        echo '<input type="text" id="skin-type" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius); background: var(--background);" placeholder="例如：OSPT">';
        echo '</div>';
        
        echo '<div style="margin-bottom: 1.5rem;">';
        echo '<label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--foreground);">描述：</label>';
        echo '<input type="text" id="description" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius); background: var(--background);" placeholder="例如：油性敏感色素緊緻型">';
        echo '</div>';
        
        echo '<div style="margin-bottom: 1.5rem;">';
        echo '<label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--foreground);">建議：</label>';
        echo '<textarea id="advice" required style="width: 100%; min-height: 80px; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius); background: var(--background); resize: vertical;" placeholder="例如：控油+舒緩+美白+抗老"></textarea>';
        echo '</div>';
        
        echo '<div style="margin-bottom: 1.5rem;">';
        echo '<label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--foreground);">分數範圍：</label>';
        echo '<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">';
        echo '<div><label>O (油脂) 最小值：</label><input type="number" id="o-min" min="0" max="44" step="0.1" style="width: 100%; padding: 0.5rem; border: 1px solid var(--border); border-radius: var(--radius); background: var(--background);"></div>';
        echo '<div><label>O (油脂) 最大值：</label><input type="number" id="o-max" min="0" max="44" step="0.1" style="width: 100%; padding: 0.5rem; border: 1px solid var(--border); border-radius: var(--radius); background: var(--background);"></div>';
        echo '<div><label>S (敏感) 最小值：</label><input type="number" id="s-min" min="0" max="77" step="0.1" style="width: 100%; padding: 0.5rem; border: 1px solid var(--border); border-radius: var(--radius); background: var(--background);"></div>';
        echo '<div><label>S (敏感) 最大值：</label><input type="number" id="s-max" min="0" max="77" step="0.1" style="width: 100%; padding: 0.5rem; border: 1px solid var(--border); border-radius: var(--radius); background: var(--background);"></div>';
        echo '<div><label>P (色素) 最小值：</label><input type="number" id="p-min" min="0" max="45" step="0.1" style="width: 100%; padding: 0.5rem; border: 1px solid var(--border); border-radius: var(--radius); background: var(--background);"></div>';
        echo '<div><label>P (色素) 最大值：</label><input type="number" id="p-max" min="0" max="45" step="0.1" style="width: 100%; padding: 0.5rem; border: 1px solid var(--border); border-radius: var(--radius); background: var(--background);"></div>';
        echo '<div><label>T (緊緻) 最小值：</label><input type="number" id="t-min" min="0" max="85" step="0.1" style="width: 100%; padding: 0.5rem; border: 1px solid var(--border); border-radius: var(--radius); background: var(--background);"></div>';
        echo '<div><label>T (緊緻) 最大值：</label><input type="number" id="t-max" min="0" max="85" step="0.1" style="width: 100%; padding: 0.5rem; border: 1px solid var(--border); border-radius: var(--radius); background: var(--background);"></div>';
        echo '</div>';
        echo '</div>';
        
        echo '<div style="display: flex; gap: 1rem; justify-content: flex-end;">';
        echo '<button type="button" id="cancel-scoring" style="padding: 0.75rem 1.5rem; background: var(--muted); color: var(--muted-foreground); border: none; border-radius: var(--radius); cursor: pointer;">取消</button>';
        echo '<button type="submit" style="padding: 0.75rem 1.5rem; background: var(--primary); color: white; border: none; border-radius: var(--radius); cursor: pointer;">儲存</button>';
        echo '</div>';
        echo '</form>';
        echo '</div>';
        echo '</div>';
        
        echo '<script>
        jQuery(function($) {
            // 新增配分設定
            $("#add-scoring-btn").on("click", function() {
                $("#scoring-modal-title").text("新增配分設定");
                $("#scoring-form")[0].reset();
                $("#scoring-id").val("");
                $("#scoring-modal").show();
            });
            
            // 關閉模態框
            $("#close-scoring-modal, #cancel-scoring").on("click", function() {
                $("#scoring-modal").hide();
            });
            
            // 編輯配分設定
            $(document).on("click", ".edit-scoring-btn", function() {
                var id = $(this).data("id");
                // 這裡可以載入配分資料到表單
                $("#scoring-modal-title").text("編輯配分設定");
                $("#scoring-id").val(id);
                $("#scoring-modal").show();
            });
            
            // 刪除配分設定
            $(document).on("click", ".delete-scoring-btn", function() {
                if (confirm("確定要刪除此配分設定嗎？")) {
                    var id = $(this).data("id");
                    $.post(ajaxurl, {
                        action: "skin_quiz_delete_scoring",
                        id: id
                    }, function(response) {
                        if (response.success) {
                            location.reload();
                        } else {
                            alert("刪除失敗：" + response.data);
                        }
                    });
                }
            });
            
            // 儲存配分設定
            $("#scoring-form").on("submit", function(e) {
                e.preventDefault();
                
                var data = {
                    action: "skin_quiz_save_scoring",
                    id: $("#scoring-id").val(),
                    skin_type: $("#skin-type").val(),
                    description: $("#description").val(),
                    advice: $("#advice").val(),
                    o_min: $("#o-min").val(),
                    o_max: $("#o-max").val(),
                    s_min: $("#s-min").val(),
                    s_max: $("#s-max").val(),
                    p_min: $("#p-min").val(),
                    p_max: $("#p-max").val(),
                    t_min: $("#t-min").val(),
                    t_max: $("#t-max").val()
                };
                
                $.post(ajaxurl, data, function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        alert("儲存失敗：" + response.data);
                    }
                });
            });
        });
        </script>';
    }
    
    // AJAX 處理函數
    public function ajax_save_question() {
        try {
        if (!current_user_can('manage_options')) {
                wp_send_json_error('權限不足');
                return;
            }
            
            if (!wp_verify_nonce($_POST['nonce'], 'skin_quiz_admin_nonce')) {
                wp_send_json_error('安全驗證失敗');
                return;
        }
        
        global $wpdb;
        $table = $wpdb->prefix . 'skin_quiz_questions';
            
            // 驗證必要欄位
            if (empty($_POST['category_key']) || empty($_POST['question_text'])) {
                wp_send_json_error('請填寫所有必要欄位');
                return;
            }
        
        $data = array(
            'category_key' => sanitize_text_field($_POST['category_key']),
            'category_title' => sanitize_text_field($_POST['category_title']),
            'question_text' => sanitize_textarea_field($_POST['question_text']),
            'options_json' => sanitize_text_field($_POST['options_json']),
            'scores_json' => sanitize_text_field($_POST['scores_json']),
            'question_order' => intval($_POST['question_order']),
            'is_active' => intval($_POST['is_active'])
        );
        
        $id = intval($_POST['id']);
        
        if ($id > 0) {
            // 更新現有題目
            $result = $wpdb->update($table, $data, array('id' => $id));
                if ($result === false) {
                    wp_send_json_error('更新失敗：' . $wpdb->last_error);
                    return;
                }
        } else {
            // 新增題目
            $result = $wpdb->insert($table, $data);
                if ($result === false) {
                    wp_send_json_error('新增失敗：' . $wpdb->last_error);
                    return;
                }
        }
        
            wp_send_json_success('題目已儲存');
            
        } catch (Exception $e) {
            wp_send_json_error('系統錯誤：' . $e->getMessage());
        }
    }
    
    public function ajax_delete_question() {
        if (!current_user_can('manage_options')) {
            wp_die('權限不足');
        }
        
        if (!wp_verify_nonce($_POST['nonce'], 'skin_quiz_admin_nonce')) {
            wp_die('安全驗證失敗');
        }
        
        global $wpdb;
        $table = $wpdb->prefix . 'skin_quiz_questions';
        $id = intval($_POST['id']);
        
        $result = $wpdb->delete($table, array('id' => $id));
        
        if ($result !== false) {
            wp_send_json_success('題目已刪除');
        } else {
            wp_send_json_error('刪除失敗，請重試');
        }
    }
    
    public function ajax_save_scoring() {
        if (!current_user_can('manage_options')) {
            wp_die('權限不足');
        }
        
        if (!wp_verify_nonce($_POST['nonce'], 'skin_quiz_admin_nonce')) {
            wp_die('安全驗證失敗');
        }
        
        global $wpdb;
        $table = $wpdb->prefix . 'skin_quiz_scoring';
        
        $data = array(
            'skin_type' => sanitize_text_field($_POST['skin_type']),
            'description' => sanitize_text_field($_POST['description']),
            'advice' => sanitize_textarea_field($_POST['advice']),
            'o_min' => floatval($_POST['o_min']),
            'o_max' => floatval($_POST['o_max']),
            's_min' => floatval($_POST['s_min']),
            's_max' => floatval($_POST['s_max']),
            'p_min' => floatval($_POST['p_min']),
            'p_max' => floatval($_POST['p_max']),
            't_min' => floatval($_POST['t_min']),
            't_max' => floatval($_POST['t_max'])
        );
        
        $id = intval($_POST['id']);
        
        if ($id > 0) {
            // 更新現有配分設定
            $result = $wpdb->update($table, $data, array('id' => $id));
        } else {
            // 新增配分設定
            $result = $wpdb->insert($table, $data);
        }
        
        if ($result !== false) {
            wp_send_json_success('配分設定已儲存');
        } else {
            wp_send_json_error('儲存失敗，請重試');
        }
    }
    
    public function ajax_delete_scoring() {
        if (!current_user_can('manage_options')) {
            wp_die('權限不足');
        }
        
        global $wpdb;
        $table = $wpdb->prefix . 'skin_quiz_scoring';
        $id = intval($_POST['id']);
        
        $result = $wpdb->delete($table, array('id' => $id));
        
        if ($result !== false) {
            wp_send_json_success('配分設定已刪除');
        } else {
            wp_send_json_error('刪除失敗，請重試');
        }
    }
    
    public function ajax_get_question() {
        if (!current_user_can('manage_options')) {
            wp_die('權限不足');
        }
        
        if (!wp_verify_nonce($_POST['nonce'], 'skin_quiz_admin_nonce')) {
            wp_die('安全驗證失敗');
        }
        
        global $wpdb;
        $table = $wpdb->prefix . 'skin_quiz_questions';
        $id = intval($_POST['id']);
        
        $question = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id = %d", $id));
        
        if ($question) {
            wp_send_json_success($question);
        } else {
            wp_send_json_error('題目不存在');
        }
    }
    
    public function ajax_get_scoring() {
        if (!current_user_can('manage_options')) {
            wp_die('權限不足');
        }
        
        global $wpdb;
        $table = $wpdb->prefix . 'skin_quiz_scoring';
        $id = intval($_POST['id']);
        
        $scoring = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id = %d", $id));
        
        if ($scoring) {
            wp_send_json_success($scoring);
        } else {
            wp_send_json_error('配分設定不存在');
        }
    }
}

new Skin_Quiz_Admin();

// 新增AJAX處理
add_action('wp_ajax_skin_quiz_delete', function(){
    if(!current_user_can('manage_options')) exit;
    global $wpdb;
    $table = $wpdb->prefix . 'skin_quiz_results';
    $ids = isset($_POST['ids']) ? $_POST['ids'] : [];
    if(is_array($ids) && count($ids)>0) {
        $in = implode(',', array_map('intval', $ids));
        $wpdb->query("DELETE FROM $table WHERE id IN ($in)");
        echo 'ok';
    }
    exit;
});

add_action('wp_ajax_skin_quiz_delete_all', function(){
    if(!current_user_can('manage_options')) exit;
    global $wpdb;
    $table = $wpdb->prefix . 'skin_quiz_results';
    $wpdb->query("TRUNCATE TABLE $table");
    echo 'ok';
    exit;
}); 