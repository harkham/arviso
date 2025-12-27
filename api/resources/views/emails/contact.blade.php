<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .content { background: #fff; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
        .label { font-weight: bold; color: #555; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Nouveau message de contact (Landing Page)</h2>
        </div>
        <div class="content">
            <p><span class="label">Nom :</span> {{ $data['name'] }}</p>
            <p><span class="label">Email :</span> {{ $data['email'] }}</p>
            <hr>
            <p><span class="label">Message :</span></p>
            <p style="white-space: pre-wrap;">{{ $data['message'] }}</p>
        </div>
    </div>
</body>
</html>
