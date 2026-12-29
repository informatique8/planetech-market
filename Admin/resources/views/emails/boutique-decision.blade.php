<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Décision dossier Planetech</title>
</head>
<body style="font-family: Arial, sans-serif; color: #1f2937; line-height: 1.5; margin: 0; padding: 24px; background: #f6f9f7;">
  <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 10px; padding: 24px; border: 1px solid #e5e7eb;">
    <h2 style="margin-top: 0; color: #111827;">Planetech Market</h2>

    <p>Bonjour <strong>{{ $boutique->responsable }}</strong>,</p>

    @if($decision === 'valide')
      <p>
        Bonne nouvelle : le dossier de votre boutique <strong>{{ $boutique->nom }}</strong> a été validé par notre équipe.
      </p>
      <p>
        Pour activer votre boutique et la rendre visible et vérifiée, veuillez régler les frais d'activation de
        <strong>2 000 FCFA</strong> depuis votre tableau de bord vendeur.
      </p>
    @else
      <p>
        Après examen, le dossier de votre boutique <strong>{{ $boutique->nom }}</strong> n'a pas pu être validé en l'état.
      </p>
      <div style="background: #fef2f2; border-left: 4px solid #dc2626; padding: 12px 16px; margin: 16px 0; border-radius: 4px;">
        <strong>Motif du refus :</strong><br>
        <span>{{ $motif }}</span>
      </div>
      <p>
        Vous pouvez corriger les éléments demandés puis soumettre à nouveau votre dossier depuis votre espace vendeur.
      </p>
    @endif

    <p style="margin-bottom: 0; color: #6b7280; font-size: 13px;">
      Équipe Planetech Sarl
    </p>
  </div>
</body>
</html>