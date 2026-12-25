
const tripForm = document.querySelector('#trip-form');
const newTrips = document.querySelector('#new-trips');
const tripCount = document.querySelector('#trip-count');
const formMessage = document.querySelector('#form-message');

let numberOfTrips = 1;

tripForm.addEventListener('submit', async function (event) {
    event.preventDefault();

    const name = document.querySelector('#trip-name').value.trim();
    const destination = document.querySelector('#destination').value.trim();
    const date = document.querySelector('#start-date').value;

    if (!name || !destination || !date) {
        formMessage.textContent = 'Please fill in all fields.';
        return;
    }

    formMessage.textContent = 'Saving your trip...';

    try {
        // Send the trip details to PHP
        const response = await fetch('save_trip.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: new URLSearchParams({
                trip_name: name,
                destination: destination,
                start_date: date
            })
        });

        const result = await response.json();

        // Check whether PHP saved the trip successfully
        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Could not save your trip.');
        }

        // Create the trip card after successful saving
        const card = document.createElement('article');
        card.className = 'saved-trip';

        const title = document.createElement('h3');
        title.textContent = name;

        const place = document.createElement('p');
        place.textContent = destination;

        const dateText = document.createElement('p');
        dateText.textContent = new Date(date + 'T12:00:00')
            .toLocaleDateString('en-GB', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });

        card.append(title, place, dateText);
        newTrips.prepend(card);

        numberOfTrips++;
        tripCount.textContent = `${String(numberOfTrips).padStart(2, '0')} trips`;

        formMessage.textContent = 'Your new adventure has been saved!';
        tripForm.reset();

    } catch (error) {
        formMessage.textContent = error.message;
    }
});
