// Simple wireframe JS for search bar (no backend)
document.getElementById('searchBtn').addEventListener('click', function() {
    const input = document.getElementById('searchInput').value.trim();
    const results = document.getElementById('results');
    if (!input) {
        results.innerHTML = `<div style='color:#888;text-align:center;'>Please enter a search term.</div>`;
        return;
    }
    // Example: show static results for wireframe
    results.innerHTML = `
        <div class='result-item'>
            <div class='book-cover'></div>
            <div class='book-info'>
                <h3>Sample Book: ${input}</h3>
                <p>Author: Example Author</p>
                <span class='status available'>Available</span>
            </div>
        </div>
        <div class='result-item'>
            <div class='book-cover'></div>
            <div class='book-info'>
                <h3>Another Book: ${input}</h3>
                <p>Author: Second Author</p>
                <span class='status borrowed'>Borrowed</span>
            </div>
        </div>
    `;
});
