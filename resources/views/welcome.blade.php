<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinique Médicale</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; color: #333; }
        
        /* NAVBAR */
        nav {
            background: #1a73e8;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        nav h1 { color: white; font-size: 24px; }
        nav a {
            color: white;
            text-decoration: none;
            background: white;
            color: #1a73e8;
            padding: 8px 20px;
            border-radius: 5px;
            font-weight: bold;
        }

        /* HERO */
        .hero {
            background: linear-gradient(135deg, #1a73e8, #0d47a1);
            color: white;
            text-align: center;
            padding: 100px 20px;
        }
        .hero h2 { font-size: 48px; margin-bottom: 20px; }
        .hero p { font-size: 20px; margin-bottom: 30px; }
        .hero a {
            background: white;
            color: #1a73e8;
            padding: 15px 40px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            font-size: 18px;
        }

        /* SERVICES */
        .services {
            padding: 60px 40px;
            text-align: center;
            background: #f5f5f5;
        }
        .services h2 { font-size: 36px; margin-bottom: 40px; color: #1a73e8; }
        .cards {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            width: 250px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .card h3 { color: #1a73e8; margin-bottom: 10px; font-size: 22px; }

        /* CONTACT */
        .contact {
            background: #1a73e8;
            color: white;
            text-align: center;
            padding: 60px 20px;
        }
        .contact h2 { font-size: 36px; margin-bottom: 20px; }
        .contact p { font-size: 18px; margin-bottom: 10px; }

        /* FOOTER */
        footer {
            background: #0d47a1;
            color: white;
            text-align: center;
            padding: 20px;
        }
    </style>
</head>
<body>

    <nav>
        <h1>🏥 Clinique Médicale</h1>
        <a href="/admin">Espace Médical</a>
    </nav>

    <div class="hero">
        <h2>Bienvenue à la Clinique Médicale</h2>
        <p>Votre santé est notre priorité — Des soins de qualité pour toute la famille</p>
        <a href="/rendezvous">Prendre un rendez-vous</a>
    </div>

    <div class="services">
        <h2>Nos Services</h2>
        <div class="cards">
            <div class="card">
                <h3>🩺 Consultation</h3>
                <p>Consultations médicales générales et spécialisées</p>
            </div>
            <div class="card">
                <h3>📅 Rendez-vous</h3>
                <p>Prise de rendez-vous rapide et facile en ligne</p>
            </div>
            <div class="card">
                <h3>👨‍⚕️ Spécialistes</h3>
                <p>Une équipe de médecins qualifiés à votre service</p>
            </div>
            <div class="card">
                <h3>🏥 Urgences</h3>
                <p>Service d'urgence disponible 24h/24 et 7j/7</p>
            </div>
        </div>
    </div>

    <div class="contact">
        <h2>Contactez-nous</h2>
        <p>📍 123 Rue de la Santé, Annaba</p>
        <p>📞 +213 555 123 456</p>
        <p>✉️ contact@clinique.com</p>
    </div>

    <footer>
        <p>© 2026 Clinique Médicale — Tous droits réservés</p>
    </footer>

</body>
</html>