
"use strict";

// Campaign information
const campaigns = {
    "1": {
        name: "Support Children's Education",
        category: "Education",
        description: "Help children from vulnerable families access quality education and learning materials.",
        image: "../images/education.jpg",
        raised: 0,
        target: 2000000,
        deadline: "31 December 2027"
    },

    "2": {
        name: "Medical Support for Families",
        category: "Health",
        description: "Help families who need support accessing essential medical services.",
        image: "../images/health.jpg",
        raised: 0,
        target: 3000000,
        deadline: "31 December 2027"
    },

    "3": {
        name: "Food for Vulnerable Families",
        category: "Food",
        description: "Help provide food and basic necessities to families experiencing difficulties.",
        image: "../images/food.jpg",
        raised: 0,
        target: 1500000,
        deadline: "31 December 2027"
    }
};

// Get campaign ID from URL
const parameters = new URLSearchParams(window.location.search);
const campaignId = parameters.get("id");

// Find selected campaign
const campaign = campaigns[campaignId];

// Get HTML elements
const title = document.getElementById("detail-title");
const category = document.getElementById("detail-category");
const description = document.getElementById("detail-description");
const image = document.getElementById("detail-image");
const raised = document.getElementById("detail-raised");
const target = document.getElementById("detail-target");
const progress = document.getElementById("detail-progress");
const percentage = document.getElementById("detail-percentage");
const deadline = document.getElementById("detail-deadline");
const status = document.getElementById("detail-status");
const donateButton = document.getElementById("donate-button");

// Check whether campaign exists
if (!campaign) {

    title.textContent = "Campaign Not Found";
    category.textContent = "Unavailable";
    description.textContent =
        "No campaign was found for ID: " + campaignId;

    image.alt = "Campaign not found";
    raised.textContent = "0 RWF";
    target.textContent = "Target: Not available";
    percentage.textContent = "0%";
    progress.style.width = "0%";
    deadline.textContent = "Not available";
    status.textContent = "Unavailable";

    donateButton.hidden = true;

} else {

    // Calculate fundraising progress
    const progressValue = Math.min(
        (campaign.raised / campaign.target) * 100,
        100
    );

    // Display selected campaign
    title.textContent = campaign.name;
    category.textContent = campaign.category;
    description.textContent = campaign.description;

    image.src = campaign.image;
    image.alt = campaign.name;

    raised.textContent =
        campaign.raised.toLocaleString() + " RWF";

    target.textContent =
        "Target: " + campaign.target.toLocaleString() + " RWF";

    progress.style.width = progressValue + "%";

    percentage.textContent =
        Math.round(progressValue) + "%";

    deadline.textContent = campaign.deadline;
    status.textContent = "Active";

    // Send selected campaign ID to donation page
    donateButton.href = "donate.html?id=" +
        encodeURIComponent(campaignId);

    // Testing information
    console.log("Selected Campaign ID:", campaignId);
    console.log("Selected Campaign:", campaign.name);
}
