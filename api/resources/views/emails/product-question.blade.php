<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle Question - ARVISO</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #0f172a;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #0f172a; padding: 40px 20px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); border-radius: 16px; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); padding: 30px; text-align: center;">
                            <h1 style="margin: 0; color: white; font-size: 28px; font-weight: 700; letter-spacing: -0.5px;">
                                ❓ Nouvelle Question
                            </h1>
                            <p style="margin: 10px 0 0 0; color: rgba(255,255,255,0.9); font-size: 16px;">
                                via votre Showroom ARVISO
                            </p>
                        </td>
                    </tr>
                    
                    <!-- Content -->
                    <tr>
                        <td style="padding: 40px;">
                            
                            <!-- Product Info -->
                            <div style="background: rgba(99, 102, 241, 0.1); border: 1px solid rgba(99, 102, 241, 0.3); border-radius: 12px; padding: 20px; margin-bottom: 30px;">
                                <p style="margin: 0; color: #94a3b8; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Produit concerné
                                </p>
                                <h2 style="margin: 8px 0 0 0; color: #f8fafc; font-size: 22px; font-weight: 600;">
                                    {{ $product->name }}
                                </h2>
                            </div>
                            
                            <!-- Contact Info -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 30px;">
                                <tr>
                                    <td style="padding: 15px 0; border-bottom: 1px solid rgba(255,255,255,0.1);">
                                        <span style="color: #64748b; font-size: 14px;">De :</span>
                                        <span style="color: #f8fafc; font-size: 16px; font-weight: 500; margin-left: 10px;">
                                            {{ $questionData['name'] }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 15px 0; border-bottom: 1px solid rgba(255,255,255,0.1);">
                                        <span style="color: #64748b; font-size: 14px;">Email :</span>
                                        <a href="mailto:{{ $questionData['email'] }}" style="color: #6366f1; font-size: 16px; font-weight: 500; margin-left: 10px; text-decoration: none;">
                                            {{ $questionData['email'] }}
                                        </a>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- Question -->
                            <div>
                                <p style="margin: 0 0 12px 0; color: #94a3b8; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Question
                                </p>
                                <div style="background: rgba(255,255,255,0.03); border-radius: 12px; padding: 20px; border-left: 4px solid #6366f1;">
                                    <p style="margin: 0; color: #f8fafc; font-size: 16px; line-height: 1.6;">
                                        {{ $questionData['message'] }}
                                    </p>
                                </div>
                            </div>
                            
                            <!-- Reply Button -->
                            <div style="text-align: center; margin-top: 35px;">
                                <a href="mailto:{{ $questionData['email'] }}?subject=Re: Question sur {{ $product->name }}" 
                                   style="display: inline-block; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: white; text-decoration: none; padding: 14px 32px; border-radius: 50px; font-size: 16px; font-weight: 600; box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4);">
                                    📧 Répondre à {{ $questionData['name'] }}
                                </a>
                            </div>
                            
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="padding: 25px; text-align: center; border-top: 1px solid rgba(255,255,255,0.05);">
                            <p style="margin: 0; color: #64748b; font-size: 13px;">
                                Cet email a été envoyé via <strong style="color: #8b5cf6;">ARVISO</strong> · La plateforme AR
                            </p>
                        </td>
                    </tr>
                    
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
