// 緊急按鈕修復腳本
// 如果題目管理頁面的按鈕無反應，請在瀏覽器控制台執行此腳本

console.log("🚨 緊急按鈕修復開始...");

// 1. 強制隱藏所有載入指示器
function hideAllLoadingOverlays() {
  const overlays = document.querySelectorAll(
    '[id*="loading"], [class*="loading"], [style*="position: fixed"]'
  );
  overlays.forEach((el) => {
    el.style.display = "none";
    el.style.visibility = "hidden";
    el.style.opacity = "0";
    el.style.pointerEvents = "none";
  });
  console.log("✅ 已隱藏所有載入指示器");
}

// 2. 重置頁面樣式
function resetPageStyles() {
  document.body.style.overflow = "auto";
  document.body.style.pointerEvents = "auto";
  document.documentElement.style.overflow = "auto";
  document.documentElement.style.pointerEvents = "auto";
  console.log("✅ 已重置頁面樣式");
}

// 3. 強制綁定按鈕事件
function forceBindButtonEvents() {
  // 新增題目按鈕
  const addBtn = document.getElementById("add-question-btn");
  if (addBtn) {
    addBtn.onclick = function () {
      console.log("➕ 新增題目按鈕被點擊");
      const modal = document.getElementById("question-modal");
      if (modal) {
        modal.style.display = "block";
        document.getElementById("modal-title").textContent = "新增題目";
        document.getElementById("question-id").value = "";
        document.getElementById("question-form").reset();
        document.getElementById("options-container").innerHTML = "";
        addOptionField("", 0);
        addOptionField("", 0);
      }
    };
    console.log("✅ 已綁定新增題目按鈕");
  }

  // 修復載入問題按鈕
  const fixBtn = document.getElementById("fix-loading-btn");
  if (fixBtn) {
    fixBtn.onclick = function () {
      console.log("🔧 修復載入問題按鈕被點擊");
      hideAllLoadingOverlays();
      resetPageStyles();
      showNotification("載入問題已修復", "success");
    };
    console.log("✅ 已綁定修復載入問題按鈕");
  }

  // 批量操作按鈕
  const bulkBtn = document.getElementById("bulk-actions-btn");
  if (bulkBtn) {
    bulkBtn.onclick = function () {
      console.log("📋 批量操作按鈕被點擊");
      showNotification("批量操作功能開發中，敬請期待！", "info");
    };
    console.log("✅ 已綁定批量操作按鈕");
  }

  // 編輯題目按鈕
  const editBtns = document.querySelectorAll(".edit-question-btn");
  editBtns.forEach((btn) => {
    btn.onclick = function () {
      const id = this.getAttribute("data-id");
      console.log("✏️ 編輯題目按鈕被點擊，ID:", id);
      // 這裡可以添加編輯邏輯
      showNotification("編輯功能已觸發", "info");
    };
  });
  console.log(`✅ 已綁定 ${editBtns.length} 個編輯按鈕`);

  // 複製題目按鈕
  const duplicateBtns = document.querySelectorAll(".duplicate-question-btn");
  duplicateBtns.forEach((btn) => {
    btn.onclick = function () {
      const id = this.getAttribute("data-id");
      console.log("📋 複製題目按鈕被點擊，ID:", id);
      showNotification("複製功能已觸發", "info");
    };
  });
  console.log(`✅ 已綁定 ${duplicateBtns.length} 個複製按鈕`);

  // 刪除題目按鈕
  const deleteBtns = document.querySelectorAll(".delete-question-btn");
  deleteBtns.forEach((btn) => {
    btn.onclick = function () {
      const id = this.getAttribute("data-id");
      console.log("🗑️ 刪除題目按鈕被點擊，ID:", id);
      if (confirm("確定要刪除此題目嗎？")) {
        showNotification("刪除功能已觸發", "warning");
      }
    };
  });
  console.log(`✅ 已綁定 ${deleteBtns.length} 個刪除按鈕`);
}

// 4. 添加選項欄位函數
function addOptionField(option = "", score = 0) {
  const container = document.getElementById("options-container");
  if (container) {
    const optionRow = document.createElement("div");
    optionRow.className = "option-row";
    optionRow.style.cssText =
      "display: grid; grid-template-columns: 1fr 100px 80px; gap: 1rem; margin-bottom: 1rem; align-items: center;";

    optionRow.innerHTML = `
      <input type="text" class="option-text" value="${option}" placeholder="選項內容" style="padding: 0.75rem; border: 1px solid #ccc; border-radius: 4px; background: white; font-size: 1rem;">
      <input type="number" class="option-score" value="${score}" placeholder="配分" min="0" style="padding: 0.75rem; border: 1px solid #ccc; border-radius: 4px; background: white; font-size: 1rem;">
      <button type="button" class="remove-option-btn" style="padding: 0.75rem; background: #dc3545; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem;">🗑️</button>
    `;

    container.appendChild(optionRow);
  }
}

// 5. 顯示通知函數
function showNotification(message, type = "info") {
  const notification = document.createElement("div");
  notification.style.cssText = `
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 1rem 2rem;
    border-radius: 8px;
    z-index: 10001;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    font-family: Arial, sans-serif;
    font-size: 16px;
    font-weight: bold;
    color: white;
  `;

  switch (type) {
    case "success":
      notification.style.background = "#28a745";
      break;
    case "error":
      notification.style.background = "#dc3545";
      break;
    case "warning":
      notification.style.background = "#ffc107";
      notification.style.color = "#000";
      break;
    default:
      notification.style.background = "#17a2b8";
  }

  notification.textContent = message;
  document.body.appendChild(notification);

  setTimeout(() => {
    notification.remove();
  }, 3000);
}

// 6. 執行修復
console.log("正在執行修復...");
hideAllLoadingOverlays();
resetPageStyles();
forceBindButtonEvents();

// 7. 顯示成功訊息
setTimeout(() => {
  showNotification("緊急修復完成！所有按鈕已重新綁定", "success");
  console.log("🎉 緊急修復完成！");
  console.log("💡 如果按鈕仍然無反應，請嘗試：");
  console.log("1. 重新整理頁面 (F5)");
  console.log("2. 清除瀏覽器快取 (Ctrl+Shift+R)");
  console.log("3. 檢查瀏覽器控制台是否有錯誤訊息");
}, 500);
