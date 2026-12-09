
"use strict";

// Available campaigns using database IDs
const campaigns = {
    "1": "Support Children's Education",
    "2": "Medical Support for Families",
    "3": "Food for Vulnerable Families"
};

// Get selected campaign ID from URL
const parameters = new URLSearchParams(window.location.search);
const campaignId = parameters.get("id");

const campaignName = campaigns[campaignId];

// Get form elements
const campaignInput = document.getElementById("campaign-name");
const campaignIdInput = document.getElementById("campaign-id");
const donationForm = document.getElementById("donation-form");
const message = document.getElementById("donation-message");

// Display selected campaign
if (campaignName) {
    campaignInput.value = campaignName;
    campaignIdInput.value = campaignId;
} else {
    campaignInput.value = "Invalid campaign";
    donationForm.querySelector("button").disabled = true;

    message.hidden = false;
    message.textContent = "Please select a valid campaign.";
}
