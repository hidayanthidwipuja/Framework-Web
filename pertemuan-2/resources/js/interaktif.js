document.addEventListener('DOMContentLoaded', function() {
    const skillHighlightButton = document.getElementById('skillHighlightButton');
    const skillItems = document.querySelectorAll('.profile-card ul li');
    const profileCard = document.querySelector('.profile-card');

    function highlightSkills() {
        skillItems.forEach(item => {
            item.style.backgroundColor = '#ffc107'; // Warna kuning
            item.style.color = '#333';
            item.style.transform = 'scale(1.05)'; // Sedikit membesar
            item.style.transition = 'all 0.3s ease';
        });
    }

    // Fungsi untuk mengembalikan keahlian ke kondisi normal
    function normalizeSkills() {
        skillItems.forEach(item => {
            item.style.backgroundColor = '#e9f5ff'; // Warna default
            item.style.color = '#007bff';
            item.style.transform = 'scale(1)';
        });
    }

    if (skillHighlightButton) {
        skillHighlightButton.addEventListener('click', function() {
            highlightSkills();
            setTimeout(normalizeSkills, 1500); 
        });
    }

    // Event listener saat mouse masuk dan keluar dari kartu profil
    if (profileCard) {
        profileCard.addEventListener('mouseenter', highlightSkills); // Sorot saat mouse masuk
        profileCard.addEventListener('mouseleave', normalizeSkills); // Kembali normal saat mouse keluar
    }
});