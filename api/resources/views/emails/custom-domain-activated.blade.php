<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 28px;
            font-weight: 700;
            color: #6366f1;
        }
        .content {
            background: #f8fafc;
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 20px;
        }
        h1 {
            color: #10b981;
            font-size: 24px;
            margin-bottom: 20px;
        }
        .domain-box {
            background: #fff;
            border: 2px solid #10b981;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            margin: 20px 0;
        }
        .domain-url {
            font-size: 20px;
            font-weight: 600;
            color: #6366f1;
            font-family: monospace;
        }
        .notes {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px;
            border-radius: 0 8px 8px 0;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            color: #64748b;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">ARVISO<span style="color: #f59e0b">.</span></div>
    </div>
    
    <div class="content">
        <h1>🎉 Votre domaine est actif !</h1>
        
        <p>Bonjour <strong>{{ $userName }}</strong>,</p>
        
        <p>Excellente nouvelle ! Votre domaine personnalisé a été configuré et est maintenant actif :</p>
        
        <div class="domain-box">
            <div class="domain-url">https://{{ $domain }}</div>
        </div>
        
        <p>Votre showroom est désormais accessible via cette adresse. Vous pouvez partager ce lien avec vos clients !</p>
        
        @if($notes)
        <div class="notes">
            <strong>Note de l'équipe :</strong><br>
            {{ $notes }}
        </div>
        @endif
        
        <p>Si vous avez des questions, n'hésitez pas à nous contacter.</p>
        
        <p>Cordialement,<br>L'équipe ARVISO</p>
    </div>
    
    <div class="footer">
        <p>© {{ date('Y') }} ARVISO. Tous droits réservés.</p>
    </div>
</body>
</html>
