<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demande de Rendez-vous - Clinique Médicale</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:Arial,sans-serif; background:#f5f5f5; }
        nav { background:#1a73e8; padding:15px 40px; display:flex; justify-content:space-between; align-items:center; }
        nav h1 { color:white; font-size:22px; }
        nav a { color:white; text-decoration:none; }
        .container { max-width:700px; margin:50px auto; background:white; padding:40px; border-radius:15px; box-shadow:0 10px 30px rgba(0,0,0,0.1); }
        h2 { text-align:center; color:#1a73e8; margin-bottom:30px; font-size:28px; }
        .form-group { margin-bottom:20px; }
        label { display:block; margin-bottom:8px; color:#555; font-weight:bold; }
        input, select, textarea { width:100%; padding:12px; border:2px solid #e0e0e0; border-radius:8px; font-size:16px; }
        input:focus, select:focus, textarea:focus { outline:none; border-color:#1a73e8; }
        .row { display:flex; gap:20px; }
        .row .form-group { flex:1; }
        .btn { width:100%; padding:14px; background:linear-gradient(135deg,#1a73e8,#0d47a1); color:white; border:none; border-radius:8px; font-size:18px; cursor:pointer; }
        .btn:hover { opacity:0.9; }
        .success { background:#e8f5e9; color:#2e7d32; padding:15px; border-radius:8px; margin-bottom:20px; text-align:center; }
        .back { text-align:center; margin-top:20px; }
        .back a { color:#1a73e8; text-decoration:none; }
    </style>
</head>
<body>

<nav>
    <h1>🏥 Clinique Médicale</h1>
    <a href="/">← Retour à l'accueil</a>
</nav>

<div class="container">
    <h2>📅 Demande de Rendez-vous</h2>

    @if(session('success'))
        <div class="success">✅ {{ session('success') }}</div>
    @endif

    <form method="POST" action="/rendezvous">
        @csrf
        <div class="row">
            <div class="form-group">
                <label>👤 Nom</label>
                <input type="text" name="nom" placeholder="Votre nom" required>
            </div>
            <div class="form-group">
                <label>👤 Prénom</label>
                <input type="text" name="prenom" placeholder="Votre prénom" required>
            </div>
        </div>
        <div class="form-group">
            <label>📞 Téléphone</label>
            <input type="tel" name="telephone" placeholder="0555 123 456" required>
        </div>
        <div class="form-group">
    <label>👨‍⚕️ Médecin souhaité</label>
    <select name="medecin_id" required>
        <option value="">-- Choisir un médecin --</option>
        @foreach($medecins as $medecin)
            <option value="{{ $medecin->id }}">{{ $medecin->name }}</option>
        @endforeach
    </select>
</div>
        <div class="row">
            <div class="form-group">
                <label>📅 Date souhaitée</label>
                <input type="date" name="date" required>
            </div>
            <div class="form-group">
                <label>🕐 Heure souhaitée</label>
                <input type="time" name="heure" required>
            </div>
        </div>
        <div class="form-group">
            <label>📝 Motif de la consultation</label>
            <textarea name="motif" rows="4" placeholder="Décrivez votre motif..." required></textarea>
        </div>
        <button type="submit" class="btn">Envoyer ma demande</button>
    </form>

    <div class="back">
        <a href="/">← Retour à l'accueil</a>
    </div>
</div>

</body>
</html>