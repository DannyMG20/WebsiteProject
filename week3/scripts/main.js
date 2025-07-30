document.addEventListener('DOMContentLoaded', function () {
    const dropdown = document.getElementById('choose');
    if (dropdown) {
        dropdown.addEventListener('change', function () {
            const selectedPage = this.value;
            if (selectedPage) {
                window.location.href = selectedPage;
            }
        });
    }
});
// This script waits for the DOM to be fully loaded, then adds an event listener to a dropdown menu.
// When the selected option changes, it redirects the user to the selected page.
