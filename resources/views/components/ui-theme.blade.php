<script>
    (() => {
        const key = 'invitation.uiTheme';
        const root = document.documentElement;
        function restore() {
            try {
                root.dataset.uiTheme = localStorage.getItem(key) === 'dark' ? 'dark' : 'light';
            } catch {
                // Keep the switch usable when browser storage is blocked.
                root.dataset.uiTheme ??= 'light';
            }
        }
        restore();
        window.addEventListener('pageshow', restore);
        window.addEventListener('storage', event => {
            if (event.key === key || event.key === null) restore();
        });
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelector('.theme-toggle').addEventListener('click', () => {
                root.dataset.uiTheme = root.dataset.uiTheme === 'dark' ? 'light' : 'dark';
                try {
                    localStorage.setItem(key, root.dataset.uiTheme);
                } catch {
                    // The selection applies only to this page.
                }
            });
        });
    })();
</script>
