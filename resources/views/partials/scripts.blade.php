    <!-- All JavaScript files -->
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <!-- Plugins for this template -->
    <script src="{{ asset('assets/js/jquery-plugin-collection.js') }}"></script>
    <!-- Custom script for this template -->
    <script src="{{ asset('assets/js/script.js') }}"></script>
    <script>
        // Sticky header override: activate the cloned sticky menu as soon as
        // the user scrolls past a small threshold and keep it active until
        // they return to the top — works in both scroll directions.
        (function () {
            var THRESHOLD = 80;
            function onScroll() {
                var y = window.pageYOffset || document.documentElement.scrollTop;
                var sticky = document.querySelector('.site-header .sticky-header');
                if (!sticky) return;
                if (y > THRESHOLD) {
                    sticky.classList.add('sticky-on');
                } else {
                    sticky.classList.remove('sticky-on');
                }
            }
            window.addEventListener('scroll', onScroll, { passive: true });
            window.addEventListener('load', onScroll);
            document.addEventListener('DOMContentLoaded', onScroll);
        })();

        // Preloader override: the template hides the preloader on window.load,
        // which waits for every image on the page. One heavy upload therefore
        // leaves visitors staring at the spinner for the whole download.
        // Reveal the page once it is laid out instead, with a ceiling as a
        // backstop. Safe to do here: script.js runs its IIFE at parse time, so
        // the sliders are already initialised before DOMContentLoaded fires.
        (function () {
            var MAX_WAIT_MS = 4000;
            var done = false;
            function hidePreloader() {
                if (done) { return; }
                done = true;
                var el = document.querySelector('.preloader');
                if (el) { el.classList.add('preloader-done'); }
            }
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', hidePreloader);
            } else {
                hidePreloader();
            }
            window.setTimeout(hidePreloader, MAX_WAIT_MS);
        })();
    </script>
    @stack('scripts')
