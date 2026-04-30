<!DOCTYPE html>
<html>
<head>
<title>Contact</title>
<link rel="stylesheet" href="style.css">
<script src="script.js"></script>
</head>
<body bgcolor="lavender",font="times of roman">
<nav>
<a href="index.html">Home</a>
<a href="books.html">Books</a>
<a href="genres.html">Genres</a>
<a href="about.html">About</a>
<a href="contact.html">Contact</a>
</nav>
<div class="container">
<h1>Contact Us 📩</h1>

<form onsubmit="showMessage()">
<h3>👤 Personal Details</h3>
<input type="text" placeholder="Full Name" required>
<input type="email" placeholder="Email Address" required>
<input type="tel" placeholder="Phone Number">
<input type="text" placeholder="City">
<h3>📚 Your Reading Habits</h3>
<label>How often do you read?</label><br>
<input type="radio" name="read"> Daily
<input type="radio" name="read"> Weekly
<input type="radio" name="read"> Occasionally
<br><br>
<label>Favorite Genre:</label>
<select>
<option>Romance</option>
<option>Mystery</option>
<option>Thriller</option>
<option>Fantasy</option>
<option>Horror</option>
</select>
<h3>✨ Book Preferences</h3>
<label>What do you look for in a book?</label><br>
<input type="checkbox"> Strong Storyline<br>
<input type="checkbox"> Characters<br>
<input type="checkbox"> Plot Twists<br>
<input type="checkbox"> Emotional Depth<br>
<br>
<input type="text" placeholder="Your Favorite Book">
<input type="text" placeholder="Favorite Author">
<h3>💬 Your Thoughts</h3>
<textarea placeholder="Tell us about your reading experience..."></textarea>
<textarea placeholder="Suggest a book we should add..."></textarea>
<h3>⭐ Rate Our Website</h3>
<input type="range" min="1" max="5">

<br><br>
<button type="submit">Submit Response 🚀</button>

</form>

</div>
</body>
</html
