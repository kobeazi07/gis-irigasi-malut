<script>
    window.readDasherPreference = () => {
        try {
            const preference = localStorage.getItem('webgis-dasher-theme');
            return ['light', 'dark', 'auto'].includes(preference) ? preference : 'light';
        } catch {
            return document.documentElement.dataset.dasherPreference || 'light';
        }
    };

    window.resolveDasherTheme = (preference) => {
        if (preference === 'auto') {
            return matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        }

        return preference;
    };

    document.documentElement.dataset.dasherPreference = window.readDasherPreference();
    document.documentElement.dataset.dasherTheme = window.resolveDasherTheme(document.documentElement.dataset.dasherPreference);
</script>
