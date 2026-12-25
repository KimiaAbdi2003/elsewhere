<?php
session_start();

// Check whether the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Find the trips.json file
$filePath = dirname(__DIR__) . "/elsewhere-data/trips.json";

// Load all saved trips
$trips = [];

if (file_exists($filePath)) {
    $savedData = file_get_contents($filePath);
    $allTrips = json_decode($savedData, true);

    if (is_array($allTrips)) {
        // Only show trips belonging to the logged-in user
        foreach ($allTrips as $trip) {
            if ($trip["user_id"] === $_SESSION["user_id"]) {
                $trips[] = $trip;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ELSEWHERE — Your Travel Journal</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
    <header class="navbar">
        <a href="#" class="logo">elsewhere<span>.</span></a>
        <span class="nav-label">YOUR PERSONAL TRAVEL JOURNAL</span>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</p>
        <a href="logout.php" class="logout-link">Log out</a>
    </header>

    <main>
        <section class="hero">
            <p class="eyebrow">A LITTLE MORE OUT THERE</p>
            <h1>Somewhere worth<br><em>remembering.</em></h1>
            <p class="intro">
                Keep your journeys, little discoveries and future adventures
                in one beautiful place.
            </p>
            <a href="#new-trip" class="primary-button">＋ Plan a new trip</a>
        </section>

        <section class="trips-section" id="new-trip">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">YOUR COLLECTION</p>
                    <h2>Upcoming adventures</h2>
                </div>
                <span class="trip-count" id="trip-count">01 trip</span>
            </div>

            <article class="trip-card">
                <div class="trip-image">
                    <span>YOUR NEXT CHAPTER</span>
                </div>
                <div class="trip-info">
                    <p class="eyebrow">DENMARK · MAY 2027</p>
                    <h3>Weekend in Copenhagen</h3>
                    <p>Slow mornings, little cafés and streets to get lost in.</p>
                </div>
            </article>

            <form id="trip-form" class="trip-form">
                <p class="eyebrow">START SOMEWHERE NEW</p>
                <h2>Create a trip</h2>

                <label for="trip-name">Trip name</label>
                <input id="trip-name" name="trip-name"
                       placeholder="e.g. A summer in Italy" required>

                <label for="destination">Destination</label>
                <input id="destination" name="destination"
                       placeholder="e.g. Florence, Italy" required>

                <label for="start-date">Start date</label>
                <input id="start-date" name="start-date"
                       type="date" required>

                <button class="primary-button" type="submit">
                    Add to my journeys ↗
                </button>
                <p id="form-message" aria-live="polite"></p>
            </form>

            
                <div id="new-trips">
                    <?php foreach ($trips as $trip): ?>
                        <article class="saved-trip">
                            <h3><?php echo htmlspecialchars($trip["trip_name"]); ?></h3>

                            <p><?php echo htmlspecialchars($trip["destination"]); ?></p>

                            <p>
                                <?php
                                echo date("j F Y", strtotime($trip["start_date"]));
                                ?>
                            </p>
                        </article>
                    <?php endforeach; ?>
                </div>

        </section>
    </main>

    <footer>MADE FOR THE PLACES THAT STAY WITH YOU.</footer>
</body>
</html>
