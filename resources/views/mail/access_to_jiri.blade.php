<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invitation au jiri {{ $jiri->name_project }}</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f9; font-family:Arial, Helvetica, sans-serif;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0"
       style="background-color:#f4f6f9; padding:32px 16px;">
    <tr>
        <td align="center">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                   style="max-width:520px; background-color:#ffffff; border-radius:12px; border:1px solid #e5e9f0;">
                <tr>
                    <td style="background-color:#385A87; border-radius:12px 12px 0 0; padding:20px 32px; color:#ffffff; font-size:18px; font-weight:bold;">
                        Invitation à un jiri
                    </td>
                </tr>
                <tr>
                    <td style="padding:32px; color:#1f2937; font-size:16px; line-height:1.6;">
                        <h1 style="margin:0 0 16px 0; font-size:22px; color:#111827;">
                            Bonjour {{ $contact->name }},
                        </h1>
                        <p style="margin:0 0 24px 0;">
                            Vous êtes invité(e) à participer au jiri
                            <strong>{{ $jiri->name_project }}</strong>.
                            Cliquez sur le bouton ci-dessous pour y accéder.
                        </p>
                        <table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 0 24px 0;">
                            <tr>
                                <td style="background-color:#385A87; border-radius:8px;">
                                    <a href="{{ route('jiri-evaluator', ['token' => $token]) }}"
                                       style="display:inline-block; padding:14px 28px; color:#ffffff; font-size:16px; font-weight:bold; text-decoration:none;">
                                        Accéder au jiri
                                    </a>
                                </td>
                            </tr>
                        </table>
                        <p style="margin:0; font-size:13px; color:#6b7280;">
                            Si le bouton ne fonctionne pas, copiez ce lien dans votre navigateur :<br>
                            <a href="{{ route('jiri-evaluator', ['token' => $token]) }}"
                               style="color:#385A87; word-break:break-all;">
                                {{ route('jiri-evaluator', ['token' => $token]) }}
                            </a>
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
