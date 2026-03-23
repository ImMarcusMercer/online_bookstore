# Appendix A Setup Guide (Gmail SMTP)

## 1. Enable Google 2-Step Verification
1. Sign in to the Gmail account you want to use.
2. Open **Google Account**.
3. Go to **Security**.
4. Under **Signing in to Google**, enable **2-Step Verification**.
5. Finish the phone verification steps.

## 2. Create an App Password
1. Stay in **Google Account > Security**.
2. Open **App passwords**.
3. Choose:
   - **App:** Mail
   - **Device:** Windows Computer (or Other)
4. Click **Generate**.
5. Copy the 16-character app password.

## 3. Update the Laravel .env File
Use these values:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=yourgmail@gmail.com
MAIL_PASSWORD=your_generated_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=yourgmail@gmail.com
MAIL_FROM_NAME="PageTurner Bookstore"
```

Do not use your real Gmail password.

## 4. Clear Cached Config
Run:

```bash
php artisan config:clear
php artisan cache:clear
php artisan config:cache
```

## 5. Test Gmail SMTP
Run:

```bash
php artisan tinker
```

Then run:

```php
Mail::raw('Gmail SMTP Test Successful', function ($message) {
    $message->to('yourpersonalemail@example.com')
        ->subject('Laravel Gmail SMTP Test');
});
```

## 6. Where This Project Uses Gmail SMTP
- Email verification
- Password reset emails
- 2FA OTP emails
- Order placed notification
- Order status change notification
- Admin new order alert
- Admin new review alert
- 2FA enabled / disabled notices

## 7. Common Fixes
- **Authentication failed:** use the App Password, not the Gmail password.
- **Could not connect to host:** verify `MAIL_PORT=587` and `MAIL_ENCRYPTION=tls`.
- **Local SSL issue:** use the optional SMTP stream SSL bypass only for local development.
