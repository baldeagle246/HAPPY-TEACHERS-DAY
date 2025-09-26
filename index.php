
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>School Library - Search</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<!-- Header -->
	<header class="header">
		<div class="container">
			<h1>School Library</h1>
			<nav>
				<ul class="nav-links">
					<li><a href="#">Home</a></li>
					<li><a href="#">Search</a></li>
					<li><a href="#">My Books</a></li>
					<li><a href="#">Logout</a></li>
				</ul>
			</nav>
		</div>
	</header>

	<!-- Search Bar -->
	<main class="main-content">
		<div class="search-bar">
			<input type="text" id="searchInput" placeholder="Search for books...">
			<button id="searchBtn">Search</button>
		</div>

		<!-- Search Results -->
		<div id="results" class="results-list">
			<!-- Example result (static for wireframe) -->
			<div class="result-item">
				<div class="book-cover"></div>
				<div class="book-info">
					<h3>Book Title Example</h3>
					<p>Author: John Doe</p>
					<span class="status available">Available</span>
				</div>
			</div>
			<div class="result-item">
				<div class="book-cover"></div>
				<div class="book-info">
					<h3>Another Book Title</h3>
					<p>Author: Jane Smith</p>
					<span class="status borrowed">Borrowed</span>
				</div>
			</div>
		</div>
	</main>

	<!-- Footer -->
	<footer class="footer">
		<?php echo '<p>&copy; ' . date('Y') . ' Springfield High School Library</p>'; ?>
	</footer>

	<script src="script.js"></script>
</body>
</html>
