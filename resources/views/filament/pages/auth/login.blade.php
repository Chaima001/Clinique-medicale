<style>
    .fi-simple-layout { padding: 0 !important; max-width: 100% !important; }
    .fi-simple-main { padding: 0 !important; width: 100% !important; }
</style>
<div style="min-height:100vh; display:flex; font-family:Arial,sans-serif; position:fixed; top:0; left:0; width:100%; height:100%;">

    <!-- GAUCHE BLEUE -->
    <div style="width:50%; background:linear-gradient(135deg,#1a73e8,#0d47a1); display:flex; flex-direction:column; justify-content:center; align-items:center; color:white; padding:40px;">
        <div style="font-size:80px;">🏥</div>
        <h1 style="font-size:32px; margin:20px 0 10px;">Clinique Médicale</h1>
        <p style="font-size:16px; text-align:center; opacity:0.9;">Votre santé est notre priorité<br>Des soins de qualité pour toute la famille</p>
        <div style="margin-top:40px; font-size:14px; opacity:0.8;">
            <p>🩺 Consultations médicales</p>
            <p>📅 Rendez-vous en ligne</p>
            <p>👨‍⚕️ Équipe de spécialistes</p>
        </div>
    </div>

    <!-- DROITE FORMULAIRE -->
    <div style="width:50%; display:flex; justify-content:center; align-items:center; background:#f5f5f5;">
        <div style="background:white; padding:50px; border-radius:15px; box-shadow:0 10px 30px rgba(0,0,0,0.1); width:90%; max-width:400px;">
            <h2 style="text-align:center; color:#1a73e8; margin-bottom:30px; font-size:28px;">Se connecter</h2>
            <x-filament-panels::form id="form" wire:submit="authenticate">
                {{ $this->form }}
                <button type="submit" style="width:100%; padding:14px; background:linear-gradient(135deg,#1a73e8,#0d47a1); color:white; border:none; border-radius:8px; font-size:18px; cursor:pointer; margin-top:20px;">
                    Se connecter
                </button>
            </x-filament-panels::form>
            <div style="text-align:center; margin-top:20px;">
                <a href="/" style="color:#1a73e8; text-decoration:none;">← Retour à l'accueil</a>
            </div>
        </div>
    </div>

</div>