document.getElementById('searchInput')
.addEventListener('keyup', function() {

    let filter = this.value.toLowerCase();

    let rows = document.querySelectorAll(
        '#suratTable tbody tr'
    );

    rows.forEach(function(row) {

        let text = row.textContent.toLowerCase();

        row.style.display =
            text.includes(filter)
            ? ''
            : 'none';

    });

});