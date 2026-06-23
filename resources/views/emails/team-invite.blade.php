<!DOCTYPE html>
<html>
<head>
    <title>Undangan Bergabung WMS</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f3f4f6; padding: 20px;">
    <div style="max-w: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <h2 style="color: #1e3a8a; margin-top: 0;">Halo!</h2>
        <p style="color: #4b5563; font-size: 16px;">Anda telah diundang untuk bergabung ke sistem <strong>Warehouse Management System (WMS) PT Duta Dimensi</strong> sebagai <strong>{{ strtoupper($invite->role) }}</strong>.</p>
        
        <p style="color: #4b5563; font-size: 16px;">Silakan klik tombol di bawah ini untuk membuat nama profil, username, mengatur password, dan mengaktifkan akun Anda:</p>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ route('accept-invite', $invite->token) }}" style="background-color: #9333ea; color: white; padding: 14px 28px; text-decoration: none; border-radius: 8px; font-weight: bold; display: inline-block; font-size: 16px;">
                Terima Undangan & Aktivasi Akun
            </a>
        </div>

        <p style="color: #4b5563; font-size: 14px;">Nomor HP pemulihan yang didaftarkan Admin: <strong>{{ $invite->phone_number }}</strong></p>

        <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 25px 0;">
        <p style="color: #9ca3af; font-size: 12px; margin-bottom: 0;">Jika Anda tidak merasa menerima undangan ini, abaikan saja email ini.</p>
    </div>
</body>
</html>