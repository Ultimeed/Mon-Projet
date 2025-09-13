<?php
    require '../../Asset/PHPMailer/src/SMTP.php';
    require '../../Asset/PHPMailer/src/PHPMailer.php';

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'kepcode237@gmail.com';
        $mail->Password = 'hlwu zzis xwss sggn';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('kepcode237@gmail.com', 'Inscriptions');
        $mail->addAddress('ashleykenne12@gmail.com', 'Ashley');

        $mail->isHtml(true);
        $mail->Subject = 'Rapport de semaine';
        $mail->Body = '
        
             <!DOCTYPE html>
            <html lang=\'fr\'>
            <head>
                <meta charset=\'UTF-8\'>
                <meta name=\'viewport\' content=\'width=device-width, initial-scale=1.0\'>
                <title>Confirmation d\'achat</title>
                <style>
                    .code-container {
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        gap: 10px; /* Espace entre les images */
                    }
                    .code-container img {
                        width: 100px; /* Largeur des images */
                        height: auto; /* Hauteur ajustée automatiquement */
                    }
                </style>
            </head>
            <body style=\'font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0;\'>
                <table align=\'center\' width=\'100%\' cellpadding=\'0\' cellspacing=\'0\' style=\'max-width: 600px; margin: 0 auto; background-color: #ffffff; border: 1px solid #dddddd;\'>
                    <tr>
                        <td style=\'padding: 20px; text-align: center; background-color: #0A3314FF; color: #ffffff;\'>
                            <h1 style=\'margin: 0; font-size: 24px;\'>Merci pour votre achat, Ashley !</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style=\'padding: 20px;\'>
                            <p style=\'font-size: 16px; color: #333333;\'>Si vous avez des questions, n\'hésitez pas à nous contacter.</p>
                        </td>
                    </tr>
                    <tr>
                        <td style=\'padding: 20px; text-align: center;\'>
                            <h3 style=\'font-size: 18px; color: #333333;\'>Votre code QR et code-barres :</h3>
                            
                        </td>
                    </tr>
                    <tr>
                        <td style=\'padding: 20px; text-align: center; background-color: #f8f9fa; color: #666666;\'>
                            <p style=\'margin: 0; font-size: 14px;\'>© 2025 KepCode. Tous droits réservés.</p>
                            <p style=\'margin: 0; font-size: 14px;\'>Email : kepcode237@gmail.com | Téléphone : (+237) 600 000 000</p>
                        </td>
                    </tr>
                </table>
            </body>
            </html>
        
        
        
        
        ';
        $mail->AltBody = 'ceci est un mail de test';

        $mail->send();
        echo 'Mail envoyer';
    } catch (Exception $e) {
        echo 'Echec d\'envoi de mail';
    }


?>