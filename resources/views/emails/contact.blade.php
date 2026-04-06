<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau message de contact - L'instant</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #2d5016; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background: #f9f9f9; }
        .footer { background: #f0f0f0; padding: 20px; text-align: center; font-size: 12px; }
        .field { margin-bottom: 15px; }
        .label { font-weight: bold; color: #2d5016; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Nouveau message de contact</h1>
            <p>L'instant - Salon de coiffure végétal</p>
        </div>

        <div class="content">
            <div class="field">
                <span class="label">Nom :</span> {{ $details['name'] }} {{ $details['firstname'] }}
            </div>

            <div class="field">
                <span class="label">Email :</span> {{ $details['email'] }}
            </div>

            <div class="field">
                <span class="label">Téléphone :</span> {{ $details['phone'] }}
            </div>

            <div class="field">
                <span class="label">Sujet :</span> {{ $details['subject'] }}
            </div>

            <div class="field">
                <span class="label">Message :</span>
                <p>{{ $details['message'] }}</p>
            </div>

            <div class="field">
                <p><strong>Date d'envoi :</strong> {{ date('d/m/Y H:i') }}</p>
            </div>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} L'instant - Salon de coiffure végétal</p>
            <p>Martinique (972) - 0696 94 45 26</p>
        </div>
    </div>
</body>
</html>
