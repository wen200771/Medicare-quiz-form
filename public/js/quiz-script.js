// v1.12.12
jQuery(function ($) {
  // 產生真實三字中文名字
  function generateChineseName() {
    const surnames = [
      "陳",
      "林",
      "黃",
      "張",
      "李",
      "王",
      "吳",
      "劉",
      "蔡",
      "楊",
      "許",
      "鄭",
      "謝",
      "郭",
      "洪",
      "邱",
      "曾",
      "廖",
      "賴",
      "徐",
      "周",
      "葉",
      "蘇",
      "莊",
      "呂",
      "江",
      "何",
      "蕭",
      "羅",
      "高",
      "潘",
      "簡",
      "朱",
      "鍾",
      "游",
      "彭",
      "詹",
      "胡",
      "施",
      "沈",
      "余",
      "盧",
      "梁",
      "趙",
      "顏",
      "柯",
      "翁",
      "魏",
      "孫",
      "戴",
      "范",
      "方",
      "鄧",
      "杜",
      "傅",
      "侯",
      "曹",
      "薛",
      "丁",
      "卓",
      "馬",
      "董",
      "唐",
      "藍",
      "石",
      "馮",
      "姚",
      "董",
      "連",
      "古",
      "汪",
      "田",
      "姜",
      "白",
      "鄒",
      "尤",
      "巫",
      "韓",
      "龔",
      "嚴",
      "袁",
      "鐘",
      "黎",
      "金",
      "童",
      "陸",
      "夏",
      "柳",
      "凃",
      "邵",
      "錢",
      "湯",
      "伍",
      "余",
      "鄧",
      "許",
      "何",
      "呂",
      "施",
      "張",
      "孔",
      "曹",
      "嚴",
      "華",
      "金",
      "魏",
      "陶",
      "姜",
      "戚",
      "謝",
      "鄒",
      "喻",
      "柏",
      "水",
      "竇",
      "章",
      "雲",
      "蘇",
      "潘",
      "葛",
      "奚",
      "范",
      "彭",
      "郎",
      "魯",
      "韋",
      "昌",
      "馬",
      "苗",
      "鳳",
      "花",
      "方",
      "俞",
      "任",
      "袁",
      "柳",
      "酆",
      "鮑",
      "史",
      "唐",
      "費",
      "廉",
      "岑",
      "薛",
      "雷",
      "賀",
      "倪",
      "湯",
      "滕",
      "殷",
      "羅",
      "畢",
      "郝",
      "鄔",
      "安",
      "常",
      "樂",
      "于",
      "時",
      "傅",
      "皮",
      "卞",
      "齊",
      "康",
      "伍",
      "余",
      "元",
      "卜",
      "顧",
      "孟",
      "平",
      "黃",
      "和",
      "穆",
      "蕭",
      "尹",
      "姚",
      "邵",
      "湛",
      "汪",
      "祁",
      "毛",
      "禹",
      "狄",
      "米",
      "貝",
      "明",
      "臧",
      "計",
      "伏",
      "成",
      "戴",
      "談",
      "宋",
      "茅",
      "龐",
      "熊",
      "紀",
      "舒",
      "屈",
      "項",
      "祝",
      "董",
      "梁",
      "杜",
      "阮",
      "藍",
      "閔",
      "席",
      "季",
      "麻",
      "強",
      "賈",
      "路",
      "婁",
      "危",
      "江",
      "童",
      "顏",
      "郭",
      "梅",
      "盛",
      "林",
      "刁",
      "鍾",
      "徐",
      "邱",
      "駱",
      "高",
      "夏",
      "蔡",
      "田",
      "樊",
      "胡",
      "凌",
      "霍",
      "虞",
      "萬",
      "支",
      "柯",
      "昝",
      "管",
      "盧",
      "莫",
      "經",
      "房",
      "裘",
      "繆",
      "干",
      "解",
      "應",
      "宗",
      "丁",
      "宣",
      "賁",
      "鄧",
      "郁",
      "單",
      "杭",
      "洪",
      "包",
      "諸",
      "左",
      "石",
      "崔",
      "吉",
      "鈕",
      "龔",
      "程",
      "嵇",
      "邢",
      "滑",
      "裴",
      "陸",
      "榮",
      "翁",
      "荀",
      "羊",
      "於",
      "惠",
      "甄",
      "曲",
      "家",
      "封",
      "芮",
      "羿",
      "儲",
      "靳",
      "汲",
      "邴",
      "糜",
      "松",
      "井",
      "段",
      "富",
      "巫",
      "烏",
      "焦",
      "巴",
      "弓",
      "牧",
      "隗",
      "山",
      "谷",
      "車",
      "侯",
      "宓",
      "蓬",
      "全",
      "郗",
      "班",
      "仰",
      "秋",
      "仲",
      "伊",
      "宮",
      "寧",
      "仇",
      "欒",
      "暴",
      "甘",
      "鈄",
      "厲",
      "戎",
      "祖",
      "武",
      "符",
      "劉",
      "景",
      "詹",
      "束",
      "龍",
      "葉",
      "幸",
      "司",
      "韶",
      "郜",
      "黎",
      "薊",
      "薄",
      "印",
      "宿",
      "白",
      "懷",
      "蒲",
      "邰",
      "從",
      "鄂",
      "索",
      "咸",
      "籍",
      "賴",
      "卓",
      "藺",
      "屠",
      "蒙",
      "池",
      "喬",
      "陰",
      "郁",
      "胥",
      "能",
      "蒼",
      "雙",
      "聞",
      "莘",
      "黨",
      "翟",
      "譚",
      "貢",
      "勞",
      "逄",
      "姬",
      "申",
      "扶",
      "堵",
      "冉",
      "宰",
      "酈",
      "雍",
      "舄",
      "璩",
      "桑",
      "桂",
      "濮",
      "牛",
      "壽",
      "通",
      "邊",
      "扈",
      "燕",
      "冀",
      "郟",
      "浦",
      "尚",
      "農",
      "溫",
      "別",
      "莊",
      "晏",
      "柴",
      "瞿",
      "閻",
      "充",
      "慕",
      "連",
      "茹",
      "習",
      "宦",
      "艾",
      "魚",
      "容",
      "向",
      "古",
      "易",
      "慎",
      "戈",
      "廖",
      "庾",
      "終",
      "暨",
      "居",
      "衡",
      "步",
      "都",
      "耿",
      "滿",
      "弘",
      "匡",
      "國",
      "文",
      "寇",
      "廣",
      "祿",
      "闕",
      "東",
      "歐",
      "殳",
      "沃",
      "利",
      "蔚",
      "越",
      "夔",
      "隆",
      "師",
      "鞏",
      "厙",
      "聶",
      "晁",
      "勾",
      "敖",
      "融",
      "冷",
      "訾",
      "辛",
      "闞",
      "那",
      "簡",
      "饒",
      "空",
      "曾",
      "毋",
      "沙",
      "乜",
      "養",
      "鞠",
      "須",
      "豐",
      "巢",
      "關",
      "蒯",
      "相",
      "查",
      "後",
      "荊",
      "紅",
      "游",
      "竺",
      "權",
      "逯",
      "蓋",
      "益",
      "桓",
      "公",
      "万",
      "俟",
      "司",
      "馬",
      "上",
      "官",
      "歐",
      "陽",
      "夏",
      "侯",
      "諸",
      "葛",
      "聞",
      "人",
      "東",
      "方",
      "赫",
      "連",
      "皇",
      "甫",
      "尉",
      "遲",
      "公",
      "羊",
      "澹",
      "台",
      "公",
      "冶",
      "宗",
      "政",
      "濮",
      "陽",
      "淳",
      "于",
      "單",
      "于",
      "太",
      "叔",
      "申",
      "屠",
      "公",
      "孫",
      "仲",
      "孫",
      "軒",
      "轅",
      "令",
      "狐",
      "鍾",
      "離",
      "宇",
      "文",
      "長",
      "孫",
      "慕",
      "容",
      "鮮",
      "于",
      "閭",
      "丘",
      "司",
      "徒",
      "司",
      "空",
      "亓",
      "官",
      "司",
      "寇",
      "仉",
      "督",
      "子",
      "車",
      "顓",
      "孫",
      "端",
      "木",
      "巫",
      "馬",
      "公",
      "西",
      "漆",
      "雕",
      "樂",
      "正",
      "壤",
      "駟",
      "公",
      "良",
      "拓",
      "跋",
      "夾",
      "谷",
      "晉",
      "楚",
      "閆",
      "法",
      "汝",
      "鄢",
      "涂",
      "欽",
      "段",
      "干",
      "百",
      "里",
      "東",
      "郭",
      "南",
      "門",
      "呼",
      "延",
      "歸",
      "海",
      "羊",
      "舌",
      "微",
      "生",
      "岳",
      "帥",
      "緱",
      "亢",
      "況",
      "後",
      "有",
      "琴",
      "梁",
      "丘",
      "左",
      "丘",
      "東",
      "門",
      "西",
      "門",
      "商",
      "牟",
      "佘",
      "佴",
      "伯",
      "賞",
      "南",
      "宮",
      "墨",
      "哈",
      "譙",
      "笪",
      "年",
      "愛",
      "陽",
      "佟",
      "第",
      "五",
      "言",
      "福",
      "百",
      "家",
      "姓",
      "終",
    ];
    const givenNames = [
      "志明",
      "建宏",
      "俊傑",
      "志豪",
      "志偉",
      "建志",
      "建良",
      "俊宏",
      "志強",
      "建文",
      "俊傑",
      "志明",
      "建宏",
      "俊傑",
      "志豪",
      "志偉",
      "建志",
      "建良",
      "俊宏",
      "志強",
      "建文",
      "俊傑",
      "雅婷",
      "淑芬",
      "美玲",
      "雅惠",
      "淑惠",
      "美惠",
      "雅文",
      "淑華",
      "美華",
      "雅君",
      "淑君",
      "美君",
      "雅琪",
      "淑琪",
      "美琪",
      "雅琳",
      "淑琳",
      "美琳",
      "雅芳",
      "淑芳",
      "美芳",
      "雅萍",
      "淑萍",
      "美萍",
      "雅菁",
      "淑菁",
      "美菁",
      "雅慧",
      "淑慧",
      "美慧",
      "雅雯",
      "淑雯",
      "美雯",
      "雅如",
      "淑如",
      "美如",
      "雅琪",
      "淑琪",
      "美琪",
      "雅琳",
      "淑琳",
      "美琳",
      "雅芳",
      "淑芳",
      "美芳",
      "雅萍",
      "淑萍",
      "美萍",
      "雅菁",
      "淑菁",
      "美菁",
      "雅慧",
      "淑慧",
      "美慧",
      "雅雯",
      "淑雯",
      "美雯",
      "雅如",
      "淑如",
      "美如",
      "彥廷",
      "冠廷",
      "柏廷",
      "宇廷",
      "承廷",
      "家廷",
      "建廷",
      "俊廷",
      "志廷",
      "文廷",
      "雅廷",
      "淑廷",
      "美廷",
      "慧廷",
      "雯廷",
      "如廷",
      "琪廷",
      "琳廷",
      "芳廷",
      "萍廷",
      "菁廷",
      "廷廷",
      "彥宇",
      "冠宇",
      "柏宇",
      "宇宇",
      "承宇",
      "家宇",
      "建宇",
      "俊宇",
      "志宇",
      "文宇",
      "雅宇",
      "淑宇",
      "美宇",
      "慧宇",
      "雯宇",
      "如宇",
      "琪宇",
      "琳宇",
      "芳宇",
      "萍宇",
      "菁宇",
      "宇宇",
      "彥承",
      "冠承",
      "柏承",
      "宇承",
      "承承",
      "家承",
      "建承",
      "俊承",
      "志承",
      "文承",
      "雅承",
      "淑承",
      "美承",
      "慧承",
      "雯承",
      "如承",
      "琪承",
      "琳承",
      "芳承",
      "萍承",
      "菁承",
      "承承",
      "彥家",
      "冠家",
      "柏家",
      "宇家",
      "承家",
      "家家",
      "建家",
      "俊家",
      "志家",
      "文家",
      "雅家",
      "淑家",
      "美家",
      "慧家",
      "雯家",
      "如家",
      "琪家",
      "琳家",
      "芳家",
      "萍家",
      "菁家",
      "家家",
      "彥建",
      "冠建",
      "柏建",
      "宇建",
      "承建",
      "家建",
      "建建",
      "俊建",
      "志建",
      "文建",
      "雅建",
      "淑建",
      "美建",
      "慧建",
      "雯建",
      "如建",
      "琪建",
      "琳建",
      "芳建",
      "萍建",
      "菁建",
      "建建",
      "彥俊",
      "冠俊",
      "柏俊",
      "宇俊",
      "承俊",
      "家俊",
      "建俊",
      "俊俊",
      "志俊",
      "文俊",
      "雅俊",
      "淑俊",
      "美俊",
      "慧俊",
      "雯俊",
      "如俊",
      "琪俊",
      "琳俊",
      "芳俊",
      "萍俊",
      "菁俊",
      "俊俊",
      "彥志",
      "冠志",
      "柏志",
      "宇志",
      "承志",
      "家志",
      "建志",
      "俊志",
      "志志",
      "文志",
      "雅志",
      "淑志",
      "美志",
      "慧志",
      "雯志",
      "如志",
      "琪志",
      "琳志",
      "芳志",
      "萍志",
      "菁志",
      "志志",
      "彥文",
      "冠文",
      "柏文",
      "宇文",
      "承文",
      "家文",
      "建文",
      "俊文",
      "志文",
      "文文",
      "雅文",
      "淑文",
      "美文",
      "慧文",
      "雯文",
      "如文",
      "琪文",
      "琳文",
      "芳文",
      "萍文",
      "菁文",
      "文文",
    ];

    const surname = surnames[Math.floor(Math.random() * surnames.length)];
    const givenName = givenNames[Math.floor(Math.random() * givenNames.length)];
    return surname + givenName;
  }
  // 四大分類題庫（完整版）
  const quizCategories = [
    {
      key: "O",
      title: "油脂 O/D",
      questions: [
        {
          q: "洗完臉後，不要擦任何乳液、防曬、化妝水、蜜粉或其他產品。兩到三小時後，在明亮的光線下照鏡子。你的額頭和臉頰摸起來或看起來是：",
          options: [
            "非常粗糙、脫屑或灰灰的",
            "緊繃",
            "水潤，沒有反光",
            "油亮，會反光",
          ],
        },
        {
          q: "拍照時，你的臉看起來油亮：",
          options: ["從來沒有，或從沒注意到", "有時候", "經常", "總是"],
        },
        {
          q: "擦了粉底（沒有蜜粉）兩到三小時後，你的妝看起來：",
          options: [
            "脫妝、斑駁或卡在細紋裡",
            "平滑",
            "亮亮的",
            "有條紋又油亮",
            "我不擦粉底",
          ],
        },
        {
          q: "在濕度低（冷、乾燥）的環境中，如果你沒有擦乳液或防曬，你的臉部肌膚：",
          options: [
            "感覺很乾或龜裂",
            "感覺緊繃",
            "感覺正常",
            "看起來油亮，或我從不覺得需要擦乳液",
            "不知道",
          ],
        },
        {
          q: "選擇一個有放大功能的鏡子，你能看到多少跟針頭一樣大或更大毛孔：",
          options: [
            "沒有",
            "只有T字部位（額頭和鼻子）有幾個",
            "很多",
            "超極多！",
            "不知道（注意：請再仔細看看，只有真的無法判斷時才選這個選項）",
          ],
        },
        {
          q: "你覺得你的膚質是哪種類型：",
          options: ["乾性", "中性", "混和性", "油性"],
        },
        {
          q: "當你使用會產生大量泡沫的香皂或洗面乳時，你的臉部肌膚：",
          options: [
            "感覺很乾或龜裂",
            "感覺有點乾但沒有龜裂",
            "感覺正常",
            "感覺油膩",
            "我不用香皂或其他會起泡的洗面乳。（如果是因為它們會讓你的皮膚變乾，請選「感覺很乾或龜裂」。）",
          ],
        },
        {
          q: "如果沒擦乳液，你的臉部肌膚會感到緊繃：",
          options: ["總是", "有時候", "很少", "從不"],
        },
        {
          q: "你有毛孔堵塞（黑頭或白頭粉刺）：",
          options: ["從來沒有", "很少", "有時候", "總是"],
        },
        {
          q: "你的T字部位（額頭和鼻子）會出油：",
          options: ["從來沒有", "有時候", "經常", "總是"],
        },
        {
          q: "擦完乳液2-3小時後，你的臉頰是：",
          options: [
            "非常粗糙、脫屑或灰灰的",
            "平滑",
            "有點亮亮的",
            "油亮又滑膩，或我不用乳液",
          ],
        },
      ],
    },
    {
      key: "S",
      title: "敏感 S/R",
      questions: [
        {
          q: "你的臉上會長紅紅的痘痘或疹子嗎？",
          options: ["從來沒有", "很少", "至少一個月一次", "至少一週一次"],
        },
        {
          q: "使用護膚產品（包含洗面乳、乳液、化妝水和化妝品）會讓你的臉長痘、長疹子、發癢或刺痛嗎？",
          options: [
            "從來不會",
            "很少會",
            "經常會",
            "總是會",
            "我臉上不用這些產品",
          ],
        },
        {
          q: "你曾被診斷出有痘痘肌或酒糟肌嗎？",
          options: [
            "沒有",
            "親朋好友覺得我有",
            "有",
            "有，而且很嚴重",
            "不確定",
          ],
        },
        {
          q: "如果你戴的飾品不是 14K 金，多久會長一次疹子？",
          options: ["從來沒有", "很少", "經常", "總是", "不確定"],
        },
        {
          q: "擦防曬乳會讓你的皮膚發癢、灼熱、長痘或變紅嗎？",
          options: [
            "從來不會",
            "很少會",
            "經常會",
            "總是會",
            "我從來不擦防曬乳",
          ],
        },
        {
          q: "你曾被診斷出有異位性皮膚炎、濕疹，或接觸性皮膚炎（過敏性皮疹）嗎？",
          options: [
            "沒有",
            "親朋好友覺得我有",
            "有",
            "有，而且很嚴重",
            "不確定",
          ],
        },
        {
          q: "你的戒指下方多久會長一次疹子？",
          options: ["從來沒有", "很少", "經常", "總是", "我不戴戒指"],
        },
        {
          q: "含有香料的泡泡浴、按摩油或身體乳會讓你的皮膚長痘、發癢或覺得乾燥嗎？",
          options: [
            "從來不會",
            "很少會",
            "經常會",
            "總是會",
            "我從來不用這類產品。（如果你的答案是因為這些產品會造成上述問題，請選擇「總是會」）",
          ],
        },
        {
          q: "你用飯店提供的香皂洗身體或臉會不會有問題？",
          options: [
            "可以",
            "大部分時候沒問題",
            "不行，我的皮膚會發癢、變紅或長痘",
            "我不會用，因為以前遇過太多問題",
            "我都自己帶，所以不確定",
          ],
        },
        {
          q: "你的家人曾被診斷出有異位性皮膚炎、濕疹、氣喘或過敏嗎？",
          options: [
            "沒有",
            "據我所知有一位",
            "有好幾位",
            "我的很多家人都有皮膚炎、濕疹、氣喘或過敏",
            "不確定",
          ],
        },
        {
          q: "使用有香味的洗衣精或烘衣機的靜電紙，你的皮膚會有什麼反應？",
          options: [
            "皮膚沒事",
            "皮膚感覺有點乾",
            "皮膚會癢",
            "皮膚會癢還會長疹子",
            "不確定，或我沒用過",
          ],
        },
        {
          q: "適度運動、壓力大或情緒激動（例如生氣）之後，你的臉和脖子多久會變紅？",
          options: ["從來沒有", "有時候", "經常", "總是"],
        },
        {
          q: "喝酒之後，你多久會臉紅或發熱？",
          options: [
            "從來不會",
            "有時候",
            "經常",
            "總是，或因為這個問題我才不喝酒",
            "我從來不喝酒",
          ],
        },
        {
          q: "吃辣或燙的食物、飲料之後，你多久會臉紅或發熱？",
          options: [
            "從來不會",
            "有時候",
            "經常",
            "總是",
            "我從不吃辣。（如果你的答案是因為會臉紅發熱才不吃，請選「總是」。）",
          ],
        },
        {
          q: "你的臉和鼻子上，有多少條看得見的紅色或藍色微血管？（或治療前有多少條？）",
          options: [
            "沒有",
            "很少（整張臉包含鼻子，大概一到三條）",
            "一些（整張臉包含鼻子，大概四到六條）",
            "很多（整張臉包含鼻子，超過七條）",
          ],
        },
        {
          q: "拍照時，你的臉看起來是紅的：",
          options: ["從來沒有，或我從沒注意過", "有時候", "經常", "總是"],
        },
        {
          q: "即使你沒有曬黑，也常有人問你是不是曬傷了：",
          options: [
            "從來沒有",
            "有時候",
            "經常",
            "總是",
            "我總是曬傷。（真糟糕！你需要擦防曬！）",
          ],
        },
        {
          q: "使用化妝品、防曬或護膚產品，會讓你有泛紅、發癢或腫脹的狀況：",
          options: [
            "從來沒有",
            "有時候",
            "經常",
            "總是",
            "我不用這些產品。（如果你是因為泛紅、發癢或腫脹才不用，請選擇「總是」。）",
          ],
        },
        {
          q: "你曾經被皮膚科醫生診斷出痘痘肌、酒糟肌、接觸性皮膚炎或濕疹，",
          options: ["是", "你是被其他科別的醫生診斷出這些症狀", "否"],
        },
      ],
    },
    {
      key: "P",
      title: "色素 P/N",
      questions: [
        {
          q: "你的臉上長了痘痘或內生毛髮之後，會留下黑色的疤痕嗎？",
          options: [
            "從來沒有，或我從沒注意過",
            "有時候會",
            "經常會",
            "總是會",
            "我臉上從來沒長過痘痘或內生毛髮",
          ],
        },
        {
          q: "如果你割傷自己，棕色（不是粉紅色）的痕跡會留多久？",
          options: ["一個禮拜", "幾個禮拜", "幾個月", "好幾個月"],
        },
        {
          q: "懷孕、吃避孕藥或接受荷爾蒙補充療法（HRT）之後，你的臉上長了多少塊黑斑？",
          options: [
            "沒有",
            "一塊",
            "幾塊",
            "很多",
            "這個問題不適用我。（因為我是男生，或我從未懷孕、吃避孕藥或接受荷爾蒙補充療法，或我不確定臉上是否有黑斑。）",
          ],
        },
        {
          q: "你的上嘴唇或臉頰上有沒有黑斑？或你以前有但已經去除了？",
          options: ["沒有", "不確定", "有，而且看得出來", "有，而且很明顯"],
        },
        {
          q: "曬太陽之後，你臉上的黑斑會變嚴重嗎？",
          options: [
            "我沒有黑斑",
            "不確定",
            "會稍微變嚴重",
            "會變得更嚴重",
            "我每天都擦防曬，所以從不曬黑。（如果你是因為怕長黑斑或雀斑才擦防曬，請選 *會變得更嚴重。）",
          ],
        },
        {
          q: "你有被診斷出有黃褐斑（肝斑）、淺色或深棕色、或灰色的斑點嗎？",
          options: [
            "沒有",
            "有，但已經消失了",
            "有，而且現在還有",
            "有，而且現在更嚴重",
            "不確定",
          ],
        },
        {
          q: "你的臉、胸口、背部或手臂上有沒有過小小的棕色斑點（雀斑或曬斑）？",
          options: [
            "沒有",
            "有，一些（一到十五個）",
            "有，很多（六到十五個）",
            "有，超多（超過十六個）",
          ],
        },
        {
          q: "幾個月沒曬太陽之後，第一次曬太陽時，你的皮膚會：",
          options: [
            "只會曬紅",
            "會曬紅，然後變黑",
            "會直接變黑",
            "我的皮膚本來就很黑，很難看出來有沒有變黑。（你不能選「我從來沒曬過太陽」。請回想一下你過去的經驗！）",
          ],
        },
        {
          q: "如果你連續曬太陽很多天，你的皮膚會有什麼反應？",
          options: [
            "會曬傷起水泡，但膚色不會變",
            "膚色會變淺一點",
            "膚色會變深很多",
            "我的皮膚本來就很黑，很難看出來有沒有變黑。",
            "不確定。（一樣不能選「從來沒曬過太陽」。真的非選不可，請先回想你過去的經驗。）",
          ],
        },
        {
          q: "你天生的髮色是什麼？（如果已經變白，請說變白之前的顏色，這題是跟全世界的人比喔。）",
          options: ["金色", "棕色", "黑色", "紅色"],
        },
        {
          q: "你的皮膚在曬太陽的部位有黑斑",
          options: ["是", "沒有"],
        },
      ],
    },
    {
      key: "T",
      title: "緊緻/皺紋 T/W",
      questions: [
        {
          q: "你臉上有皺紋嗎？",
          options: [
            "沒有，就算笑、皺眉或挑眉時也沒有",
            "只有我笑、皺眉或挑眉時才有",
            "有，有表情的時候很明顯，沒表情時也有一些",
            "有，就算我沒有笑、皺眉或挑眉，皺紋還是很明顯",
          ],
        },
        {
          q: "你媽媽的臉部肌膚看起來幾歲？",
          options: [
            "比她的實際年齡年輕五到十年",
            "像她的實際年齡",
            "比她的實際年齡大五歲",
            "比她的實際年齡大超過五歲",
            "不適用；我被領養，或是我不記得",
          ],
        },
        {
          q: "你爸爸的臉部肌膚看起來幾歲？",
          options: [
            "比他的實際年齡年輕五到十年",
            "像他的實際年齡",
            "比他的實際年齡大五歲",
            "比他的實際年齡大超過五歲",
            "不適用；我被領養，或是我不記得",
          ],
        },
        {
          q: "你外婆的臉部肌膚看起來幾歲？",
          options: [
            "比她的實際年齡年輕五到十年",
            "像她的實際年齡",
            "比她的實際年齡大五歲",
            "比她的實際年齡大超過五歲",
            "不適用；我被領養、從沒見過她，或是我不記得",
          ],
        },
        {
          q: "你外公的臉部肌膚看起來幾歲？",
          options: [
            "比他的實際年齡年輕五到十年",
            "像他的實際年齡",
            "比他的實際年齡大五歲",
            "比他的實際年齡大超過五歲",
            "不適用；我被領養、從沒見過他，或是我不記得",
          ],
        },
        {
          q: "你奶奶的臉部肌膚看起來幾歲？",
          options: [
            "比她的實際年齡年輕五到十年",
            "像她的實際年齡",
            "比她的實際年齡大五歲",
            "比她的實際年齡大超過五歲",
            "不適用；我被領養、從沒見過她，或是我不記得",
          ],
        },
        {
          q: "你爺爺的臉部肌膚看起來幾歲？",
          options: [
            "比他的實際年齡年輕五到十年",
            "像他的實際年齡",
            "比他的實際年齡大五歲",
            "比他的實際年齡大超過五歲",
            "不適用；我被領養、從沒見過他，或是我不記得",
          ],
        },
        {
          q: "在你的人生中，有沒有持續曬太陽超過兩個禮拜以上？如果是的話，你總共有多少年是這樣？這包含在外面玩、海邊、釣魚、打高爾夫球或其他戶外活動。",
          options: ["沒有", "一到五年", "五到十年", "超過十年"],
        },
        {
          q: "在你的人生中，有沒有每年都曬黑一兩個禮拜或更短？（對！夏天度假也算！）如果是的話，總共有多少年是這樣？",
          options: ["沒有", "一到五年", "五到十年", "超過十年"],
        },
        {
          q: "根據你住過的地方，你的皮膚每天接收到的日曬量大概有多少？",
          options: [
            "一點點；我大部分時間都住在陰天、多雲的地方",
            "一些；我住過比較多晴天的地方，但也住過一些比較陰的地方",
            "適中；我住過有日曬量的地方",
            "很多；我住過熱帶、南方或太陽很毒的地方",
          ],
        },
        {
          q: "你覺得你看起來比實際年齡幾歲？",
          options: ["年輕五到十年", "實際年齡", "大五歲以上", "大超過五年"],
        },
        {
          q: "過去五年，你多久會故意或不小心在戶外運動或其他活動中曬太陽？",
          options: ["從來沒有", "一個月一次", "一週一次", "每天"],
        },
        {
          q: "你有沒有去過日曬機（tanning bed）？",
          options: ["從來沒有", "一到五次", "五到十次", "很多次"],
        },
        {
          q: "你這輩子總共抽了幾根菸？（或暴露在二手菸下？）",
          options: [
            "沒有",
            "幾包",
            "好幾包",
            "我每天抽菸",
            "我不抽菸，但我住家、成長環境或工作場所都常有抽菸的人",
          ],
        },
        {
          q: "請形容一下你居住地的空氣污染狀況：",
          options: [
            "空氣很清新",
            "我住的地方一年大部分時間空氣都還算清新",
            "空氣有點污染",
            "空氣很污染",
          ],
        },
        {
          q: "請說一下你使用 A 酸類產品（例如 Retinol, Renova, Retin-A, Tazorac, Differin, 或 Avage）多久了？",
          options: ["很多年", "偶爾用", "年輕時長痘痘時用過一次", "從來沒有"],
        },
        {
          q: "你現在多久吃一次水果和蔬菜？",
          options: ["每餐都會吃", "一天一次", "偶爾吃", "從來不吃"],
        },
        {
          q: "在你的人生中，你的日常飲食中，水果和蔬菜佔的比例是多少？（注意：不要把新鮮現榨果汁算進去。）",
          options: ["75-100%", "25-75%", "10-25%", "0-10%"],
        },
        {
          q: "你天生的膚色是什麼？（沒有曬黑或用助曬劑的狀況下，這是跟全世界的人比喔!!）",
          options: ["深色", "中等", "黑色", "淺色"],
        },
        {
          q: "你的種族是什麼？（請選擇最符合的答案。）",
          options: [
            "非裔美國人/加勒比海人/黑人",
            "亞裔/印度裔/地中海人/其他",
            "拉丁美洲人/西班牙裔",
            "高加索人（白人）",
          ],
        },
        {
          q: "你超過65歲了嗎。",
          options: ["是", "否"],
        },
      ],
    },
  ];

  // 分數區間與型號對應（細分版本）
  function getTypeByScore(key, score) {
    if (key === "O") {
      if (score >= 34) return { code: "O", text: "非常油性", detail: "非常油" }; // 34-44分
      if (score >= 27) return { code: "O", text: "輕微油性", detail: "輕微油" }; // 27-33分
      if (score >= 17) return { code: "D", text: "輕微乾性", detail: "輕微乾" }; // 17-26分
      return { code: "D", text: "非常乾性", detail: "非常乾" }; // 11-16分
    }
    if (key === "S") {
      if (score >= 34)
        return { code: "S", text: "非常敏感", detail: "非常敏感" }; // 34-77分
      if (score >= 30)
        return { code: "S", text: "輕微敏感", detail: "輕微敏感" }; // 30-33分
      if (score >= 25)
        return { code: "R", text: "輕微耐受", detail: "輕微耐受" }; // 25-29分
      return { code: "R", text: "非常耐受", detail: "非常耐受" }; // 18-24分
    }
    if (key === "P")
      return score <= 30
        ? { code: "N", text: "非色素沉著型", detail: "非色素" } // 10-30分
        : { code: "P", text: "色素沉著型", detail: "色素" }; // 31-45分
    if (key === "T")
      return score <= 40
        ? { code: "T", text: "緊緻型", detail: "緊緻" } // 20-40分
        : { code: "W", text: "鬆弛型", detail: "鬆弛" }; // 41-85分
    return { code: "", text: "", detail: "" };
  }

  // 問卷步驟
  const quizSteps = [
    {
      type: "intro",
      title: "鮑曼16型皮膚分型測驗",
      desc: "本測試參考鮑曼（Baumann）16型皮膚分型理論設計，約5分鐘，從四大面向評估您的肌膚類型，幫助您找到最適合的保養方案與建議。",
      btn: "開始測驗",
    },
    // 四大分類題組
    ...quizCategories.map((cat, idx) => ({
      type: "quiz",
      category: cat.key,
      title: cat.title,
      questions: cat.questions,
    })),
    // 個人資料
    {
      type: "info",
      title: "個人資料",
      fields: [
        // 基本資料
        { name: "name", label: "姓名", required: true, type: "text" },
        { name: "email", label: "Email", required: true, type: "email" },
        { name: "phone", label: "電話號碼", required: false, type: "tel" },
        {
          name: "gender",
          label: "性別",
          required: false,
          type: "select",
          options: ["", "男", "女"],
        },
        {
          name: "age",
          label: "年齡",
          required: false,
          type: "number",
          min: 1,
          max: 120,
        },
        {
          name: "location",
          label: "所在地區",
          required: false,
          type: "select",
          options: [
            "",
            "台北市",
            "新北市",
            "桃園市",
            "台中市",
            "台南市",
            "高雄市",
            "基隆市",
            "新竹市",
            "新竹縣",
            "苗栗縣",
            "彰化縣",
            "南投縣",
            "雲林縣",
            "嘉義市",
            "嘉義縣",
            "屏東縣",
            "宜蘭縣",
            "花蓮縣",
            "台東縣",
            "澎湖縣",
            "金門縣",
            "連江縣",
            "其他",
          ],
        },

        // 職業與收入
        {
          name: "occupation",
          label: "職業類別",
          required: false,
          type: "select",
          options: [
            "",
            "學生",
            "上班族",
            "自由工作者",
            "家庭主婦",
            "退休人士",
            "其他",
          ],
        },
        {
          name: "income_level",
          label: "月收入範圍",
          required: false,
          type: "select",
          options: [
            "",
            "3萬以下",
            "3-5萬",
            "5-8萬",
            "8-12萬",
            "12萬以上",
            "不願透露",
          ],
        },

        // 來源渠道
        {
          name: "source",
          label: "如何得知此測驗",
          required: false,
          type: "select",
          options: [
            "",
            "朋友推薦",
            "社群媒體",
            "搜尋引擎",
            "廣告投放",
            "實體店面",
            "美容院推薦",
            "其他",
          ],
        },

        // 皮膚困擾
        {
          name: "skin_concerns",
          label: "主要皮膚困擾",
          required: false,
          type: "checkbox",
          options: [
            "痘痘",
            "粉刺",
            "黑斑",
            "皺紋",
            "乾燥",
            "敏感",
            "毛孔粗大",
            "暗沉",
            "無特別困擾",
          ],
        },
      ],
    },
    // 結果頁
    { type: "result", title: "測驗結果", desc: "" },
  ];

  let state = {
    step: 0,
    answers: {},
    info: {},
  };

  function calcScores() {
    // 每題選項分數 1~4，特殊題目需加分
    let scores = { O: 0, S: 0, P: 0, T: 0 };
    quizCategories.forEach((cat, ci) => {
      cat.questions.forEach((q, qi) => {
        const stepIdx = 1 + ci; // intro=0, O=1, S=2, P=3, T=4
        const ans = state.answers[`${stepIdx}_${qi}`];
        if (ans !== undefined) {
          // S分類第19題（加分題）
          if (cat.key === "S" && qi === cat.questions.length - 1) {
            // 選「是」加5分，選「你是被其他科別的醫生診斷出這些症狀」加2分，選「否」加0分
            if (ans === 0) {
              scores[cat.key] += 5; // 是
            } else if (ans === 1) {
              scores[cat.key] += 2; // 你是被其他科別的醫生診斷出這些症狀
            } else {
              scores[cat.key] += 0; // 否
            }
            // P分類第11題（加分題）
          } else if (cat.key === "P" && qi === cat.questions.length - 1) {
            // 選「是」加5分，選「否」加0分
            scores[cat.key] += ans === 0 ? 5 : 0;
            // T分類第21題（加分題）
          } else if (cat.key === "T" && qi === cat.questions.length - 1) {
            scores[cat.key] += ans === 0 ? 5 : 0;
          } else {
            scores[cat.key] += parseInt(ans) + 1; // 0~3 => 1~4
          }
        }
      });
    });
    return scores;
  }

  // 1. 型號說明對照表
  const ospTypeDesc = {
    OSPT: "油性、敏感性、容易色素沉著的緊致型",
    OSPW: "油性、敏感性、容易色素沉著的鬆弛型",
    OSNT: "油性、敏感性、不容易色素沉著的緊致型",
    OSNW: "油性、敏感性、不容易色素沉著的鬆弛型",
    ORPT: "油性、耐受性、容易色素沉著的緊致型",
    ORPW: "油性、耐受性、容易色素沉著的鬆弛型",
    ORNT: "油性、耐受性、不容易色素沉著的緊致型",
    ORNW: "油性、耐受性、不容易色素沉著的鬆弛型",
    DSPT: "乾性、敏感性、容易色素沉著的緊致型",
    DSPW: "乾性、敏感性、容易色素沉著的鬆弛型",
    DSNT: "乾性、敏感性、不容易色素沉著的緊致型",
    DSNW: "乾性、敏感性、不容易色素沉著的鬆弛型",
    DRPT: "乾性、耐受性、容易色素沉著的緊致型",
    DRPW: "乾性、耐受性、容易色素沉著的鬆弛型",
    DRNT: "乾性、耐受性、不容易色素沉著的緊致型",
    DRNW: "乾性、耐受性、不容易色素沉著的鬆弛型",
  };

  // 動態產生查看詳細說明按鈕連結
  function getResultDetailUrl(type) {
    const validTypes = [
      "OSPT",
      "OSPW",
      "OSNT",
      "OSNW",
      "ORPT",
      "ORPW",
      "ORNT",
      "ORNW",
      "DSPT",
      "DSPW",
      "DSNT",
      "DSNW",
      "DRPT",
      "DRPW",
      "DRNT",
      "DRNW",
    ];
    if (validTypes.includes(type)) {
      return `https://medicareoffical.com/bsti-skin-type-solutions/#${type}`;
    } else {
      return "https://medicareoffical.com/bsti-skin-type-solutions/";
    }
  }

  function render() {
    const s = quizSteps[state.step];
    let html = "";
    // 進度條（首頁和結果頁不顯示）
    if (s.type !== "intro" && s.type !== "result") {
      html +=
        '<div class="quiz-progress"><div class="quiz-progress-bar" style="width:' +
        (state.step / (quizSteps.length - 1)) * 100 +
        '%"></div></div>';
    }
    // 標題
    if (s.title && s.type !== "result") {
      if (s.type === "intro") {
        html += '<h1 class="quiz-title">' + s.title + "</h1>";
      } else if (s.type === "quiz") {
        html += '<h2 class="quiz-title">' + s.title + "</h2>";
      } else {
        html += '<div class="quiz-title">' + s.title + "</div>";
      }
    }
    // 內容
    if (s.type === "intro") {
      html += '<div class="quiz-desc">' + s.desc + "</div>";
      html += '<button class="quiz-btn quiz-next">' + s.btn + "</button>";
      // 根據後台設定決定是否顯示隨機測試按鈕
      console.log("skinQuizData:", window.skinQuizData);
      console.log(
        "enableRandomTest:",
        window.skinQuizData ? window.skinQuizData.enableRandomTest : "undefined"
      );
      console.log(
        "enableRandomQuestions:",
        window.skinQuizData
          ? window.skinQuizData.enableRandomQuestions
          : "undefined"
      );
      if (window.skinQuizData && window.skinQuizData.enableRandomTest == 1) {
        html +=
          '<button class="quiz-btn" id="quiz-random-fill" style="margin-top:10px;background:var(--muted);">隨機型號測試（測試用）</button>';
      }
      if (
        window.skinQuizData &&
        window.skinQuizData.enableRandomQuestions == 1
      ) {
        html +=
          '<button class="quiz-btn" id="quiz-random-questions" style="margin-top:10px;background:var(--secondary);">隨機填寫題目</button>';
      }
      if (window.skinQuizData && window.skinQuizData.enableBulkTest == 1) {
        html +=
          '<button class="quiz-btn" id="quiz-bulk-random-fill" style="margin-top:10px;background:var(--destructive);color:#fff;">批量隨機測試100次</button>';
      }
    } else if (s.type === "quiz") {
      s.questions.forEach((q, qi) => {
        html += '<div class="quiz-question-block">';
        html += '<div class="quiz-question">' + q.q + "</div>";
        html += '<ul class="quiz-options">';
        q.options.forEach((opt, oi) => {
          const selected =
            state.answers[`${state.step}_${qi}`] === oi ? "selected" : "";
          html += `<li class="quiz-option ${selected}" data-q="${qi}" data-o="${oi}"><input type="radio" name="q${qi}" ${
            selected ? "checked" : ""
          }/> ${opt}</li>`;
        });
        html += "</ul>";
        html += "</div>";
      });
      html +=
        '<div style="display:flex;gap:12px;justify-content:center;margin-top:16px;">';
      if (state.step > 0) {
        html +=
          '<button class="quiz-btn quiz-prev" style="background:var(--muted);">上一步</button>';
      }
      html += '<button class="quiz-btn quiz-next">下一步</button>';
      html += "</div>";
    } else if (s.type === "info") {
      html += '<form id="quiz-info-form">';

      // 分組顯示欄位
      const fieldGroups = [
        {
          title: "基本資料",
          fields: s.fields.filter((f) =>
            ["name", "email", "phone", "gender", "age", "location"].includes(
              f.name
            )
          ),
        },
        {
          title: "職業與收入",
          fields: s.fields.filter((f) =>
            ["occupation", "income_level"].includes(f.name)
          ),
        },
        {
          title: "來源渠道",
          fields: s.fields.filter((f) => ["source"].includes(f.name)),
        },

        {
          title: "皮膚困擾",
          fields: s.fields.filter((f) => ["skin_concerns"].includes(f.name)),
        },
      ];

      fieldGroups.forEach((group) => {
        if (group.fields.length > 0) {
          html += `<div class="quiz-info-group">`;
          html += `<h3 class="quiz-info-group-title">${group.title}</h3>`;

          group.fields.forEach((field) => {
            html += `<div class="quiz-info-field">`;
            html += `<label>${field.label}${field.required ? "*" : ""}</label>`;

            if (
              field.type === "text" ||
              field.type === "email" ||
              field.type === "tel" ||
              field.type === "number"
            ) {
              const value = state.info[field.name] || "";
              const required = field.required ? "required" : "";
              const min = field.min ? `min="${field.min}"` : "";
              const max = field.max ? `max="${field.max}"` : "";
              html += `<input type="${field.type}" name="${field.name}" value="${value}" ${required} ${min} ${max} class="quiz-info-input" />`;
            } else if (field.type === "select") {
              html += `<select name="${field.name}" ${
                field.required ? "required" : ""
              } class="quiz-info-input">`;
              field.options.forEach((option) => {
                const selected =
                  state.info[field.name] === option ? "selected" : "";
                html += `<option value="${option}" ${selected}>${
                  option || "請選擇"
                }</option>`;
              });
              html += `</select>`;
            } else if (field.type === "radio") {
              html += `<div class="quiz-radio-group">`;
              field.options.forEach((option) => {
                const selected =
                  state.info[field.name] === option ? "selected" : "";
                html += `<div class="quiz-radio-btn ${selected}" data-field="${field.name}" data-value="${option}">${option}</div>`;
              });
              html += `</div>`;
            } else if (field.type === "checkbox") {
              html += `<div class="quiz-checkbox-group">`;
              field.options.forEach((option) => {
                const checked = (state.info[field.name] || []).includes(option)
                  ? "checked"
                  : "";
                html += `<label class="quiz-checkbox-item"><input type="checkbox" name="${field.name}[]" value="${option}" ${checked} /> ${option}</label>`;
              });
              html += `</div>`;
            }

            html += `</div>`;
          });

          html += `</div>`;
        }
      });

      html +=
        '<div style="display:flex;gap:12px;justify-content:center;margin-top:16px;">';
      if (state.step > 0) {
        html +=
          '<button class="quiz-btn quiz-prev" type="button" style="background:var(--muted);">上一步</button>';
      }
      html += '<button class="quiz-btn" type="submit">看結果</button>';
      html += "</div>";
      html += "</form>";
    } else if (s.type === "result") {
      // 結果頁只顯示膚型，字體加大
      const scores = calcScores();
      const O = getTypeByScore("O", scores.O);
      const S = getTypeByScore("S", scores.S);
      const P = getTypeByScore("P", scores.P);
      const T = getTypeByScore("T", scores.T);
      // 修正型號生成順序：O + S + P + T
      const ospType = O.code + S.code + P.code + T.code;
      // 型號中文說明
      const ospTypeDescText = ospTypeDesc[ospType] || "";
      html += `<div class="quiz-type-main" style="font-size:38pt;font-weight:800;color:var(--primary);text-align:center;margin-bottom:12px;" title="${ospTypeDescText}">${ospType}</div>`;
      html += `<div class="quiz-desc" style="text-align:center;font-size:1.1rem;">${ospTypeDescText}</div>`;
      html += '<div class="quiz-result-cards">';
      html += `<div class="quiz-result-card">油脂（O/D）<br><b>${scores.O} / 44</b><br>${O.detail}</div>`;
      html += `<div class="quiz-result-card">敏感（S/R）<br><b>${scores.S} / 77</b><br>${S.detail}</div>`;
      html += `<div class="quiz-result-card">色素（P/N）<br><b>${scores.P} / 45</b><br>${P.detail}</div>`;
      html += `<div class="quiz-result-card">${T.detail} W/T<br><b>${scores.T} / 85</b><br>${T.detail}</div>`;
      html += "</div>";
      html += `<button class="quiz-btn" id="quiz-detail-link">查看詳細說明</button>`;
      html += `<button class="quiz-btn quiz-line-btn" id="quiz-line-group" style="margin-top: 8px; background-color: #3A4972 !important; color: white !important; border-color: #3A4972 !important;">加入LINE領取專屬解析與$500折價券</button>`;
      html += `<div style="font-size: 0.8rem; color: #666; text-align: center; margin-top: 4px;">立即將測驗結果截圖，並將結果傳送到我們的官方LINE。<br>我們將為你提供獨一無二的專屬分型解析和課程建議。更棒的是，還會送你新客限定的$500元折價券！錯過就太可惜了！</div>`;
      html +=
        '<div style="display:flex;gap:12px;margin-top:8px;"><button class="quiz-btn" id="quiz-download">下載結果截圖</button><button class="quiz-btn" id="quiz-restart">重新測驗</button></div>';
      html +=
        '<div id="quiz-submit-msg" style="margin-top:16px;color:var(--primary);font-weight:600;text-align:center;"></div>';
      if (!state._submitted) {
        $.ajax({
          url:
            window.skinQuizData && window.skinQuizData.ajaxurl
              ? window.skinQuizData.ajaxurl
              : "/wp-admin/admin-ajax.php",
          method: "POST",
          data: {
            action: "skin_quiz_submit",
            info: state.info,
            answers: state.answers,
            scores: scores,
            ospType: ospType,
          },
          success: function (res) {
            $("#quiz-submit-msg").text("✔️ 測驗結果已送出！");
            state._submitted = true;
          },
          error: function () {
            $("#quiz-submit-msg").text("❌ 結果送出失敗，請稍後再試。");
          },
        });
      }
    }
    $("#skin-quiz-app").html(html);
  }

  // 初始渲染
  render();

  // 事件
  $(document).on("click", ".quiz-prev", function () {
    if (state.step > 0) {
      state.step--;
      $("html,body").animate(
        {
          scrollTop: $("#skin-quiz-app").offset().top - getHeaderHeight() - 20,
        },
        300
      );
      render();
    }
  });

  $(document).on("click", ".quiz-next", function () {
    const s = quizSteps[state.step];
    if (s.type === "quiz") {
      let firstUnfilled = null;
      s.questions.forEach((q, qi) => {
        if (
          state.answers[`${state.step}_${qi}`] === undefined &&
          firstUnfilled === null
        )
          firstUnfilled = qi;
      });
      if (firstUnfilled !== null) {
        // 顯示紅字提醒
        const $target = $(`.quiz-question-block:eq(${firstUnfilled})`);
        if ($target.length && $target.next(".quiz-unfilled-msg").length === 0) {
          $target.after(
            '<div class="quiz-unfilled-msg" style="color:var(--destructive);font-size:15px;margin-bottom:8px;">請完成此題再繼續！</div>'
          );
        }
        // 捲動到題目，並考量固定 header 與安全間距
        if ($target.length) {
          const headerHeight = getHeaderHeight();
          $("html,body").animate(
            { scrollTop: $target.offset().top - headerHeight - 20 },
            200
          );
        }
        return;
      }
      // 清除所有紅字提醒
      $(".quiz-unfilled-msg").remove();
    }
    state.step++;
    $("html,body").animate(
      { scrollTop: $("#skin-quiz-app").offset().top - getHeaderHeight() - 20 },
      300
    );
    render();
  });
  $(document).on("click", ".quiz-option", function () {
    const qi = $(this).data("q");
    const oi = $(this).data("o");
    state.answers[`${state.step}_${qi}`] = oi;
    $(this)
      .closest(".quiz-options")
      .prev(".quiz-question")
      .next(".quiz-unfilled-msg")
      .remove();
    render();
    // 自動跳到下一題（如果不是本分類最後一題）
    const s = quizSteps[state.step];
    if (s.type === "quiz" && qi < s.questions.length - 1) {
      // focus到下一題選項
      setTimeout(() => {
        const nextQ = $(`.quiz-question-block:eq(${qi + 1})`).offset();
        if (nextQ) {
          const headerHeight = getHeaderHeight();
          $(window).scrollTop(nextQ.top - headerHeight - 20);
        }
      }, 120);
    } else if (s.type === "quiz" && qi === s.questions.length - 1) {
      // 最後一題自動點擊下一步
      setTimeout(() => {
        $(".quiz-next").trigger("click");
      }, 200);
    }
  });
  $(document).on("submit", "#quiz-info-form", function (e) {
    e.preventDefault();

    // 收集所有表單資料
    const formData = {};

    // 處理一般輸入欄位
    $(this)
      .find(
        'input[type="text"], input[type="email"], input[type="tel"], input[type="number"], select'
      )
      .each(function () {
        const name = $(this).attr("name");
        const value = $(this).val();
        if (name) {
          formData[name] = value;
        }
      });

    // 處理單選按鈕
    $(this)
      .find(".quiz-radio-btn.selected")
      .each(function () {
        const field = $(this).data("field");
        const value = $(this).data("value");
        if (field) {
          formData[field] = value;
        }
      });

    // 處理複選框
    $(this)
      .find('input[type="checkbox"]:checked')
      .each(function () {
        const name = $(this).attr("name");
        const value = $(this).val();
        if (name) {
          if (!formData[name]) {
            formData[name] = [];
          }
          formData[name].push(value);
        }
      });

    // 更新 state.info
    state.info = { ...state.info, ...formData };

    state.step++;
    render();
  });
  $(document).on("click", "#quiz-restart", function () {
    state = { step: 0, answers: {}, info: {} };
    render();
  });
  // 查看詳細說明按鈕事件
  $(document).on("click", "#quiz-detail-link", function () {
    const scores = calcScores();
    const O = getTypeByScore("O", scores.O);
    const S = getTypeByScore("S", scores.S);
    const P = getTypeByScore("P", scores.P);
    const T = getTypeByScore("T", scores.T);
    const ospType = O.code + S.code + P.code + T.code;
    const detailUrl = getResultDetailUrl(ospType);

    // 使用最可靠的方法：直接開啟帶錨點的URL
    // 讓瀏覽器自然處理錨點跳轉，避免跨域問題
    window.open(detailUrl, "_blank");

    // 顯示提示訊息
    console.log(`已開啟 ${ospType} 的詳細說明頁面`);
    console.log(`URL: ${detailUrl}`);
  });

  $(document).on("click", "#quiz-download", function () {
    console.log("截圖按鈕被點擊");

    try {
      const scores = calcScores();
      if (!scores || !scores.O || !scores.S || !scores.P || !scores.T) {
        alert("分數計算失敗，請重新測驗");
        return;
      }

      const O = getTypeByScore("O", scores.O);
      const S = getTypeByScore("S", scores.S);
      const P = getTypeByScore("P", scores.P);
      const T = getTypeByScore("T", scores.T);
      const type = O.code + S.code + P.code + T.code;

      // 創建 Canvas
      const canvas = document.createElement("canvas");
      const ctx = canvas.getContext("2d");
      canvas.width = 900;
      canvas.height = 700;

      // 白色背景
      ctx.fillStyle = "#ffffff";
      ctx.fillRect(0, 0, 900, 700);

      // 標題
      ctx.fillStyle = "#73B6E4";
      ctx.font = "bold 36px Arial";
      ctx.textAlign = "center";
      ctx.fillText("BSTI 16型肌膚分型測驗結果", 450, 60);

      // 副標題
      ctx.fillStyle = "#666666";
      ctx.font = "18px Arial";
      ctx.fillText("medicare 美科 | 肌膚管理", 450, 90);

      // 四個結果卡片
      const results = [
        {
          title: "油脂 (O/D)",
          score: `${scores.O}/44`,
          type: O.text,
        },
        {
          title: "敏感 (S/R)",
          score: `${scores.S}/77`,
          type: S.text,
        },
        {
          title: "色素 (P/N)",
          score: `${scores.P}/45`,
          type: P.text,
        },
        {
          title: "水分 (T/W)",
          score: `${scores.T}/85`,
          type: T.text,
        },
      ];

      // 計算卡片位置和大小
      const cardWidth = 200;
      const cardHeight = 150;
      const margin = 50;
      const startX = (900 - (cardWidth * 2 + margin)) / 2;
      const startY = 140;

      results.forEach((result, i) => {
        const x = startX + (i % 2) * (cardWidth + margin);
        const y = startY + Math.floor(i / 2) * (cardHeight + 30);

        // 卡片背景和邊框
        ctx.fillStyle = "#f8fafc";
        ctx.fillRect(x, y, cardWidth, cardHeight);
        ctx.strokeStyle = "#e2e8f0";
        ctx.lineWidth = 2;
        ctx.strokeRect(x, y, cardWidth, cardHeight);

        // 標題
        ctx.fillStyle = "#333333";
        ctx.font = "bold 18px Arial";
        ctx.textAlign = "center";
        ctx.fillText(result.title, x + cardWidth / 2, y + 30);

        // 分數
        ctx.fillStyle = "#73B6E4";
        ctx.font = "bold 28px Arial";
        ctx.fillText(result.score, x + cardWidth / 2, y + 70);

        // 類型
        ctx.fillStyle = "#666666";
        ctx.font = "16px Arial";
        ctx.fillText(result.type, x + cardWidth / 2, y + 100);
      });

      // 最終膚質類型
      ctx.fillStyle = "#73B6E4";
      ctx.font = "bold 32px Arial";
      ctx.textAlign = "center";
      ctx.fillText(`您的膚質類型：${type}`, 450, 520);

      // 膚質類型說明
      const typeDesc = ospTypeDesc[type] || "";
      if (typeDesc) {
        ctx.fillStyle = "#666666";
        ctx.font = "16px Arial";
        ctx.fillText(typeDesc, 450, 550);
      }

      // 時間戳
      ctx.fillStyle = "#999999";
      ctx.font = "14px Arial";
      ctx.fillText(
        `生成日期：${new Date().toLocaleDateString("zh-TW")}`,
        450,
        580
      );

      // 下載
      const link = document.createElement("a");
      link.download = "skin-quiz-result.png";
      link.href = canvas.toDataURL("image/png");
      link.click();

      console.log("截圖生成成功");
    } catch (error) {
      console.error("截圖生成失敗:", error);
      alert("截圖生成失敗：" + error.message);
    }
  });

  // 隨機填寫題目功能
  $(document).on("click", "#quiz-random-questions", function () {
    // 隨機填寫所有測驗題目
    quizCategories.forEach((cat, ci) => {
      const stepIdx = 1 + ci;
      cat.questions.forEach((q, qi) => {
        // 隨機選擇答案
        const randomAnswer = Math.floor(Math.random() * q.options.length);
        state.answers[`${stepIdx}_${qi}`] = randomAnswer;
      });
    });

    // 直接跳轉到個人資料填寫頁面
    state.step = quizSteps.length - 2; // 跳過結果頁，直接到個人資料頁
    render();

    // 顯示提示訊息
    setTimeout(() => {
      alert("已隨機填寫所有測驗題目，請填寫個人資料！");
    }, 100);
  });

  // 隨機型號測試功能
  $(document).on("click", "#quiz-random-fill", function () {
    // 確保16型都能被產生，使用更均勻的隨機選擇
    const allTypes = [
      "OSPT",
      "OSPW",
      "OSNT",
      "OSNW",
      "ORPT",
      "ORPW",
      "ORNT",
      "ORNW",
      "DSPT",
      "DSPW",
      "DSNT",
      "DSNW",
      "DRPT",
      "DRPW",
      "DRNT",
      "DRNW",
    ];

    // 使用更均勻的隨機選擇
    const type = allTypes[Math.floor(Math.random() * allTypes.length)];
    const typeMap = { O: type[0], S: type[1], P: type[2], T: type[3] };

    console.log(`隨機選擇膚質類型: ${type}`);
    console.log(
      `目標類型映射: O=${typeMap.O}, S=${typeMap.S}, P=${typeMap.P}, T=${typeMap.T}`
    );

    // 重新設計隨機產生邏輯：直接根據目標類型設定答案
    quizCategories.forEach((cat, ci) => {
      const stepIdx = 1 + ci;

      cat.questions.forEach((q, qi) => {
        let ans = 0;

        // 處理加分題
        if (cat.key === "S" && qi === cat.questions.length - 1) {
          // S分類加分題：選「是」加5分，選「否」加2分
          ans = typeMap.S === "S" ? 0 : 1; // 敏感選「是」，耐受選「否」
        } else if (cat.key === "P" && qi === cat.questions.length - 1) {
          // P分類加分題：選「是」加5分，選「否」加0分
          ans = typeMap.P === "P" ? 0 : 1; // 色素選「是」，非色素選「否」
        } else if (cat.key === "T" && qi === cat.questions.length - 1) {
          // T分類加分題：選「是」加5分，選「否」加0分
          ans = typeMap.T === "W" ? 0 : 1; // 鬆弛選「是」，緊緻選「否」
        } else {
          // 一般題目：使用更精確的隨機選擇
          if (cat.key === "O") {
            if (typeMap.O === "O") {
              // 油性：70%機率選高分選項(2-3)，30%機率選低分選項(0-1)
              ans =
                Math.random() < 0.7
                  ? Math.floor(Math.random() * 2) + 2
                  : Math.floor(Math.random() * 2);
            } else {
              // 乾性：70%機率選低分選項(0-1)，30%機率選高分選項(2-3)
              ans =
                Math.random() < 0.7
                  ? Math.floor(Math.random() * 2)
                  : Math.floor(Math.random() * 2) + 2;
            }
          } else if (cat.key === "S") {
            if (typeMap.S === "S") {
              // 敏感：70%機率選高分選項(2-3)，30%機率選低分選項(0-1)
              ans =
                Math.random() < 0.7
                  ? Math.floor(Math.random() * 2) + 2
                  : Math.floor(Math.random() * 2);
            } else {
              // 耐受：90%機率選低分選項(0-1)，10%機率選高分選項(2-3)
              // 因為S分類需要 ≤ 29分，但最低分是20分，所以需要極強的偏向性
              ans =
                Math.random() < 0.9
                  ? Math.floor(Math.random() * 2)
                  : Math.floor(Math.random() * 2) + 2;
            }
          } else if (cat.key === "P") {
            if (typeMap.P === "P") {
              // 色素：70%機率選高分選項(2-3)，30%機率選低分選項(0-1)
              ans =
                Math.random() < 0.7
                  ? Math.floor(Math.random() * 2) + 2
                  : Math.floor(Math.random() * 2);
            } else {
              // 非色素：70%機率選低分選項(0-1)，30%機率選高分選項(2-3)
              ans =
                Math.random() < 0.7
                  ? Math.floor(Math.random() * 2)
                  : Math.floor(Math.random() * 2) + 2;
            }
          } else if (cat.key === "T") {
            if (typeMap.T === "W") {
              // 鬆弛：70%機率選高分選項(2-3)，30%機率選低分選項(0-1)
              ans =
                Math.random() < 0.7
                  ? Math.floor(Math.random() * 2) + 2
                  : Math.floor(Math.random() * 2);
            } else {
              // 緊緻：70%機率選低分選項(0-1)，30%機率選高分選項(2-3)
              ans =
                Math.random() < 0.7
                  ? Math.floor(Math.random() * 2)
                  : Math.floor(Math.random() * 2) + 2;
            }
          }
        }

        state.answers[`${stepIdx}_${qi}`] = ans;
      });
    });
    // 年齡隨機產生於 18~70 歲區間，調整機率讓年輕族群更多
    const ageRanges = [
      { min: 18, max: 24, weight: 25 }, // 18-24歲，25%機率
      { min: 25, max: 31, weight: 20 }, // 25-31歲，20%機率
      { min: 32, max: 38, weight: 15 }, // 32-38歲，15%機率
      { min: 39, max: 45, weight: 15 }, // 39-45歲，15%機率
      { min: 46, max: 52, weight: 10 }, // 46-52歲，10%機率
      { min: 53, max: 59, weight: 8 }, // 53-59歲，8%機率
      { min: 60, max: 64, weight: 4 }, // 60-64歲，4%機率
      { min: 65, max: 69, weight: 2 }, // 65-69歲，2%機率
      { min: 70, max: 70, weight: 1 }, // 70歲，1%機率
    ];

    // 根據權重隨機選擇年齡區間
    const totalWeight = ageRanges.reduce((sum, range) => sum + range.weight, 0);
    let randomWeight = Math.random() * totalWeight;
    let selectedRange = ageRanges[0];

    for (const range of ageRanges) {
      randomWeight -= range.weight;
      if (randomWeight <= 0) {
        selectedRange = range;
        break;
      }
    }

    // 在選定的區間內隨機選擇年齡
    const age =
      selectedRange.min +
      Math.floor(Math.random() * (selectedRange.max - selectedRange.min + 1));
    state.info = {
      name: generateChineseName(),
      email: "type" + type + "@test.com",
      phone: "09" + Math.floor(Math.random() * 90000000 + 10000000),
      gender: ["男", "女"][Math.floor(Math.random() * 2)],
      age: age,
      location: [
        "台北市",
        "新北市",
        "桃園市",
        "台中市",
        "台南市",
        "高雄市",
        "其他",
      ][Math.floor(Math.random() * 7)],
      occupation: [
        "學生",
        "上班族",
        "自由工作者",
        "家庭主婦",
        "退休人士",
        "其他",
      ][Math.floor(Math.random() * 6)],
      income_level: [
        "3萬以下",
        "3-5萬",
        "5-8萬",
        "8-12萬",
        "12萬以上",
        "不願透露",
      ][Math.floor(Math.random() * 6)],
      source: [
        "朋友推薦",
        "社群媒體",
        "搜尋引擎",
        "廣告投放",
        "實體店面",
        "美容院推薦",
        "其他",
      ][Math.floor(Math.random() * 7)],

      skin_concerns: (() => {
        const concerns = [
          "痘痘",
          "粉刺",
          "黑斑",
          "皺紋",
          "乾燥",
          "敏感",
          "毛孔粗大",
          "暗沉",
          "無特別困擾",
        ];
        const selected = [];
        const count = Math.floor(Math.random() * 3) + 1; // 1-3個困擾
        for (let i = 0; i < count; i++) {
          const concern = concerns[Math.floor(Math.random() * concerns.length)];
          if (!selected.includes(concern)) {
            selected.push(concern);
          }
        }
        return selected;
      })(),
    };
    state.step = quizSteps.length - 1;
    state._submitted = false;

    // 調試：檢查最終計算的類型
    const finalScores = calcScores();
    const finalO = getTypeByScore("O", finalScores.O);
    const finalS = getTypeByScore("S", finalScores.S);
    const finalP = getTypeByScore("P", finalScores.P);
    const finalT = getTypeByScore("T", finalScores.T);
    const finalType = finalO.code + finalS.code + finalP.code + finalT.code;

    console.log(`目標類型: ${type}`);
    console.log(
      `實際分數: O=${finalScores.O}, S=${finalScores.S}, P=${finalScores.P}, T=${finalScores.T}`
    );
    console.log(`實際類型: ${finalType}`);
    console.log(`類型匹配: ${type === finalType ? "成功" : "失敗"}`);

    render();
  });

  // 1. 設定 header 高度
  function getHeaderHeight() {
    const headerEl = document.querySelector("header");
    const adminBarEl = document.getElementById("wpadminbar");
    const headerHeight = headerEl ? headerEl.offsetHeight : 60;
    const adminBarHeight = adminBarEl ? adminBarEl.offsetHeight : 0;
    const safeGap = 74; // 原 24，再加 50px，讓題目更靠下
    return headerHeight + adminBarHeight + safeGap;
  }

  // LINE群組按鈕事件
  $(document).on("click", "#quiz-line-group", function () {
    window.open("https://lin.ee/wfHbgMJ", "_blank");
  });

  // 單選按鈕事件
  $(document).on("click", ".quiz-radio-btn", function () {
    const field = $(this).data("field");
    $(`.quiz-radio-btn[data-field="${field}"]`).removeClass("selected");
    $(this).addClass("selected");
  });

  // 批量隨機產生100次
  $(document).on("click", "#quiz-bulk-random-fill", function () {
    if (
      !confirm(
        "確定要批量產生100次隨機測試結果嗎？這將會提交100筆測試資料到資料庫。"
      )
    ) {
      return;
    }

    const button = $(this);
    const originalText = button.text();
    button.text("產生中...").prop("disabled", true);

    let completed = 0;
    const total = 100;

    function submitOne() {
      // 隨機選擇膚質類型
      const allTypes = [
        "OSPT",
        "OSPW",
        "OSNT",
        "OSNW",
        "ORPT",
        "ORPW",
        "ORNT",
        "ORNW",
        "DSPT",
        "DSPW",
        "DSNT",
        "DSNW",
        "DRPT",
        "DRPW",
        "DRNT",
        "DRNW",
      ];
      const type = allTypes[Math.floor(Math.random() * allTypes.length)];
      const typeMap = { O: type[0], S: type[1], P: type[2], T: type[3] };

      // 產生答案
      const answers = {};
      quizCategories.forEach((cat, ci) => {
        const stepIdx = 1 + ci;
        cat.questions.forEach((q, qi) => {
          let ans = 0;

          // 處理加分題
          if (cat.key === "S" && qi === cat.questions.length - 1) {
            ans = typeMap.S === "S" ? 0 : 1;
          } else if (cat.key === "P" && qi === cat.questions.length - 1) {
            ans = typeMap.P === "P" ? 0 : 1;
          } else if (cat.key === "T" && qi === cat.questions.length - 1) {
            ans = typeMap.T === "W" ? 0 : 1;
          } else {
            // 一般題目：使用更精確的隨機選擇
            if (cat.key === "O") {
              if (typeMap.O === "O") {
                ans =
                  Math.random() < 0.7
                    ? Math.floor(Math.random() * 2) + 2
                    : Math.floor(Math.random() * 2);
              } else {
                ans =
                  Math.random() < 0.7
                    ? Math.floor(Math.random() * 2)
                    : Math.floor(Math.random() * 2) + 2;
              }
            } else if (cat.key === "S") {
              if (typeMap.S === "S") {
                ans =
                  Math.random() < 0.7
                    ? Math.floor(Math.random() * 2) + 2
                    : Math.floor(Math.random() * 2);
              } else {
                ans =
                  Math.random() < 0.9
                    ? Math.floor(Math.random() * 2)
                    : Math.floor(Math.random() * 2) + 2;
              }
            } else if (cat.key === "P") {
              if (typeMap.P === "P") {
                ans =
                  Math.random() < 0.7
                    ? Math.floor(Math.random() * 2) + 2
                    : Math.floor(Math.random() * 2);
              } else {
                ans =
                  Math.random() < 0.7
                    ? Math.floor(Math.random() * 2)
                    : Math.floor(Math.random() * 2) + 2;
              }
            } else if (cat.key === "T") {
              if (typeMap.T === "W") {
                ans =
                  Math.random() < 0.7
                    ? Math.floor(Math.random() * 2) + 2
                    : Math.floor(Math.random() * 2);
              } else {
                ans =
                  Math.random() < 0.7
                    ? Math.floor(Math.random() * 2)
                    : Math.floor(Math.random() * 2) + 2;
              }
            }
          }
          answers[`${stepIdx}_${qi}`] = ans;
        });
      });

      // 計算分數
      let scores = { O: 0, S: 0, P: 0, T: 0 };
      quizCategories.forEach((cat, ci) => {
        cat.questions.forEach((q, qi) => {
          const stepIdx = 1 + ci;
          const ans = answers[`${stepIdx}_${qi}`];
          if (ans !== undefined) {
            if (cat.key === "S" && qi === cat.questions.length - 1) {
              scores[cat.key] += ans === 0 ? 5 : 2;
            } else if (cat.key === "P" && qi === cat.questions.length - 1) {
              scores[cat.key] += ans === 0 ? 5 : 0;
            } else if (cat.key === "T" && qi === cat.questions.length - 1) {
              scores[cat.key] += ans === 0 ? 5 : 0;
            } else {
              scores[cat.key] += parseInt(ans) + 1;
            }
          }
        });
      });

      const O = getTypeByScore("O", scores.O);
      const S = getTypeByScore("S", scores.S);
      const P = getTypeByScore("P", scores.P);
      const T = getTypeByScore("T", scores.T);
      const ospType = O.code + S.code + P.code + T.code;

      // 隨機產生個人資料
      const ageRanges = [
        { min: 18, max: 24, weight: 25 },
        { min: 25, max: 31, weight: 20 },
        { min: 32, max: 38, weight: 15 },
        { min: 39, max: 45, weight: 15 },
        { min: 46, max: 52, weight: 10 },
        { min: 53, max: 59, weight: 8 },
        { min: 60, max: 64, weight: 4 },
        { min: 65, max: 69, weight: 2 },
        { min: 70, max: 70, weight: 1 },
      ];

      const totalWeight = ageRanges.reduce(
        (sum, range) => sum + range.weight,
        0
      );
      let randomWeight = Math.random() * totalWeight;
      let selectedRange = ageRanges[0];

      for (const range of ageRanges) {
        randomWeight -= range.weight;
        if (randomWeight <= 0) {
          selectedRange = range;
          break;
        }
      }

      const age =
        selectedRange.min +
        Math.floor(Math.random() * (selectedRange.max - selectedRange.min + 1));

      const info = {
        name: generateChineseName(),
        email: "bulk_" + ospType + "@test.com",
        gender: ["男", "女"][Math.floor(Math.random() * 2)],
        age: age,
      };

      // 提交到資料庫
      $.ajax({
        url:
          window.skinQuizData && window.skinQuizData.ajaxurl
            ? window.skinQuizData.ajaxurl
            : "/wp-admin/admin-ajax.php",
        method: "POST",
        data: {
          action: "skin_quiz_submit",
          info: info,
          answers: answers,
          scores: scores,
          ospType: ospType,
        },
        success: function (res) {
          completed++;
          console.log(`完成 ${completed}/${total}: ${ospType}`);

          if (completed >= total) {
            button.text(originalText).prop("disabled", false);
            alert(`批量測試完成！已成功提交 ${total} 筆測試資料。`);
          } else {
            // 繼續下一個
            setTimeout(submitOne, 100); // 100ms 間隔避免過度負載
          }
        },
        error: function () {
          completed++;
          console.log(`失敗 ${completed}/${total}`);

          if (completed >= total) {
            button.text(originalText).prop("disabled", false);
            alert(`批量測試完成！成功提交 ${completed} 筆測試資料。`);
          } else {
            setTimeout(submitOne, 100);
          }
        },
      });
    }

    // 開始批量提交
    submitOne();
  });
});
