# Banque d'épreuves HECM

Site PHP / MySQL donnant accès aux anciennes épreuves aux étudiants de l'université. Accès réservé aux comptes vérifiés par matricule.

## Installation locale
1. Importer `sql/schema.sql` dans MySQL.
2. Copier `config/connexion.example.php` vers `config/connexion.php` et y mettre les identifiants de la base.
3. Créer un administrateur : `php setup_admin.php "Nom" email "MotDePasse"`.
4. Placer le dossier dans `htdocs/EduckHECM` (sinon adapter `BASE_URL` dans `config/auth.php`).

Voir `LISEZMOI.md` pour la liste complète des étapes avant mise en ligne.

## Ne jamais publier ici
- `config/connexion.php` (identifiants réels, ignoré par Git)
- les PDF d'épreuves (`uploads/`, ignoré par Git)
- la liste des matricules ou toute donnée d'étudiant

## Droits d'utilisation
Tous droits réservés. Le code source est visible publiquement, mais il n'est accompagné d'aucune licence : il ne peut pas être copié, modifié, réutilisé ni redistribué sans l'autorisation écrite de son auteur.

Composants tiers, soumis à leurs propres licences : Font Awesome Free (icônes CC BY 4.0, polices SIL OFL 1.1, code MIT), fichiers dans `css/fa/` et `css/webfonts/`.
