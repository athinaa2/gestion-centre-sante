# Sécurité de l'authentification (ASVS 5.0, V6 et sessions)

Les numéros précis des exigences sont à vérifier dans le texte officiel de l'ASVS 5.0.

| Mesure | Test | État |
|---|---|---|
| 12 caractères minimum, sans règle de composition, mots de passe divulgués refusés | PasswordTest | Fait |
| Mot de passe haché (bcrypt) | Cast `hashed` du modèle User | Fait |
| Limitation des tentatives | AuthenticationTest, LimitationTest | Fait |
| Messages identiques que le compte existe ou non | AuthenticationTest, PasswordTest | Fait |
| Lien de réinitialisation à usage limité dans le temps (60 min) | PasswordTest | Fait |
| Double authentification TOTP et codes de secours | TwoFactorTest | Fait (facultative) |
| Nouvel identifiant de session à la connexion | AuthenticationTest | Fait |
| Autres sessions coupées après changement de mot de passe | SecuriteSessionTest | Fait |
| Cookie HttpOnly, SameSite, Secure (avec HTTPS) | SecuriteSessionTest | Fait ; SESSION_SECURE_COOKIE=true en production |
| Double authentification obligatoire (admin, radiologue) | | En attente de la colonne role |
| Compte désactivé refusé | | En attente de la colonne is_active |
| Notification après changement de mot de passe | | À faire |
| Journalisation des connexions et échecs | | À voir avec la personne chargée de l'audit |
