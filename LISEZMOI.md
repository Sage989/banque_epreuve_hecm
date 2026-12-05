# Mise en place
1. Importer sql/schema.sql dans MySQL (base hecm_banque).
2. Créer le 1er admin : php setup_admin.php "Nom" email "MotDePasse" ; puis SUPPRIMER setup_admin.php.
3. Admin > Liste officielle : importer les matricules (MATRICULE;Nom par ligne).
4. Dossier à placer sous htdocs/EduckHECM (sinon modifier BASE_URL dans config/auth.php).
5. Admin > Filières puis Épreuves : à renseigner avant d'ouvrir les inscriptions (le formulaire exige une filière).
6. Le dossier uploads/ doit être inscriptible par PHP.

# Avant le lancement (obligatoire)
- Renseigner config/site.php : tout ce qui est marqué [À COMPLÉTER] (adresse, e-mail de contact, hébergeur, directeur de publication, domaine, référence APDP).
- Accomplir les formalités préalables auprès de l'APDP (www.apdp.bj) AVANT d'ouvrir le site, puis inscrire la référence dans config/site.php.
- Brancher le nom de domaine et activer HTTPS (le cookie de session passe alors en « secure » automatiquement).
- Faire relire les pages légales (confidentialité, CGU, cookies, mentions légales) par un juriste béninois.
- Vérifier que .htaccess est pris en compte par le serveur (config/, includes/, sql/, uploads/ doivent être inaccessibles directement).
- Changer VERSION_LEGALE et DATE_MAJ_LEGALE dans config/site.php à chaque modification des textes.
