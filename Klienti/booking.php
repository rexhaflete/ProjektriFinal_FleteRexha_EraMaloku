<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Book a flight | Prishtina Airline</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="top-bar">
    <a class="brand" href="home.php">✈ Prishtina Airline</a>
    <nav>
      <ul class="nav-menu">
        <li><a href="home.php">Home</a></li>
        <li><a href="about.php">About us</a></li>
        <li><a href="booking.php" class="active">Book a flight</a></li>
        <li><a href="location.php">Location</a></li>
        <li><a href="contact.php">Contact us</a></li>
        <li><a href="signup.php" class="signup">Sign up</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <section class="book-hero">
      <h1>Book your flight</h1>
      <p>Choose your destination and find the best price.</p>
    </section>

    <section class="book-section">
      <form class="book-form" id="bookForm">
        <div class="trip-type">
          <label><input type="radio" name="trip" value="round" checked> Round trip</label>
          <label><input type="radio" name="trip" value="oneway"> One way</label>
        </div>

        <div class="row">
          <div class="field">
            <label for="from">From</label>
            <select id="from"><option>Prishtina (PRN)</option></select>
          </div>
          <div class="field">
            <label for="to">To</label>
            <select id="to" required>
              <option value="">Choose destination</option>
              <option>Zurich</option>
              <option>Vienna</option>
              <option>Istanbul</option>
              <option>Rome</option>
            </select>
          </div>
        </div>

        <div class="row">
          <div class="field">
            <label for="depart">Departure</label>
            <input type="date" id="depart" required>
          </div>
          <div class="field" id="returnField">
            <label for="return">Return</label>
            <input type="date" id="return">
          </div>
          <div class="field">
            <label for="passengers">Passengers</label>
            <input type="number" id="passengers" value="1" min="1" max="9">
          </div>
          <div class="field">
            <label for="class">Class</label>
            <select id="class"><option>Economy</option><option>Business</option></select>
          </div>
        </div>

        <button type="submit" class="search-btn">Search flights</button>
      </form>

      <aside class="summary" id="summary" hidden></aside>
    </section>

    <section class="book-section">
      <h2>Popular deals</h2>
      <div class="deals">
        <article class="deal"><h3>Zurich</h3><p>from <strong>89€</strong></p></article>
        <article class="deal"><h3>Vienna</h3><p>from <strong>65€</strong></p></article>
        <article class="deal"><h3>Istanbul</h3><p>from <strong>79€</strong></p></article>
        <article class="deal"><h3>Rome</h3><p>from <strong>49€</strong></p></article>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <p>&copy; 2026 Prishtina Airline · Prishtina, Kosovo</p>
  </footer>
  <script src="js/book.js"></script>
</body>
</html>