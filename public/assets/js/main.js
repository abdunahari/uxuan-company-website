const langBtn = document.getElementById("langBtn");
const htmlRoot = document.getElementById("htmlRoot");
const menuBtn = document.getElementById("menuBtn");
const navLinks = document.getElementById("navLinks");
const mobileMenuOverlay = document.getElementById("mobileMenuOverlay");
const mobileMenuClose = document.getElementById("mobileMenuClose");

let currentLang = localStorage.getItem("uxuan_lang") || "ar";

function applyLanguage(lang) {
    currentLang = lang;
    localStorage.setItem("uxuan_lang", lang);

    if (lang === "ar") {
        htmlRoot.setAttribute("lang", "ar");
        htmlRoot.setAttribute("dir", "rtl");
        langBtn.textContent = "EN";
    } else {
        htmlRoot.setAttribute("lang", "en");
        htmlRoot.setAttribute("dir", "ltr");
        langBtn.textContent = "AR";
    }

    document.querySelectorAll("[data-ar]").forEach((el) => {
        el.textContent = el.getAttribute(`data-${lang}`);
    });
}

langBtn.addEventListener("click", () => {
    applyLanguage(currentLang === "ar" ? "en" : "ar");
});

menuBtn.addEventListener("click", () => {
    if (mobileMenuOverlay) {
        mobileMenuOverlay.classList.add("show");
        document.body.style.overflow = "hidden";
    }
});

if (mobileMenuClose) {
    mobileMenuClose.addEventListener("click", () => {
        mobileMenuOverlay.classList.remove("show");
        document.body.style.overflow = "";
    });
}

if (mobileMenuOverlay) {
    mobileMenuOverlay.querySelectorAll("a").forEach((link) => {
        link.addEventListener("click", () => {
            mobileMenuOverlay.classList.remove("show");
            document.body.style.overflow = "";
        });
    });
}

applyLanguage(currentLang);

const revealElements = document.querySelectorAll(".reveal");

function revealOnScroll() {
    revealElements.forEach((el) => {
        const windowHeight = window.innerHeight;
        const elementTop = el.getBoundingClientRect().top;

        if (elementTop < windowHeight - 80) {
            el.classList.add("active");
        }
    });
}

window.addEventListener("scroll", revealOnScroll);
window.addEventListener("load", revealOnScroll);
// ===== Search Suggestions =====
const searchPageForm = document.getElementById("searchPageForm");
const mainSearchInput = document.getElementById("mainSearchInput");
const searchSuggestionsBox = document.getElementById("searchSuggestionsBox");

if (searchPageForm && mainSearchInput && searchSuggestionsBox) {
    let searchTimer = null;

    const getCurrentLang = () => {
        return localStorage.getItem("uxuan_lang") || "ar";
    };

    const getSelectedSearchType = () => {
        return searchPageForm.querySelector('input[name="type"]:checked')?.value || "all";
    };

    const fetchSuggestions = () => {
        const query = mainSearchInput.value.trim();
        const selectedType = getSelectedSearchType();

        clearTimeout(searchTimer);

        if (query.length < 1) {
            searchSuggestionsBox.style.display = "none";
            searchSuggestionsBox.innerHTML = "";
            return;
        }

        searchTimer = setTimeout(() => {
            fetch(`/search/suggestions?q=${encodeURIComponent(query)}&type=${encodeURIComponent(selectedType)}`)
                .then(response => response.json())
                .then(data => {
                    searchSuggestionsBox.innerHTML = "";

                    if (!data.length) {
                        searchSuggestionsBox.style.display = "none";
                        return;
                    }

                    const lang = getCurrentLang();

                    data.forEach(item => {
                        const title = lang === "en" ? item.title_en : item.title_ar;
                        const subtitle = lang === "en" ? item.subtitle_en : item.subtitle_ar;

                        const badge = item.type === "product"
                            ? (lang === "en" ? "Product" : "منتج")
                            : (lang === "en" ? "Category" : "قسم");

                        const link = document.createElement("a");
                        link.href = item.url;
                        link.className = "search-suggestion-item";

                        link.innerHTML = `
                            <div class="suggestion-info">
                                <strong>${title}</strong>
                                <span>${subtitle || ""}</span>
                            </div>
                            <span class="suggestion-badge">${badge}</span>
                        `;

                        searchSuggestionsBox.appendChild(link);
                    });

                    searchSuggestionsBox.style.display = "block";
                })
                .catch(() => {
                    searchSuggestionsBox.style.display = "none";
                });
        }, 250);
    };

    mainSearchInput.addEventListener("input", fetchSuggestions);

    searchPageForm.querySelectorAll('input[name="type"]').forEach((radio) => {
        radio.addEventListener("change", () => {
            searchPageForm.querySelectorAll(".search-type-tabs label").forEach(label => {
                label.classList.remove("active");
            });

            radio.closest("label").classList.add("active");

            fetchSuggestions();
        });
    });

    document.addEventListener("click", function (e) {
        if (!e.target.closest(".search-input-wrap") && !e.target.closest(".search-type-tabs")) {
            searchSuggestionsBox.style.display = "none";
        }
    });
}