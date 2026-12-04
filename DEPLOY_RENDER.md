# Déployer ADS AUTOMOBILE sur Render

Tout est prêt dans ce dossier pour déployer votre site WordPress **ADS AUTOMOBILE** (avec le plugin `ads-auto-core` et le thème `ads-automobile` v2.0 pré-intégrés) sur **Render**.

## Prérequis (2 minutes)
Render fournit le serveur Web Docker, mais WordPress a besoin d'une base de données **MySQL** (Render ne propose que PostgreSQL en natif).
Vous pouvez créer une base MySQL **gratuite** sur **Aiven** (`aiven.io`) ou **TiDB Cloud** (`tidbcloud.com`) ou **Clever Cloud**, et récupérer :
- `WORDPRESS_DB_HOST` (ex: `mysql-xxx.aivencloud.com:12345`)
- `WORDPRESS_DB_NAME` (ex: `defaultdb` ou `adsauto`)
- `WORDPRESS_DB_USER`
- `WORDPRESS_DB_PASSWORD`

---

## Étapes de déploiement

1. **Pousser ce dossier sur GitHub** (un dépôt Git local est déjà initialisé) :
   ```bash
   git remote add origin https://github.com/VOTRE_COMPTE/ads-automobile.git
   git branch -M main
   git push -u origin main
   ```

2. **Créer le service sur Render** :
   - Connectez-vous sur [dashboard.render.com](https://dashboard.render.com).
   - Cliquez sur **New + → Blueprint** (ou **Web Service**).
   - Sélectionnez votre dépôt GitHub `ads-automobile`.
   - Render détectera automatiquement `render.yaml` et `Dockerfile`.
   - Renseignez les 4 variables `WORDPRESS_DB_HOST`, `WORDPRESS_DB_NAME`, `WORDPRESS_DB_USER`, `WORDPRESS_DB_PASSWORD`.

3. **Finaliser WordPress (1re ouverture)** :
   - Ouvrez l'URL Render générée (`https://ads-automobile.onrender.com`).
   - Suivez l'installation rapide WordPress (Titre : `ADS AUTOMOBILE`, Identifiant : `ADS`).
   - Allez dans **Extensions → Activer « ADS Automobile Core »** (cela crée automatiquement toutes les pages et les 8 véhicules).
   - Allez dans **Apparence → Activer « ADS AUTOMOBILE »**.
