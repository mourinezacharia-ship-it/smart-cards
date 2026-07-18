<<<<<<< HEAD
# 🎴 SmartCard TZ — Mfumo wa Kusimamia Kadi za Matukio

Mfumo kamili wa kutengeneza na kusimamia kadi za matukio mbalimbali kama Graduation, Harusi, Siku za Kuzaliwa, Anniversary, Baby Shower na mengine.

## Mahitaji ya Mfumo

- PHP 8.0+
- MySQL 5.7+ / MariaDB 10.4+
- Apache/Nginx na mod_rewrite
- XAMPP / WAMP / Laragon (kwa maendeleo ya ndani)

## Hatua za Kufunga (Installation)

### 1. Pakua na Weka Faili
```bash
# Nakili folda yote kwenye folda ya web server
# XAMPP: C:/xampp/htdocs/smart-cards/
# Linux: /var/www/html/smart-cards/
```

### 2. Tengeneza Database
```sql
-- Fungua phpMyAdmin au MySQL terminal
-- Endesha faili: database.sql
mysql -u root -p < database.sql
```

### 3. Badilisha Mipangilio (Config)
Fungua `includes/config.php` na ubadilishe:
```php
define('DB_HOST', 'localhost');      // Seva ya database
define('DB_USER', 'root');           // Jina la mtumiaji wa DB
define('DB_PASS', '');               // Nywila ya DB
define('DB_NAME', 'smart_cards_db'); // Jina la database
define('SITE_URL', 'http://localhost/smart-cards'); // URL ya mfumo
```

### 4. Tengeneza Folda za Faili
```bash
mkdir -p assets/uploads
chmod 755 assets/uploads
```

### 5. Ingia Mara ya Kwanza
- **Admin**: admin@smartcards.co.tz | Nywila: `password`
  *(Badilisha nywila hii mara tu baada ya kuingia!)*

## Muundo wa Faili

```
smart-cards/
├── index.php              # Ukurasa wa kwanza
├── login.php              # Kuingia
├── register.php           # Kujisajili
├── dashboard.php          # Dashibodi ya mtumiaji
├── logout.php             # Kutoka
├── profile.php            # Profaili
├── notifications.php      # Arifa
├── templates.php          # Tazama templates
├── database.sql           # Schema ya database
├── includes/
│   ├── config.php         # Mipangilio na msaada
│   ├── header.php         # Kichwa cha ukurasa
│   └── footer.php         # Mwisho wa ukurasa
├── admin/
│   ├── index.php          # Dashibodi ya admin
│   ├── cards.php          # Simamia kadi zote
│   ├── review-card.php    # Kagua na idhinisha kadi
│   ├── templates.php      # Simamia templates
│   └── users.php          # Simamia watumiaji
├── user/
│   ├── create-card.php    # Tengeneza kadi (wizard)
│   ├── my-cards.php       # Kadi zangu
│   └── view-card.php      # Tazama kadi moja
└── assets/
    ├── css/style.css      # Mtindo wa mfumo
    ├── js/main.js         # JavaScript
    └── uploads/           # Picha na faili
```

## Jinsi Inavyofanya Kazi

### Mtumiaji wa Kawaida
1. **Jiandikishe** - Fungua akaunti na jina, barua pepe, nywila
2. **Chagua Template** - Chagua template ya aina inayofaa (Graduation, Harusi, nk)
3. **Andika Kadi** - Jaza kichwa, ujumbe, tarehe, mahali (preview hai!)
4. **Ongeza Wageni** - Weka majina na barua pepe za waalikwa
5. **Wasilisha** - Tuma kadi kwa admin kwa ukaguzi

### Admin
1. **Angalia Dashboard** - Ona takwimu na kadi zinazosubiri
2. **Kagua Kadi** - Angalia kadi vizuri na template yake
3. **Idhinisha au Kataa** - Idhinisha (na maelezo) au kataa (na sababu)
4. **Tuma kwa Wageni** - Baada ya idhini, tuma kadi kwa wageni wote
5. **Simamia Templates** - Washa/Zima templates

### Mwalikajiwa
- Anapata arifa kwenye akaunti yake mara kadi inapotumwa
- Anaweza kutazama kadi na kujibu RSVP (Kubali/Kataa)

## Vipengele Vilivyopo

- ✅ Usajili na kuingia kwa usalama (bcrypt passwords)
- ✅ Templates 5 zilizojengwa (Grad, Wedding, Birthday, Anniversary, Baby Shower)
- ✅ Wizard wa hatua 4 kutengeneza kadi
- ✅ Hakiki ya moja kwa moja (live preview) ya kadi
- ✅ Mfumo wa idhini za admin
- ✅ Mfumo wa arifa
- ✅ Orodha ya wageni na RSVP
- ✅ Kuchapisha kadi
- ✅ Upafutaji (filter) kwa aina na hali
- ✅ Dashibodi za takwimu (admin & mtumiaji)
- ✅ Muundo unaofaa simu (responsive)

## Kwa Maendeleo Zaidi

- Unganisha barua pepe halisi (PHPMailer) kutuma kadi kwa wageni
- Ongeza zaidi ya templates
- Ongeza malipo ya mkondoni (M-Pesa)
- Ongeza uwezo wa kupakia picha za kibinafsi
=======
# smart-cards
>>>>>>> 65bab644eaa6e0d11e0f2b81fc81a90f29873f87
