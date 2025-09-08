
// Theme Toggle
const themeBtn = document.getElementById("themeBtn");
const themeIcon = document.getElementById("themeIcon");

themeBtn.addEventListener("click", () => {
  document.body.classList.toggle("dark-mode");
  themeIcon.classList.toggle("bi-moon-fill");
  themeIcon.classList.toggle("bi-sun-fill");
});

// Language Toggle
const langBtn = document.getElementById("langBtn");
let currentLang = "ar";

const translations = {
  ar: {
    brand: "حراج",
    login: "دخول",
    addAd: "إضافة عرض",
    searchPlaceholder: "ابحث عن سلعة",
    footerTitle: "حراج",
    footerDesc: "منصة للإعلانات المبوبة لبيع وشراء كل شيء بسهولة وسرعة.",
    quickLinks: "روابط سريعة",
    followUs: "تابعنا",
    copyRight: "© 2025 جميع الحقوق محفوظة | حراج",
    addedOn: "تم الإضافة في",
    links: {
      home: "الرئيسية",
      add: "إضافة إعلان",
      contact: "تواصل معنا",
      about: "عن حراج"
    },
    categories: ["الكل","سيارات","عقارات","أجهزة","أثاث","وظائف","أطعمة","أزياء","ألعاب","خدمات","مفقودات","حيوانات"]
  },
  en: {
    brand: "Haraj",
    login: "Login",
    addAd: "Add Ad",
    searchPlaceholder: "Search for item",
    footerTitle: "Haraj",
    footerDesc: "A platform for classified ads to buy and sell everything easily and quickly.",
    quickLinks: "Quick Links",
    followUs: "Follow Us",
    copyRight: "© 2025 All rights reserved | Haraj",
    addedOn: "Added on",
    links: {
      home: "Home",
      add: "Add Ad",
      contact: "Contact Us",
      about: "About Haraj"
    },
    categories: ["All","Cars","Real Estate","Electronics","Furniture","Jobs","Food","Fashion","Games","Services","Lost Items","Animals"]
  }
};

// canonical keys for categories (keeps logic language-independent)
const categoryKeys = ["all","cars","real-estate","electronics","furniture","jobs","food","fashion","games","services","lost-items","animals"];

// DOM refs
const dropdownBtn = document.getElementById("dropdownMenuButton");
const searchBox = document.getElementById("searchBox");
const cards = document.querySelectorAll(".card");

// build map name -> key (supports both languages)
const nameToKey = {};
for (let i = 0; i < categoryKeys.length; i++) {
  const arName = translations.ar.categories[i].toLowerCase();
  const enName = translations.en.categories[i].toLowerCase();
  nameToKey[arName] = categoryKeys[i];
  nameToKey[enName] = categoryKeys[i];
}

// give each card a canonical key based on its data-category (from HTML)
cards.forEach(card => {
  const cat = (card.dataset.category || "").trim().toLowerCase();
  card.dataset.key = nameToKey[cat] || cat || "";
});

let selectedCategoryKey = "all";

function updateLanguage() {
  const t = translations[currentLang];

  document.getElementById("brandName").textContent = t.brand;
  document.getElementById("loginBtn").innerHTML = `<i class="bi bi-box-arrow-in-left"></i> ${t.login}`;
  document.getElementById("addAdBtn").innerHTML = `${t.addAd} <i class="bi bi-plus ms-1"></i>`;
  document.getElementById("searchBox").placeholder = t.searchPlaceholder;
  document.getElementById("footerTitle").textContent = t.footerTitle;
  document.getElementById("footerDesc").textContent = t.footerDesc;
  document.getElementById("quickLinksTitle").textContent = t.quickLinks;
  document.getElementById("followUs").textContent = t.followUs;
  document.getElementById("copyRight").textContent = t.copyRight;

  // update dropdown items text AND attach canonical key
  const categoryItems = document.querySelectorAll("#categoryMenu .dropdown-item");
  categoryItems.forEach((item, index) => {
    if (t.categories && t.categories[index]) {
      item.textContent = t.categories[index];
    }
    item.dataset.key = categoryKeys[index];
  });

  // update quick links (guard)
  const quickLinks = document.querySelectorAll(".quick-links li a");
  if (quickLinks.length >= 4 && t.links) {
    quickLinks[0].textContent = t.links.home;
    quickLinks[1].textContent = t.links.add;
    quickLinks[2].textContent = t.links.contact;
    quickLinks[3].textContent = t.links.about;
  }

  // update dates in ads safely
  document.querySelectorAll(".card").forEach(card => {
    const date = card.dataset.date;
    const dateEl = card.querySelector("small.text-body-secondary");
    if (dateEl) dateEl.textContent = `${t.addedOn} ${date}`;
  });

  // dropdown button shows the selected category in current language
  const selIndex = categoryKeys.indexOf(selectedCategoryKey);
  dropdownBtn.textContent = selIndex >= 0 ? t.categories[selIndex] : (t.categories ? t.categories[0] : dropdownBtn.textContent);

  // direction/lang
  document.documentElement.dir = currentLang === "ar" ? "rtl" : "ltr";
  document.documentElement.lang = currentLang;
  langBtn.textContent = currentLang === "ar" ? "EN" : "AR";
}

// language toggle listener
langBtn.addEventListener("click", () => {
  currentLang = currentLang === "ar" ? "en" : "ar";
  updateLanguage();
});

// initial render
updateLanguage();

// dropdown selection
document.querySelectorAll("#categoryMenu .dropdown-item").forEach(item => {
  item.addEventListener("click", (e) => {
    e.preventDefault();
    selectedCategoryKey = item.dataset.key || "all";
    dropdownBtn.textContent = item.textContent.trim();
    filterAds();
  });
});

// search filter
searchBox.addEventListener("input", () => {
  filterAds();
});

function filterAds() {
  const searchText = (searchBox.value || "").trim().toLowerCase();

  cards.forEach(card => {
    const cardKey = (card.dataset.key || "").trim().toLowerCase();
    const titleEl = card.querySelector(".ad-title");
    const cardTitle = titleEl ? titleEl.textContent.trim().toLowerCase() : "";

    const matchCategory = (selectedCategoryKey === "all") || (cardKey === selectedCategoryKey);
    const matchSearch = cardTitle.includes(searchText);

    if (matchCategory && matchSearch) {
      card.style.display = ""; // let CSS decide
    } else {
      card.style.display = "none";
    }
  });
}

