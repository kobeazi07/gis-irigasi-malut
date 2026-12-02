<button
    id="landing-theme-toggle"
    type="button"
    aria-label="Tema gelap"
    aria-pressed="false"
    title="Ganti tema"
    disabled
    class="static-button-icon static-button-outline bg-landing-page in-data-[landing-theme=dark]:bg-landing-selected"
>
    <span class="static-theme-icon" aria-hidden="true"></span>
</button>
<script>
    mountLandingThemeToggle(document.getElementById('landing-theme-toggle'));
</script>
