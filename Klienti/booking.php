<?php $pageTitle = 'Home'; include '../Serveri/header.php'; ?>
  <main>
    <section class="booking-hero">
      <h1>Book your flight</h1>
      <p>Choose your destination and find the best price.</p>
    </section>

    <section class="booking-section">
      <form class="booking-form" id="bookingForm">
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

    <section class="booking-section">
      <h2>Popular deals</h2>
      <div class="deals">
        <article class="deal"><h3>Zurich</h3><p>from <strong>89€</strong></p></article>
        <article class="deal"><h3>Vienna</h3><p>from <strong>65€</strong></p></article>
        <article class="deal"><h3>Istanbul</h3><p>from <strong>79€</strong></p></article>
        <article class="deal"><h3>Rome</h3><p>from <strong>49€</strong></p></article>
      </div>
    </section>
  </main>

  <?php include '../Serveri/footer.php'; ?>