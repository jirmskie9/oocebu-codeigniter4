// Search Results Page Functionality

document.addEventListener('DOMContentLoaded', function() {
    // Get search term from URL parameter
    const urlParams = new URLSearchParams(window.location.search);
    const searchTerm = urlParams.get('q') || urlParams.get('search') || 'Coffee Shops';
    
    // Update search term display
    const searchTermElement = document.getElementById('search-term');
    if (searchTermElement) {
        searchTermElement.textContent = searchTerm;
    }

    // Filter functionality
    const filterButtons = document.querySelectorAll('.filter-btn');
    const resultCards = document.querySelectorAll('.result-card');
    
    let activeFilters = {
        'open-now': false,
        'near-me': false,
        'budget': false,
        'top-rated': false
    };

    // Filter button click handlers
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const filterType = this.getAttribute('data-filter');
            
            // Toggle filter
            if (filterType === 'open-now' || filterType === 'budget') {
                // Toggle filters
                this.classList.toggle('active');
                activeFilters[filterType] = this.classList.contains('active');
            } else {
                // Single selection filters
                if (this.classList.contains('active')) {
                    this.classList.remove('active');
                    activeFilters[filterType] = false;
                } else {
                    // Remove active from other single-select filters
                    filterButtons.forEach(btn => {
                        const btnFilter = btn.getAttribute('data-filter');
                        if (btnFilter === 'near-me' || btnFilter === 'top-rated') {
                            btn.classList.remove('active');
                            activeFilters[btnFilter] = false;
                        }
                    });
                    this.classList.add('active');
                    activeFilters[filterType] = true;
                }
            }
            
            applyFilters();
        });
    });

    // Apply filters to results
    function applyFilters() {
        resultCards.forEach(card => {
            let show = true;
            
            // Open Now filter
            if (activeFilters['open-now']) {
                const isOpen = card.getAttribute('data-open') === 'true';
                if (!isOpen) show = false;
            }
            
            // Near Me filter (sort by distance)
            if (activeFilters['near-me']) {
                // This would typically sort by distance, but for now we just show all
                // In a real implementation, you'd sort the cards by distance
            }
            
            // Budget filter
            if (activeFilters['budget']) {
                // Filter by budget-friendly items
                // This would check a data-budget attribute
            }
            
            // Top Rated filter (sort by rating)
            if (activeFilters['top-rated']) {
                // Sort by rating - move higher rated items first
                const rating = parseFloat(card.getAttribute('data-rating') || 0);
                // In a real implementation, you'd sort the container
            }
            
            if (show) {
                card.classList.remove('hidden');
            } else {
                card.classList.add('hidden');
            }
        });
        
        // If top-rated is active, sort by rating
        if (activeFilters['top-rated']) {
            sortByRating();
        }
        
        // If near-me is active, sort by distance
        if (activeFilters['near-me']) {
            sortByDistance();
        }
    }

    // Sort results by rating
    function sortByRating() {
        const container = document.getElementById('results-container');
        const cards = Array.from(resultCards);
        
        cards.sort((a, b) => {
            const ratingA = parseFloat(a.getAttribute('data-rating') || 0);
            const ratingB = parseFloat(b.getAttribute('data-rating') || 0);
            return ratingB - ratingA; // Descending order
        });
        
        cards.forEach(card => container.appendChild(card));
    }

    // Sort results by distance
    function sortByDistance() {
        const container = document.getElementById('results-container');
        const cards = Array.from(resultCards);
        
        cards.sort((a, b) => {
            const distanceA = parseFloat(a.getAttribute('data-distance') || 999);
            const distanceB = parseFloat(b.getAttribute('data-distance') || 999);
            return distanceA - distanceB; // Ascending order (closest first)
        });
        
        cards.forEach(card => container.appendChild(card));
    }

    // Map button functionality
    const mapButton = document.getElementById('mapButton');
    if (mapButton) {
        mapButton.addEventListener('click', function() {
            // Navigate to map view or open map modal
            // This would typically show a map with all results
            alert('Map view coming soon!');
        });
    }

    // Result card click handlers
    resultCards.forEach(card => {
        card.addEventListener('click', function() {
            const name = this.querySelector('.result-name').textContent;
            const category = this.getAttribute('data-category');
            
            // Navigate to detail page or show details
            // You can customize this based on your routing needs
            if (category === 'town') {
                window.location.href = `lgu.html?town=${encodeURIComponent(name)}`;
            } else {
                // Navigate to business detail page
                window.location.href = `profile.html?name=${encodeURIComponent(name)}&category=${category}`;
            }
        });
    });

    // Handle search from other pages
    // If coming from index.html search, update the results
    const searchQuery = sessionStorage.getItem('searchQuery');
    if (searchQuery && searchTermElement) {
        searchTermElement.textContent = searchQuery;
        sessionStorage.removeItem('searchQuery');
    }
});

// Function to update search results dynamically
function updateSearchResults(results) {
    const container = document.getElementById('results-container');
    if (!container) return;
    
    // Clear existing results
    container.innerHTML = '';
    
    // Add new results
    results.forEach((result, index) => {
        const card = createResultCard(result);
        card.style.animationDelay = `${index * 0.05}s`;
        container.appendChild(card);
    });
}

// Function to create a result card element
function createResultCard(result) {
    const card = document.createElement('article');
    card.className = 'result-card';
    card.setAttribute('data-category', result.category || '');
    card.setAttribute('data-rating', result.rating || '0');
    card.setAttribute('data-distance', result.distance || '0');
    card.setAttribute('data-open', result.open ? 'true' : 'false');
    
    if (result.category === 'town') {
        card.classList.add('result-card--town');
    }
    
    card.innerHTML = `
        <div class="result-image">
            <img src="${result.image || 'https://via.placeholder.com/80'}" alt="${result.name}" loading="lazy">
        </div>
        <div class="result-content">
            <h2 class="result-name">${result.name}</h2>
            <p class="result-location">${result.location || ''} • ${result.categoryLabel || result.category}</p>
            <div class="result-meta">
                <div class="result-rating">
                    <span class="star">★</span>
                    <span class="rating-value">${result.rating || '0'}</span>
                </div>
                <div class="result-distance">${result.distance || '0'} km</div>
            </div>
            <div class="result-features">
                ${(result.features || []).map(feature => `<span class="feature-tag">${feature}</span>`).join('')}
            </div>
        </div>
    `;
    
    return card;
}

// Export functions for use in other scripts
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { updateSearchResults, createResultCard };
}

