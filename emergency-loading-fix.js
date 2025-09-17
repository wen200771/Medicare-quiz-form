// 緊急修復載入問題腳本
// 如果後台題目管理儀表板卡在載入畫面，請在瀏覽器控制台執行此腳本

console.log("🚨 緊急修復載入問題開始...");

// 方法1：直接隱藏載入指示器
function fixLoadingOverlay() {
  const loadingOverlay = document.getElementById("loading-overlay");
  if (loadingOverlay) {
    loadingOverlay.style.display = "none";
    loadingOverlay.style.visibility = "hidden";
    loadingOverlay.style.opacity = "0";
    loadingOverlay.style.pointerEvents = "none";
    console.log("✅ 載入指示器已隱藏");
    return true;
  }
  return false;
}

// 方法2：移除載入指示器元素
function removeLoadingOverlay() {
  const loadingOverlay = document.getElementById("loading-overlay");
  if (loadingOverlay) {
    loadingOverlay.remove();
    console.log("✅ 載入指示器已移除");
    return true;
  }
  return false;
}

// 方法3：隱藏所有可能的遮罩
function hideAllOverlays() {
  const overlays = document.querySelectorAll(
    '[style*="position: fixed"], [style*="z-index: 10000"]'
  );
  let hiddenCount = 0;

  overlays.forEach((el) => {
    if (
      el.style.display === "flex" ||
      el.style.display === "block" ||
      el.style.display === ""
    ) {
      el.style.display = "none";
      hiddenCount++;
    }
  });

  console.log(`✅ 隱藏了 ${hiddenCount} 個遮罩元素`);
  return hiddenCount > 0;
}

// 方法4：重置頁面樣式
function resetPageStyles() {
  document.body.style.overflow = "auto";
  document.body.style.pointerEvents = "auto";
  document.documentElement.style.overflow = "auto";
  console.log("✅ 頁面樣式已重置");
}

// 執行所有修復方法
console.log("正在執行修復...");

let fixed = false;

if (fixLoadingOverlay()) {
  fixed = true;
} else if (removeLoadingOverlay()) {
  fixed = true;
} else if (hideAllOverlays()) {
  fixed = true;
}

resetPageStyles();

// 顯示成功訊息
setTimeout(() => {
  const successMsg = document.createElement("div");
  successMsg.style.cssText = `
    position: fixed;
    top: 20px;
    right: 20px;
    background: #28a745;
    color: white;
    padding: 1rem 2rem;
    border-radius: 8px;
    z-index: 10001;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    font-family: Arial, sans-serif;
    font-size: 16px;
    font-weight: bold;
  `;
  successMsg.innerHTML = fixed
    ? "✅ 載入問題已修復！"
    : "⚠️ 修復完成，請檢查頁面";
  document.body.appendChild(successMsg);

  setTimeout(() => {
    successMsg.remove();
  }, 5000);
}, 500);

// 額外檢查：確保頁面可以正常互動
setTimeout(() => {
  if (document.body.style.overflow === "hidden") {
    document.body.style.overflow = "auto";
    console.log("✅ 頁面滾動已恢復");
  }
}, 1000);

console.log("🎉 修復程序完成！");
console.log("💡 如果問題仍然存在，請嘗試：");
console.log("1. 重新整理頁面 (F5)");
console.log("2. 清除瀏覽器快取 (Ctrl+Shift+R)");
console.log("3. 檢查瀏覽器控制台是否有錯誤訊息");
