<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <h2 class="footer-title">Centre de Radiologie</h2>
            <p>Imagerie médicale à Tanger : IRM, scanner, échographie et plus.</p>
        </div>

        <nav aria-labelledby="footer-centre">
            <h2 class="footer-title" id="footer-centre">Le centre</h2>
            <ul>
                <li><a href="{{ route('home') }}">Accueil</a></li>
                <li><a href="{{ route('about') }}">À propos</a></li>
                <li><a href="{{ route('doctors') }}">Médecins</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </nav>

        <nav aria-labelledby="footer-patient">
            <h2 class="footer-title" id="footer-patient">Espace patient</h2>
            <ul>
                <li><a href="{{ route('login') }}">Se connecter</a></li>
                <li><a href="{{ route('account-requests.create') }}">Demander un compte</a></li>
            </ul>
        </nav>

        <div>
            <h2 class="footer-title">Contact</h2>
            <ul>
                <li>[Adresse], Tanger</li>
                <li>[+212 5 39 00 00 00]</li>
                <li>[contact@centre.ma]</li>
            </ul>
        </div>
    </div>
    <p class="footer-bar">© 2026 Centre de Radiologie · Tous droits réservés</p>
</footer>
