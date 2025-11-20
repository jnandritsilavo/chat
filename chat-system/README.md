# 💬 Chat Instantané - Capsule Corp

## Installation rapide

### Structure du projet
```
chat-system/
├── application/
│   ├── controllers/
│   │   └── Chat.php                    Contrôleur principal
│   ├── models/
│   │   └── Chat_model.php              Modèle de données
│   └── views/
│       └── chat/
│           ├── header.php              Header avec CSS
│           ├── footer.php              Footer
│           ├── index.php               Liste des conversations
│           └── conversation.php        Vue du chat
├── sql/
│   └── update_database.sql             Script de migration
└── docs/
    ├── README.md                       Guide d'installation détaillé
    ├── AMELIORATIONS.md                Détails des améliorations
    ├── NOUVEAU_MESSAGE.md              Guide nouveau message
    └── DOCUMENTATION_COMPLETE.md       Documentation complète
```

## 🚀 Installation en 4 étapes

### 1️⃣ Base de données
Exécutez le fichier `sql/update_database.sql` dans phpMyAdmin ou via ligne de commande :
```sql
mysql -u votre_user -p votre_database < sql/update_database.sql
```

### 2️⃣ Copier les fichiers
Copiez le contenu du dossier `application/` vers votre projet CodeIgniter :

```bash
# Depuis le dossier chat-system/
cp -r application/* /chemin/vers/votre/projet/application/
```

Ou manuellement :
- `application/controllers/Chat.php` → `application/controllers/`
- `application/models/Chat_model.php` → `application/models/`
- `application/views/chat/*` → `application/views/chat/`

### 3️⃣ Configuration
Dans votre `application/config/config.php` :
```php
$config['base_url'] = 'http://votre-domaine.com/';
```

Assurez-vous que votre système d'authentification stocke l'ID utilisateur :
```php
// Lors de la connexion utilisateur
$this->session->set_userdata('user_id', $user_uniqid);
```

### 4️⃣ Routes (optionnel)
Dans `application/config/routes.php` :
```php
$route['chat'] = 'chat/index';
$route['chat/conversation/(:any)'] = 'chat/conversation/$1';
```

## ✅ C'est prêt !

Accédez à votre chat : `http://votre-domaine.com/chat`

## 📚 Documentation

- **[docs/README.md](docs/README.md)** - Guide d'installation détaillé
- **[docs/AMELIORATIONS.md](docs/AMELIORATIONS.md)** - Toutes les améliorations du design
- **[docs/NOUVEAU_MESSAGE.md](docs/NOUVEAU_MESSAGE.md)** - Guide de la fonctionnalité "Nouveau message"
- **[docs/DOCUMENTATION_COMPLETE.md](docs/DOCUMENTATION_COMPLETE.md)** - Documentation technique complète

## ✨ Fonctionnalités principales

✅ Chat en temps réel avec polling automatique  
✅ Composer un nouveau message (bouton ✏️)  
✅ Liste des conversations avec badges non lus  
✅ Recherche d'utilisateurs en temps réel  
✅ Design premium moderne avec animations  
✅ 100% responsive (Desktop, Tablet, Mobile)  
✅ Indicateurs de présence en ligne  
✅ Double coche pour messages lus  

## 🎨 Aperçu

### Design moderne
- Gradient violet/bleu élégant
- Glassmorphism effect
- Animations fluides
- Palette de couleurs Indigo

### Interface intuitive
- Modal de nouveau message
- Recherche instantanée
- Filtres par onglets
- Scroll automatique

## 🔧 Configuration requise

- **PHP** : 7.4 ou supérieur
- **MySQL** : 5.7 ou supérieur
- **CodeIgniter** : 3.x
- **jQuery** : 3.6+
- **Bootstrap** : 5.3+

## 🎯 Table utilisée

Le système utilise votre table `system_user` avec :
- `uniqid` → ID utilisateur
- `first_name` → Prénom
- `name` → Nom de famille
- `email_address` → Email
- `profile_photo` → Photo de profil
- `status` → Statut actif/inactif

## 📞 Support

Pour toute question, consultez :
1. La documentation dans le dossier `docs/`
2. Les commentaires dans le code source
3. La console du navigateur (F12) pour le débogage

## 📄 Licence

Libre d'utilisation pour projets personnels et commerciaux.

---

**Développé avec ❤️ pour Capsule Corp**  
Version 2.0 - Novembre 2025
