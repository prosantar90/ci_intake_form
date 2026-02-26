function toggleMenu(event, menuId) {
    event.stopPropagation(); // Prevents clicking the card
    
    // Close all other open menus first
    document.querySelectorAll('.popup-menu').forEach(menu => {
        if(menu.id !== menuId) menu.classList.remove('show-menu');
    });

    // Toggle the selected menu
    document.getElementById(menuId).classList.toggle('show-menu');
}

// Close menu when clicking outside
window.onclick = function(event) {
    if (!event.target.matches('.dots')) {
        document.querySelectorAll('.popup-menu').forEach(menu => {
            menu.classList.remove('show-menu');
        });
    }
}

function toggleSearch() {
    const wrapper = document.querySelector('.search-wrapper');
    const input = document.getElementById('searchInput');
    
    wrapper.classList.toggle('active');
    
    if (wrapper.classList.contains('active')) {
        input.focus();
    } else {
        input.value = ''; // Clear search when closing
        filterLeads(); // Reset list
    }
}
// Function to filter your lead-cards instantly
function filterLeads() {
    let input = document.getElementById('searchInput').value.toLowerCase();
    let cards = document.querySelectorAll('.lead-card');

    cards.forEach(card => {
        let name = card.querySelector('h3').innerText.toLowerCase();
        let location = card.querySelector('p').innerText.toLowerCase();
        
        if (name.includes(input) || location.includes(input)) {
            card.style.display = "flex";
            card.style.opacity = "1";
        } else {
            card.style.display = "none";
            card.style.opacity = "0";
        }
    });
}