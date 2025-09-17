// v1.14.1
jQuery(function ($) {
  // 檢查是否在統計頁面
  if (typeof window.skinQuizStats !== "undefined") {
    const stats = window.skinQuizStats;

    // 圖表下方自動加上說明
    function addChartDesc(id, text) {
      if ($(id).length && $(id).parent().find(".chart-desc").length === 0) {
        $(id).after(`<div class="chart-desc">${text}</div>`);
      }
    }

    // 獲取CSS變數顏色
    function getCSSVariable(name) {
      return getComputedStyle(document.documentElement)
        .getPropertyValue(name)
        .trim();
    }

    // 根據人數動態生成顏色深淺
    function generateDynamicColors(data, baseColor = "#3b82f6") {
      const maxValue = Math.max(...data);
      const minValue = Math.min(...data);
      const range = maxValue - minValue;

      return data.map((value) => {
        if (range === 0) {
          // 如果所有值都相同，使用中等深度的顏色
          return baseColor;
        }

        // 計算顏色深淺比例 (0-1)
        const ratio = (value - minValue) / range;

        // 使用 HSL 顏色空間來調整亮度
        // 將 hex 轉換為 HSL
        const hex = baseColor.replace("#", "");
        const r = parseInt(hex.substr(0, 2), 16) / 255;
        const g = parseInt(hex.substr(2, 2), 16) / 255;
        const b = parseInt(hex.substr(4, 2), 16) / 255;

        const max = Math.max(r, g, b);
        const min = Math.min(r, g, b);
        let h,
          s,
          l = (max + min) / 2;

        if (max === min) {
          h = s = 0; // achromatic
        } else {
          const d = max - min;
          s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
          switch (max) {
            case r:
              h = (g - b) / d + (g < b ? 6 : 0);
              break;
            case g:
              h = (b - r) / d + 2;
              break;
            case b:
              h = (r - g) / d + 4;
              break;
          }
          h /= 6;
        }

        // 調整亮度：人數越多，亮度越低（顏色越深）
        // 人數越少，亮度越高（顏色越淡）
        const adjustedL = Math.max(0.3, Math.min(0.8, 0.8 - ratio * 0.5));

        // 轉換回 RGB
        const hue2rgb = (p, q, t) => {
          if (t < 0) t += 1;
          if (t > 1) t -= 1;
          if (t < 1 / 6) return p + (q - p) * 6 * t;
          if (t < 1 / 2) return q;
          if (t < 2 / 3) return p + (q - p) * (2 / 3 - t) * 6;
          return p;
        };

        let r1, g1, b1;
        if (s === 0) {
          r1 = g1 = b1 = adjustedL; // achromatic
        } else {
          const q =
            adjustedL < 0.5
              ? adjustedL * (1 + s)
              : adjustedL + s - adjustedL * s;
          const p = 2 * adjustedL - q;
          r1 = hue2rgb(p, q, h + 1 / 3);
          g1 = hue2rgb(p, q, h);
          b1 = hue2rgb(p, q, h - 1 / 3);
        }

        const toHex = (c) => {
          const hex = Math.round(c * 255).toString(16);
          return hex.length === 1 ? "0" + hex : hex;
        };

        return `#${toHex(r1)}${toHex(g1)}${toHex(b1)}`;
      });
    }

    // 十二大分類分布長條圖（細分版本）
    if ($("#catBarAll").length) {
      const catLabels = [
        "非常油 (VO)",
        "輕微油 (SO)",
        "輕微乾 (SD)",
        "非常乾 (VD)",
        "非常敏感 (VS)",
        "輕微敏感 (SS)",
        "輕微耐受 (SR)",
        "非常耐受 (VR)",
        "色素沉著 (P)",
        "非色素沉著 (N)",
        "緊緻型 (T)",
        "鬆弛型 (W)",
      ];
      const catData = [
        stats.very_oily_count,
        stats.slightly_oily_count,
        stats.slightly_dry_count,
        stats.very_dry_count,
        stats.very_sensitive_count,
        stats.slightly_sensitive_count,
        stats.slightly_resistant_count,
        stats.very_resistant_count,
        stats.pigmented_count,
        stats.non_pigmented_count,
        stats.tight_count,
        stats.wrinkled_count,
      ];

      // 調試信息
      console.log("八大分類數據:", catData);
      console.log("八大分類標籤:", catLabels);
      new Chart($("#catBarAll"), {
        type: "bar",
        data: {
          labels: catLabels,
          datasets: [
            {
              label: "人數",
              data: catData,
              backgroundColor: generateDynamicColors(catData, "#3b82f6"),
              borderColor: generateDynamicColors(catData, "#3b82f6"),
              borderWidth: 1,
              borderRadius: 10,
              barPercentage: 0.6,
              categoryPercentage: 0.7,
            },
          ],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          scales: {
            y: {
              beginAtZero: true,
              ticks: {
                stepSize: 1,
                font: { size: 20, family: getCSSVariable("--font-sans") },
              },
              grid: { color: getCSSVariable("--border") },
            },
            x: {
              ticks: {
                font: { size: 20, family: getCSSVariable("--font-sans") },
              },
              grid: { color: getCSSVariable("--border") },
            },
          },
          plugins: {
            legend: { display: false },
            tooltip: {
              backgroundColor: getCSSVariable("--card"),
              titleColor: getCSSVariable("--card-foreground"),
              bodyColor: getCSSVariable("--card-foreground"),
              borderColor: getCSSVariable("--border"),
              borderWidth: 1,
              cornerRadius: 8,
              titleFont: {
                family: getCSSVariable("--font-sans"),
                size: 18,
                weight: "600",
              },
              bodyFont: { family: getCSSVariable("--font-sans"), size: 17 },
            },
          },
        },
      });
      addChartDesc("#catBarAll", "單位：人");
    }

    // 膚質類型分布圓餅圖
    if ($("#osptPie").length) {
      const labels = Object.keys(stats.type_counts);
      const data = Object.values(stats.type_counts);
      const colors = [
        getCSSVariable("--chart-1"),
        getCSSVariable("--chart-2"),
        getCSSVariable("--chart-3"),
        getCSSVariable("--chart-4"),
        getCSSVariable("--chart-5"),
        getCSSVariable("--accent"),
        getCSSVariable("--secondary"),
        getCSSVariable("--muted"),
        getCSSVariable("--primary"),
        getCSSVariable("--destructive"),
        getCSSVariable("--ring"),
        getCSSVariable("--border"),
        getCSSVariable("--input"),
        getCSSVariable("--sidebar-primary"),
        getCSSVariable("--sidebar-accent"),
        getCSSVariable("--sidebar-border"),
      ];
      new Chart($("#osptPie"), {
        type: "doughnut",
        data: {
          labels,
          datasets: [
            {
              data,
              backgroundColor: colors.slice(0, labels.length),
              borderWidth: 2,
              borderColor: getCSSVariable("--card"),
            },
          ],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: {
              backgroundColor: getCSSVariable("--card"),
              titleColor: getCSSVariable("--card-foreground"),
              bodyColor: getCSSVariable("--card-foreground"),
              borderColor: getCSSVariable("--border"),
              borderWidth: 1,
              cornerRadius: 8,
              titleFont: {
                family: getCSSVariable("--font-sans"),
                size: 18,
                weight: "600",
              },
              bodyFont: { family: getCSSVariable("--font-sans"), size: 17 },
              callbacks: {
                label: function (context) {
                  const total = context.dataset.data.reduce((a, b) => a + b, 0);
                  const percentage = ((context.parsed / total) * 100).toFixed(
                    1
                  );
                  return `${context.label}: ${context.parsed}人 (${percentage}%)`;
                },
              },
            },
          },
        },
      });
      addChartDesc("#osptPie", "單位：人");
    }

    // 年齡層分布長條圖
    if ($("#ageBar").length) {
      const ageLabels = [
        "10-14",
        "15-19",
        "20-24",
        "25-29",
        "30-34",
        "35-39",
        "40-44",
        "45-49",
        "50-54",
        "55-59",
        "60-64",
        "65+",
      ];
      const ageData = ageLabels.map((l) => stats.age_groups[l] || 0);
      new Chart($("#ageBar"), {
        type: "bar",
        data: {
          labels: ageLabels,
          datasets: [
            {
              label: "人數",
              data: ageData,
              backgroundColor: getCSSVariable("--primary"),
              borderColor: getCSSVariable("--accent"),
              borderWidth: 2,
              borderRadius: 10,
              barPercentage: 0.6,
              categoryPercentage: 0.7,
            },
          ],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          scales: {
            y: {
              beginAtZero: true,
              ticks: {
                stepSize: 1,
                font: { size: 20, family: getCSSVariable("--font-sans") },
              },
              grid: { color: getCSSVariable("--border") },
            },
            x: {
              ticks: {
                font: { size: 20, family: getCSSVariable("--font-sans") },
              },
              grid: { color: getCSSVariable("--border") },
            },
          },
          plugins: {
            legend: { display: false },
            tooltip: {
              backgroundColor: getCSSVariable("--card"),
              titleColor: getCSSVariable("--card-foreground"),
              bodyColor: getCSSVariable("--card-foreground"),
              borderColor: getCSSVariable("--border"),
              borderWidth: 1,
              cornerRadius: 8,
              titleFont: {
                family: getCSSVariable("--font-sans"),
                size: 18,
                weight: "600",
              },
              bodyFont: { family: getCSSVariable("--font-sans"), size: 17 },
            },
          },
        },
      });
      addChartDesc("#ageBar", "單位：人");
    }

    // 年齡分布圖表
    if (window.skinQuizStats && window.skinQuizStats.age_groups) {
      const ageLabels = [
        "18-24",
        "25-31",
        "32-38",
        "39-45",
        "46-52",
        "53-59",
        "60-64",
        "65-69",
        "70+",
      ];
      const ageData = ageLabels.map(
        (label) => window.skinQuizStats.age_groups[label] || 0
      );
      const ctx = document.getElementById("ageChart");
      if (ctx) {
        new Chart(ctx, {
          type: "bar",
          data: {
            labels: ageLabels,
            datasets: [
              {
                label: "人數",
                data: ageData,
                backgroundColor: "#60a5fa",
              },
            ],
          },
          options: {
            plugins: {
              legend: { display: false },
            },
            scales: {
              x: { title: { display: true, text: "年齡區間" } },
              y: {
                title: { display: true, text: "人數" },
                beginAtZero: true,
                precision: 0,
              },
            },
          },
        });
      }
    }

    // 性別分布圓餅圖
    if ($("#genderPie").length) {
      const genderLabels = Object.keys(stats.gender_counts);
      const genderData = Object.values(stats.gender_counts);
      const genderColors = window.skinQuizStats.gender_colors || [
        "#3b82f6",
        "#f472b6",
      ];
      const ctx = document.getElementById("genderChart");
      if (ctx) {
        new Chart(ctx, {
          type: "doughnut",
          data: {
            labels: ["男", "女"],
            datasets: [
              {
                data: [genderData.male || 0, genderData.female || 0],
                backgroundColor: genderColors,
              },
            ],
          },
          options: {
            plugins: {
              legend: { display: true },
            },
          },
        });
      }
      addChartDesc("#genderPie", "單位：人");
    }

    // 性別分布圖表顏色
    if (window.skinQuizStats && window.skinQuizStats.gender_counts) {
      const genderLabels = ["男", "女"];
      const genderData = [
        window.skinQuizStats.gender_counts["男"] || 0,
        window.skinQuizStats.gender_counts["女"] || 0,
      ];
      const genderColors = ["#3b82f6", "#f472b6"];
      const ctx = document.getElementById("genderChart");
      if (ctx) {
        new Chart(ctx, {
          type: "doughnut",
          data: {
            labels: genderLabels,
            datasets: [
              {
                data: genderData,
                backgroundColor: genderColors,
              },
            ],
          },
          options: {
            plugins: {
              legend: {
                display: true,
                labels: {
                  generateLabels: function (chart) {
                    return genderLabels.map((label, i) => ({
                      text: label,
                      fillStyle: genderColors[i],
                      strokeStyle: genderColors[i],
                      fontColor: genderColors[i],
                      lineWidth: 2,
                      hidden: false,
                      index: i,
                    }));
                  },
                },
              },
            },
          },
        });
      }
    }

    // 保養習慣分布圓餅圖
    if ($("#skincarePie").length) {
      const skincareLabels = Object.keys(stats.skincare_counts);
      const skincareData = Object.values(stats.skincare_counts);
      const skincareColors = [
        getCSSVariable("--chart-1"),
        getCSSVariable("--chart-2"),
      ];
      new Chart($("#skincarePie"), {
        type: "doughnut",
        data: {
          labels: skincareLabels,
          datasets: [
            {
              data: skincareData,
              backgroundColor: skincareColors.slice(0, skincareLabels.length),
              borderWidth: 2,
              borderColor: getCSSVariable("--card"),
            },
          ],
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          plugins: {
            legend: {
              position: "bottom",
              labels: {
                padding: 24,
                usePointStyle: true,
                font: {
                  size: 16,
                  weight: "600",
                  family: getCSSVariable("--font-sans"),
                },
                color: getCSSVariable("--foreground"),
              },
            },
            tooltip: {
              backgroundColor: getCSSVariable("--card"),
              titleColor: getCSSVariable("--card-foreground"),
              bodyColor: getCSSVariable("--card-foreground"),
              borderColor: getCSSVariable("--border"),
              borderWidth: 1,
              cornerRadius: 8,
              titleFont: {
                family: getCSSVariable("--font-sans"),
                size: 14,
                weight: "600",
              },
              bodyFont: { family: getCSSVariable("--font-sans"), size: 13 },
              callbacks: {
                label: function (context) {
                  const total = context.dataset.data.reduce((a, b) => a + b, 0);
                  const percentage = ((context.parsed / total) * 100).toFixed(
                    1
                  );
                  return `${context.label}: ${context.parsed}人 (${percentage}%)`;
                },
              },
            },
          },
        },
      });
      addChartDesc("#skincarePie", "單位：人");
    }
  } // 結束統計頁面相關代碼

  // 美化表格樣式
  $(".widefat").addClass("skin-quiz-table");

  // 勾選、全選、刪除所選、全部刪除
  $(document).on("change", "#skin-quiz-select-all", function () {
    $(".skin-quiz-row-checkbox").prop("checked", this.checked);
  });
  $(document).on("click", "#skin-quiz-delete-selected", function () {
    var ids = $(".skin-quiz-row-checkbox:checked")
      .map(function () {
        return this.value;
      })
      .get();
    if (ids.length === 0) {
      alert("請先勾選要刪除的資料");
      return;
    }
    if (!confirm("確定要刪除所選資料？")) return;
    $.post(
      skinQuizAdmin.ajaxurl,
      { action: "skin_quiz_delete", ids: ids, nonce: skinQuizAdmin.nonce },
      function (res) {
        location.reload();
      }
    );
  });
  $(document).on("click", "#skin-quiz-delete-all", function () {
    if (!confirm("確定要刪除全部資料？此操作無法還原！")) return;
    $.post(
      skinQuizAdmin.ajaxurl,
      { action: "skin_quiz_delete_all", nonce: skinQuizAdmin.nonce },
      function (res) {
        location.reload();
      }
    );
  });

  // 題目管理功能
  $(document).ready(function () {
    console.log("🔧 題目管理JavaScript已載入");

    // 緊急修復：確保載入指示器在頁面載入完成後隱藏
    forceHideLoading(); // 立即隱藏

    setTimeout(function () {
      forceHideLoading();
    }, 100);

    setTimeout(function () {
      forceHideLoading();
    }, 500);

    // 額外安全措施：多次嘗試隱藏載入指示器
    setTimeout(function () {
      forceHideLoading();
    }, 1000);

    setTimeout(function () {
      forceHideLoading();
    }, 2000);

    // 最終安全措施：5秒後強制隱藏
    setTimeout(function () {
      forceHideLoading();
    }, 5000);

    // 篩選器事件
    $(document).on(
      "change",
      "#category-filter, #status-filter",
      filterQuestions
    );
    $(document).on("input", "#search-filter", filterQuestions);

    // 修復載入問題按鈕
    $(document).on("click", "#fix-loading-btn", function () {
      console.log("🔧 修復載入問題按鈕被點擊");
      forceHideLoading();
      showSuccess("載入問題已修復");
    });

    // 緊急修復按鈕
    $(document).on("click", "#emergency-fix-btn", function () {
      console.log("🚨 緊急修復按鈕被點擊");
      forceHideLoading();

      // 強制移除所有可能的遮罩
      $('[style*="position: fixed"][style*="z-index: 10000"]').hide();
      $('[style*="position: fixed"][style*="z-index: 9999"]').hide();

      // 重置頁面樣式
      $("body, html").css({
        overflow: "auto",
        "pointer-events": "auto",
      });

      showSuccess("緊急修復完成！");
    });

    // 批量操作按鈕
    $(document).on("click", "#bulk-actions-btn", function () {
      showSuccess("批量操作功能開發中，敬請期待！");
    });

    // 新增題目按鈕
    $(document).on("click", "#add-question-btn", function () {
      console.log("➕ 新增題目按鈕被點擊");
      $("#modal-title").text("新增題目");
      $("#question-id").val("");
      $("#question-form")[0].reset();
      $("#options-container").empty();
      addOptionField("", 0);
      addOptionField("", 0);
      $("#question-modal").show();
    });

    // 編輯題目按鈕
    $(document).on("click", ".edit-question-btn", function () {
      const id = $(this).data("id");
      showLoading();

      $.post(
        skinQuizAdmin.ajaxurl,
        {
          action: "skin_quiz_get_question",
          id: id,
          nonce: skinQuizAdmin.nonce,
        },
        function (response) {
          hideLoading();
          if (response.success) {
            const question = response.data;
            $("#modal-title").text("編輯題目");
            $("#question-id").val(question.id);
            $("#question-category").val(question.category_key);
            $("#question-order").val(question.question_order);
            $("#question-text").val(question.question_text);
            $("#question-active").prop("checked", question.is_active == 1);

            // 設置選項
            const options = JSON.parse(question.options_json);
            const scores = JSON.parse(question.scores_json);
            $("#options-container").empty();
            options.forEach(function (option, index) {
              addOptionField(option, scores[index] || 0);
            });

            $("#question-modal").show();
          } else {
            showError("載入題目資料失敗：" + response.data);
          }
        }
      ).fail(function () {
        hideLoading();
        showError("網路錯誤，請重試");
      });
    });

    // 複製題目按鈕
    $(document).on("click", ".duplicate-question-btn", function () {
      const id = $(this).data("id");
      showLoading();

      $.post(
        skinQuizAdmin.ajaxurl,
        {
          action: "skin_quiz_get_question",
          id: id,
          nonce: skinQuizAdmin.nonce,
        },
        function (response) {
          hideLoading();
          if (response.success) {
            const question = response.data;
            $("#modal-title").text("複製題目");
            $("#question-id").val("");
            $("#question-category").val(question.category_key);
            $("#question-order").val(parseInt(question.question_order) + 1);
            $("#question-text").val(question.question_text + " (複製)");
            $("#question-active").prop("checked", true);

            // 設置選項
            const options = JSON.parse(question.options_json);
            const scores = JSON.parse(question.scores_json);
            $("#options-container").empty();
            options.forEach(function (option, index) {
              addOptionField(option, scores[index] || 0);
            });

            $("#question-modal").show();
          } else {
            showError("載入題目資料失敗：" + response.data);
          }
        }
      ).fail(function () {
        hideLoading();
        showError("網路錯誤，請重試");
      });
    });

    // 刪除題目按鈕
    $(document).on("click", ".delete-question-btn", function () {
      const id = $(this).data("id");
      const $card = $(this).closest(".question-card");
      const questionText = $card.find("div").eq(1).text().trim();

      if (
        confirm(`確定要刪除題目「${questionText}」嗎？\n\n此操作無法復原！`)
      ) {
        showLoading();
        $.post(
          skinQuizAdmin.ajaxurl,
          {
            action: "skin_quiz_delete_question",
            id: id,
            nonce: skinQuizAdmin.nonce,
          },
          function (response) {
            hideLoading();
            if (response.success) {
              showSuccess("題目已刪除");
              $card.fadeOut(300, function () {
                $(this).remove();
                // 檢查分類是否還有題目
                const $section = $card.closest(".category-section");
                if ($section.find(".question-card").length === 0) {
                  $section.find(".questions-grid").html(`
                    <div style="text-align: center; padding: 3rem; color: var(--muted-foreground); background: var(--accent); border-radius: 8px; border: 2px dashed var(--border);">
                      <div style="font-size: 3rem; margin-bottom: 1rem;">📝</div>
                      <div style="font-size: 1.2rem; margin-bottom: 0.5rem;">此分類暫無題目</div>
                      <div>點擊上方「新增題目」按鈕來新增第一題</div>
                    </div>
                  `);
                }
              });
            } else {
              showError("刪除失敗：" + response.data);
            }
          }
        ).fail(function () {
          hideLoading();
          showError("網路錯誤，請重試");
        });
      }
    });

    // 關閉模態框
    $(document).on("click", "#close-modal, #cancel-question", function () {
      $("#question-modal").hide();
    });

    // 點擊模態框背景關閉
    $(document).on("click", "#question-modal", function (e) {
      if (e.target === this) {
        $("#question-modal").hide();
      }
    });

    // 新增選項按鈕
    $(document).on("click", "#add-option-btn", function () {
      addOptionField("", 0);
    });

    // 刪除選項按鈕
    $(document).on("click", ".remove-option-btn", function () {
      if ($(".option-row").length > 1) {
        $(this).closest(".option-row").remove();
      } else {
        showError("至少需要保留一個選項");
      }
    });

    // 題目表單提交
    $(document).on("submit", "#question-form", function (e) {
      e.preventDefault();

      // 驗證表單
      const category = $("#question-category").val();
      const order = $("#question-order").val();
      const text = $("#question-text").val().trim();

      if (!category) {
        showError("請選擇題目分類");
        return;
      }

      if (!order || order < 1) {
        showError("請輸入有效的題目順序");
        return;
      }

      if (!text) {
        showError("請輸入題目內容");
        return;
      }

      const options = [];
      const scores = [];
      $(".option-row").each(function () {
        const option = $(this).find(".option-text").val().trim();
        const score = $(this).find(".option-score").val();
        if (option) {
          options.push(option);
          scores.push(parseInt(score) || 0);
        }
      });

      if (options.length < 2) {
        showError("至少需要 2 個選項");
        return;
      }

      showLoading();
      const formData = {
        action: "skin_quiz_save_question",
        nonce: skinQuizAdmin.nonce,
        id: $("#question-id").val(),
        category_key: category,
        category_title: $("#question-category option:selected").text(),
        question_text: text,
        question_order: order,
        is_active: $("#question-active").is(":checked") ? 1 : 0,
        options_json: JSON.stringify(options),
        scores_json: JSON.stringify(scores),
      };

      console.log("📤 發送儲存請求:", formData);

      $.post(skinQuizAdmin.ajaxurl, formData, function (response) {
        hideLoading();
        console.log("📥 收到回應:", response);

        if (response.success) {
          showSuccess("題目已儲存");
          $("#question-modal").hide();
          location.reload();
        } else {
          const errorMsg = response.data || "未知錯誤";
          showError("儲存失敗：" + errorMsg);
        }
      }).fail(function (xhr, status, error) {
        hideLoading();
        console.error("❌ AJAX錯誤:", { xhr, status, error });
        showError("網路錯誤，請重試。錯誤詳情：" + error);
      });
    });

    // 配分設定功能
    // 新增配分按鈕
    $(document).on("click", "#add-scoring-btn", function () {
      $("#scoring-modal-title").text("新增配分設定");
      $("#scoring-id").val("");
      $("#scoring-form")[0].reset();
      $("#scoring-modal").show();
    });

    // 編輯配分按鈕
    $(document).on("click", ".edit-scoring-btn", function () {
      const id = $(this).data("id");
      // 這裡需要通過AJAX獲取配分資料
      $.post(
        skinQuizAdmin.ajaxurl,
        {
          action: "skin_quiz_get_scoring",
          id: id,
          nonce: skinQuizAdmin.nonce,
        },
        function (response) {
          if (response.success) {
            const scoring = response.data;
            $("#scoring-modal-title").text("編輯配分設定");
            $("#scoring-id").val(scoring.id);
            $("#skin-type").val(scoring.skin_type);
            $("#description").val(scoring.description);
            $("#advice").val(scoring.advice);
            $("#o-min").val(scoring.o_min);
            $("#o-max").val(scoring.o_max);
            $("#s-min").val(scoring.s_min);
            $("#s-max").val(scoring.s_max);
            $("#p-min").val(scoring.p_min);
            $("#p-max").val(scoring.p_max);
            $("#t-min").val(scoring.t_min);
            $("#t-max").val(scoring.t_max);

            $("#scoring-modal").show();
          }
        }
      );
    });

    // 刪除配分按鈕
    $(document).on("click", ".delete-scoring-btn", function () {
      const id = $(this).data("id");
      if (confirm("確定要刪除此配分設定嗎？")) {
        $.post(
          skinQuizAdmin.ajaxurl,
          {
            action: "skin_quiz_delete_scoring",
            id: id,
            nonce: skinQuizAdmin.nonce,
          },
          function (response) {
            if (response.success) {
              location.reload();
            } else {
              alert("刪除失敗：" + response.data);
            }
          }
        );
      }
    });

    // 關閉配分模態框
    $(document).on(
      "click",
      "#close-scoring-modal, #cancel-scoring",
      function () {
        $("#scoring-modal").hide();
      }
    );

    // 配分表單提交
    $(document).on("submit", "#scoring-form", function (e) {
      e.preventDefault();

      const formData = {
        action: "skin_quiz_save_scoring",
        nonce: skinQuizAdmin.nonce,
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
        t_max: $("#t-max").val(),
      };

      $.post(skinQuizAdmin.ajaxurl, formData, function (response) {
        if (response.success) {
          location.reload();
        } else {
          alert("儲存失敗：" + response.data);
        }
      });
    });
  });

  // 新增選項欄位函數
  function addOptionField(option = "", score = 0) {
    const optionHtml = `
      <div class="option-row" style="display: grid; grid-template-columns: 1fr 100px 80px; gap: 1rem; margin-bottom: 1rem; align-items: center;">
        <input type="text" class="option-text" value="${option}" placeholder="選項內容" style="padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius); background: var(--background); font-size: 1rem;">
        <input type="number" class="option-score" value="${score}" placeholder="配分" min="0" style="padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius); background: var(--background); font-size: 1rem;">
        <button type="button" class="remove-option-btn" style="padding: 0.75rem; background: var(--destructive); color: white; border: none; border-radius: var(--radius); cursor: pointer; font-size: 1rem;">🗑️</button>
      </div>
    `;
    $("#options-container").append(optionHtml);
  }

  // 篩選功能
  function filterQuestions() {
    const categoryFilter = $("#category-filter").val();
    const statusFilter = $("#status-filter").val();
    const searchFilter = $("#search-filter").val().toLowerCase();

    $(".question-card").each(function () {
      const $card = $(this);
      const category = $card.data("category");
      const status = $card.data("status").toString();
      const text = $card.text().toLowerCase();

      let show = true;

      // 分類篩選
      if (categoryFilter && category !== categoryFilter) {
        show = false;
      }

      // 狀態篩選
      if (statusFilter && status !== statusFilter) {
        show = false;
      }

      // 搜尋篩選
      if (searchFilter && !text.includes(searchFilter)) {
        show = false;
      }

      $card.toggle(show);
    });

    // 隱藏空的分類區塊
    $(".category-section").each(function () {
      const $section = $(this);
      const visibleCards = $section.find(".question-card:visible").length;
      $section.toggle(visibleCards > 0);
    });
  }

  // 顯示載入中
  function showLoading() {
    $("#loading-overlay").show();
  }

  // 隱藏載入中
  function hideLoading() {
    $("#loading-overlay").hide();
  }

  // 強制隱藏載入中（用於緊急情況）
  function forceHideLoading() {
    $("#loading-overlay").hide();
    // 額外安全措施：直接操作DOM
    const loadingOverlay = document.getElementById("loading-overlay");
    if (loadingOverlay) {
      loadingOverlay.style.display = "none";
      loadingOverlay.style.visibility = "hidden";
      loadingOverlay.style.opacity = "0";
      loadingOverlay.style.pointerEvents = "none";
    }

    // 隱藏所有可能的遮罩
    const overlays = document.querySelectorAll(
      '[style*="position: fixed"], [style*="z-index: 10000"]'
    );
    overlays.forEach((el) => {
      if (el.style.display === "flex" || el.style.display === "block") {
        el.style.display = "none";
      }
    });

    // 重置頁面樣式
    document.body.style.overflow = "auto";
    document.body.style.pointerEvents = "auto";
  }

  // 顯示成功訊息
  function showSuccess(message) {
    const $notification = $(`
      <div style="position: fixed; top: 20px; right: 20px; background: var(--success); color: white; padding: 1rem 2rem; border-radius: 8px; z-index: 10001; box-shadow: 0 4px 12px rgba(0,0,0,0.2);">
        ✅ ${message}
      </div>
    `);
    $("body").append($notification);
    setTimeout(() => $notification.fadeOut(() => $notification.remove()), 3000);
  }

  // 顯示錯誤訊息
  function showError(message) {
    const $notification = $(`
      <div style="position: fixed; top: 20px; right: 20px; background: var(--destructive); color: white; padding: 1rem 2rem; border-radius: 8px; z-index: 10001; box-shadow: 0 4px 12px rgba(0,0,0,0.2);">
        ❌ ${message}
      </div>
    `);
    $("body").append($notification);
    setTimeout(() => $notification.fadeOut(() => $notification.remove()), 5000);
  }
});
