const counters = document.querySelectorAll(".counter");

counters.forEach(counter => {

    const updateCounter = () => {

        const target =
            Number(counter.getAttribute("data-target"));

        const current =
            Number(counter.innerText);

        const increment = target / 100;

        if (current < target) {

            counter.innerText =
                Math.ceil(current + increment);

            setTimeout(updateCounter, 20);

        } else {

            counter.innerText = target;
        }
    };

    updateCounter();
});


document.addEventListener('DOMContentLoaded', function () {

    const stars = document.querySelectorAll('.rating-select-star');

    const selectedRating = document.getElementById('selectedRating');

    const ratingText = document.getElementById('ratingText');

    const ratingMessages = [
        '',
        'Poor',
        'Fair',
        'Good',
        'Very Good',
        'Excellent'
    ];

    let currentRating = Number(selectedRating.value);

    function updateStars(rating) {

        stars.forEach(function (star) {

            let starValue = Number(star.dataset.rating);

            star.classList.toggle(
                'active',
                starValue <= rating
            );

        });

        ratingText.textContent = ratingMessages[rating] || 'Select your rating';

    }

    stars.forEach(function (star) {

        star.addEventListener('mouseenter', function () {

            updateStars(Number(star.dataset.rating));

        });

        star.addEventListener('click', function () {

            currentRating = Number(star.dataset.rating);

            selectedRating.value = currentRating;

            updateStars(currentRating);

        });

    });

    document.querySelector('.rating-input').addEventListener(
        'mouseleave',
        function () {
            updateStars(currentRating);
        }
    );

    updateStars(currentRating);

});
