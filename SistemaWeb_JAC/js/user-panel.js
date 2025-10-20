document.addEventListener('DOMContentLoaded', function () {
    const userToggle = document.getElementById('user-toggle');
    const userPanel = document.getElementById('user-panel');

    if (userToggle && userPanel) {
        userToggle.addEventListener('click', function (event) {
            event.stopPropagation();
            userPanel.classList.toggle('active');
        });

        // Close panel when clicking outside
        document.addEventListener('click', function (event) {
            if (!userPanel.contains(event.target) && !userToggle.contains(event.target)) {
                userPanel.classList.remove('active');
            }
        });
    }
});