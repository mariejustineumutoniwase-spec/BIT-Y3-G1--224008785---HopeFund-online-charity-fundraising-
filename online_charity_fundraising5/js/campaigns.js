
"use strict";

// Get search input and category filter
const searchInput = document.getElementById("campaign-search");
const categoryFilter = document.getElementById("category-filter");

const campaignCards = document.querySelectorAll(".campaign-card");
const noCampaigns = document.getElementById("no-campaigns");

// Filter campaigns
function filterCampaigns() {

    const searchValue = searchInput.value.trim().toLowerCase();
    const selectedCategory = categoryFilter.value;

    let visibleCount = 0;

    campaignCards.forEach(function(card) {

        const title = card.querySelector("h3")
            .textContent.toLowerCase();

        const description = card.querySelector(".campaign-info")
            .textContent.toLowerCase();

        const category = card.dataset.category;

        const matchesSearch =
            title.includes(searchValue) ||
            description.includes(searchValue);

        const matchesCategory =
            selectedCategory === "all" ||
            category === selectedCategory;

        if (matchesSearch && matchesCategory) {
            card.style.display = "block";
            visibleCount++;
        } else {
            card.style.display = "none";
        }

    });

    // Show message when no campaigns match
    noCampaigns.hidden = visibleCount !== 0;
}

// Listen for user actions
searchInput.addEventListener("input", filterCampaigns);

categoryFilter.addEventListener("change", filterCampaigns);
