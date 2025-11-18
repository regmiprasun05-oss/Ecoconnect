<!DOCTYPE html>
<html>
<head>
    <title>Star Rating and Review</title>
    <style>
        /* Add some basic styling for the stars and container */
        .rating-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;

        }

        .rating {
            unicode-bidi: bidi-override;
            direction: rtl;
            text-align: center;
        }

        .rating span {
            font-size: 25px;
            padding: 0 5px;
            cursor: pointer;
        }

        .rating span:hover,
        .rating span.selected {
            color: green;
        }
        #submitReview{
            background-color: green;
            padding: 10px 15px;
            text-transform: uppercase;
            border-radius: 4px;
            cursor:ponter;
            border:none;
            color:white;
        }
        #reviewText{
            width:50%;
            padding:8px;
            margin:15px;
            border :1px solid silver;
            border-radius:4px;
            font-weight: bold;
        }
        h2{
            text-align: center;
        }
    </style>
</head>
<body>
    <h2 style="color:green;">Rating and Review</h2>

    <div class="rating-container">
        <!-- Star Rating (reversed order) -->
        <div class="rating">
            <span data-rating="5">&#9733;</span>
            <span data-rating="4">&#9733;</span>
            <span data-rating="3">&#9733;</span>
            <span data-rating="2">&#9733;</span>
            <span data-rating="1">&#9733;</span>
        </div>

        <!-- Review Textarea -->
        <textarea id="reviewText" rows="4" cols="50" placeholder="Write your review here..."></textarea>

        <!-- Submit Button -->
        <button id="submitReview">Submit Review</button>
    </div>

    <div id="confirmationMessage"></div>

    <script>
        const stars = document.querySelectorAll('.rating span');
        const reviewText = document.getElementById('reviewText');
        const submitButton = document.getElementById('submitReview');
        const confirmationMessage = document.getElementById('confirmationMessage');

        let userRating = 0;

        // Attach event listeners to the stars for rating selection
        stars.forEach((star) => {
            star.addEventListener('click', () => {
                userRating = parseInt(star.getAttribute('data-rating'));
                highlightStars(userRating);
            });
        });

        // Function to highlight stars based on user selection
        function highlightStars(rating) {
            stars.forEach((star) => {
                star.classList.remove('selected');
            });
            for (let i = 4; i >= 4 - (rating - 1); i--) {
                stars[i].classList.add('selected');
            }
        }

        // Attach event listener to submit button
        submitButton.addEventListener('click', () => {
            const review = reviewText.value;

            // Check if a rating has been selected
            if (userRating === 0) {
                confirmationMessage.textContent = 'Please select a rating.';
                confirmationMessage.style.color = 'red';
                return;
            }

            // Here, you can send the rating and review data to your server for processing.
            // For simplicity, we'll just display a confirmation message.
            confirmationMessage.textContent = `Rating: ${userRating} stars\n Review: ${review}`;
            confirmationMessage.style.color = 'green';
        });
    </script>
</body>
</html>
