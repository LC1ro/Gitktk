<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Статус заявки изменён</title>
</head>
<body style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px;">
    <h2>Статус вашей заявки изменён</h2>

    <p>Заявка <strong>«{{ $submission_title }}»</strong> в конкурсе <strong>«{{ $contest_title }}»</strong>
       изменила статус.</p>

    <table style="border-collapse: collapse; width: 100%; margin: 20px 0;">
        <tr>
            <td style="padding: 8px; border: 1px solid #ddd; background: #f5f5f5;">Старый статус</td>
            <td style="padding: 8px; border: 1px solid #ddd;">{{ $old_status }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #ddd; background: #f5f5f5;">Новый статус</td>
            <td style="padding: 8px; border: 1px solid #ddd;"><strong>{{ $new_status }}</strong></td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #ddd; background: #f5f5f5;">Время</td>
            <td style="padding: 8px; border: 1px solid #ddd;">{{ $changed_at }}</td>
        </tr>
    </table>

    <p style="color: #666; font-size: 12px;">Это автоматическое уведомление от платформы сбора работ на конкурс.</p>
</body>
</html>
