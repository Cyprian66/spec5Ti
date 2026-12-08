        </div>
        <footer id="footer" class="panel">
            <div class="inner split">
                <div>
                    <section>
                        <h2>O aplikacji</h2>
                        <p>Aplikacja oblicza siłę grawitacji między dwoma ciałami według wzoru F = G · m1 · m2 / r². Dostęp wymaga zalogowania, a zakres działania zależy od roli użytkownika.</p>
                    </section>
                    <p class="copyright">
                        &copy; Kalkulator grawitacji. Szablon: <a href="http://html5up.net">HTML5 UP</a>.
                    </p>
                </div>
                <div>
                    <section>
                        <h2>Role użytkowników</h2>
                        <p><strong>admin</strong> – może liczyć dla dowolnych mas.</p>
                        <p><strong>user</strong> – może liczyć dla mas do <?php echo MASS_LIMIT; ?> kg.</p>
                    </section>
                </div>
            </div>
        </footer>
    </div>
    <script src="<?php echo _APP_URL; ?>/assets/js/jquery.min.js"></script>
    <script src="<?php echo _APP_URL; ?>/assets/js/browser.min.js"></script>
    <script src="<?php echo _APP_URL; ?>/assets/js/breakpoints.min.js"></script>
    <script src="<?php echo _APP_URL; ?>/assets/js/util.js"></script>
    <script src="<?php echo _APP_URL; ?>/assets/js/main.js"></script>
</body>
</html>
