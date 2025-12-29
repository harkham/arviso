# Sécurité des Widgets 3D (Arviso)

Ce document détaille les mesures de sécurité mises en place pour protéger la propriété intellectuelle des modèles 3D et empêcher l'utilisation abusive des widgets d'intégration (embed).

## 🛡️ Vue d'ensemble

Le système repose sur deux niveaux de protection complémentaires :

1.  **Restriction par Domaine (Whitelist)** : Contrôle *où* le widget peut s'afficher.
2.  **URLs Signées (Signed URLs)** : Contrôle *qui* peut télécharger le fichier et *combien de temps*.

---

## 1. Restriction par Domaine (Domain Whitelisting)

Cette sécurité empêche des sites non autorisés d'utiliser votre bande passante et vos modèles en intégrant simplement votre code widget.

### Fonctionnement
Lorsqu'un widget se charge sur une page web, il interroge l'API (`/api/widget/{id}`). L'API vérifie l'en-tête HTTP `Origin` ou `Referer` de la requête.

- **Si aucune restriction n'est configurée** (défaut) : Le widget fonctionne partout.
- **Si des domaines sont configurés** : L'API compare l'origine de la requête avec la liste autorisée.
    - ✅ Domaine autorisé : L'API renvoie les infos du modèle.
    - ❌ Domaine non autorisé : L'API renvoie une erreur `403 Forbidden`.

### Configuration
La configuration se fait par utilisateur, via la base de données (table `users`) ou l'API de profil.

**Colonne BDD :** `allowed_embed_domains` (JSON)

**Exemple de valeur JSON :**
```json
["client-vip.com", "preprod.client.com", "partenaire-exclusif.fr"]
```

*Note : La vérification est souple (contient le domaine), donc "client-vip.com" autorisera "www.client-vip.com" et "shop.client-vip.com".*

---

## 2. URLs Signées (Signed URLs)

Cette sécurité empêche le vol de liens et le "hotlinking" (utilisation directe du lien `.glb` sur un autre site).

### Fonctionnement
Au lieu de renvoyer l'URL publique et permanente de Cloudflare R2 (`https://pub-xxx.r2.dev/model.glb`), l'API génère une URL temporaire signée cryptographiquement.

**Exemple d'URL générée :**
`https://pub-xxx.r2.dev/model.glb?X-Amz-Algorithm=AWS4-HMAC-SHA256&X-Amz-Credential=...&X-Amz-Expires=900&X-Amz-Signature=...`

### Caractéristiques
- **Durée de vie :** 15 minutes.
- **Usage Unique (au sens temporel) :** Après 15 minutes, le lien devient invalide. Si quelqu'un copie ce lien pour le mettre sur son propre site, il cessera de fonctionner très rapidement.
- **Compatibilité AR :** Cette méthode est compatible avec QuickLook (iOS) et SceneViewer (Android) car le lien reste valide pendant la session utilisateur.

### ⚠️ Requis Infrastructure (Cloudflare R2)
Pour que cette mesure soit efficace à 100%, votre bucket Cloudflare R2 ne doit **PAS** être public. Il doit être **Privé**.
Seul votre serveur (qui possède les clés d'API R2) doit avoir le droit de générer ces liens d'accès.

---

## 3. Limites Connues

Il est important de noter qu'il n'existe pas de protection absolue sur le Web ("Si vous pouvez le voir, vous l'avez téléchargé").

- **Ce que ça protège :** L'utilisation abusive simple, le hotlinking, l'intégration non autorisée sur des sites concurrents.
- **Ce que ça ne protège pas :** Un utilisateur techniquement compétent peut toujours récupérer le fichier `.glb` s'il analyse le trafic réseau *pendant* les 15 minutes de validité et télécharge le fichier manuellement. C'est inhérent au fonctionnement du WebGL/Web.

## Résumé Technique des fichiers modifiés

- **Migration :** `2025_12_29_114512_add_allowed_embed_domains_to_users_table.php` (Ajout colonne JSON).
- **Modèle User :** `app/Models/User.php` (Casts et fillable pour `allowed_embed_domains`).
- **Contrôleur Widget :** `app/Http/Controllers/WidgetController.php` (Logique de vérification de domaine + Génération des URLs signées).
- **Contrôleur Profil :** `app/Http/Controllers/UserProfileController.php` (Permet la mise à jour des domaines autorisés via l'API).
