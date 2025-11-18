document.addEventListener("DOMContentLoaded", function () {
    const ratingInputs = document.querySelectorAll("input[name='rating']");
    const reviewForm = document.getElementById("review-form");
    const reviewList = document.getElementById("review-list");

    // Handle star rating
    ratingInputs.forEach(input => {
        input.addEventListener("change", () => {
            const rating = input.value;
            // You can send the rating to your server for storage or processing.
            console.log(`Selected rating: ${rating}`);
        });
    });

    // Handle review form submission
    reviewForm.addEventListener("submit", function (e) {
        e.preventDefault();
        
        const name = document.getElementById("name").value;
        const reviewText = document.getElementById("review").value;

        // Create a new review item
        const reviewItem = document.createElement("li");
        reviewItem.classList.add("review-item");
        reviewItem.innerHTML = `<strong>${name}:</strong> ${reviewText}`;

        // Add the review to the list
        reviewList.appendChild(reviewItem);

        // Clear the form
        reviewForm.reset();
    });
});
