# Resend API Integration Setup Guide

This guide explains how to set up and use Resend API as your email service provider for the AW-Academy application.

## 🚀 Quick Start

### 1. Get Your Resend API Key

1. Sign up for a free account at [https://resend.com](https://resend.com)
2. Verify your domain (recommended) or use the default resend.dev domain for testing
3. Navigate to the API Keys section in your dashboard
4. Create a new API key and copy it

### 2. Configure Environment Variables

Update your `.env` file with your Resend API key:

```env
MAIL_MAILER=resend
# For testing, use Resend's default domain:
MAIL_FROM_ADDRESS="onboarding@resend.dev"
MAIL_FROM_NAME="${APP_NAME}"

# Resend API Configuration
RESEND_API_KEY=your_resend_api_key_here
```

**⚠️ Important Domain Restrictions:**

- You can only send emails to your own email address (aw@albertandwandconsultancy.com) when using Resend's default domain
- To send emails to other recipients, you must verify your custom domain at https://resend.com/domains
- Once verified, you can change MAIL_FROM_ADDRESS to use your verified domain

### 3. Test Your Configuration

Run the email test command:

```bash
php artisan email:test your-email@example.com
```

## 📧 Email Services Available

### Course Invoice Emails

- **Purpose**: Sends course registration invoices to students
- **Service**: `EmailService::sendCourseInvoiceEmail($invoice, $studentEmail)`
- **Mail Class**: `CourseInvoiceMail`

### Admin Notifications

- **Purpose**: Notifies administrators about new course registrations
- **Service**: `EmailService::sendAdminRegistrationNotification($user, $course, $invoice, $registrationData)`
- **Mail Class**: `NewRegistrationAdminMail`

### Payment Confirmations

- **Purpose**: Sends payment confirmation emails (ready for implementation)
- **Service**: `EmailService::sendPaymentConfirmationEmail($payment, $user)`

### General Notifications

- **Purpose**: Send custom notification emails
- **Service**: `EmailService::sendNotificationEmail($to, $subject, $view, $data)`

## 🔧 Configuration Details

### Mail Configuration (`config/mail.php`)

The Resend mailer is configured as follows:

```php
'resend' => [
    'transport' => 'resend',
    'key' => env('RESEND_API_KEY'),
],
```

### Environment Variables

| Variable            | Description          | Example                                |
| ------------------- | -------------------- | -------------------------------------- |
| `MAIL_MAILER`       | Mail driver to use   | `resend`                               |
| `MAIL_FROM_ADDRESS` | Default sender email | `noreply@albertandwandconsultancy.com` |
| `MAIL_FROM_NAME`    | Default sender name  | `Albert and Wand Consultancy`          |
| `RESEND_API_KEY`    | Your Resend API key  | `re_123456789...`                      |

## 🧪 Testing

### Command Line Testing

```bash
# Test with specific email
php artisan email:test user@example.com

# Test interactively
php artisan email:test
```

### Programmatic Testing

```php
use App\Services\EmailService;

// Test email configuration
$result = EmailService::testEmailConfiguration('test@example.com');

if ($result['status']) {
    echo "Email sent successfully!";
} else {
    echo "Error: " . $result['message'];
}

// Check service status
$status = EmailService::getServiceStatus();
print_r($status);
```

## 📊 Monitoring

All email operations are logged with detailed information:

- **Success logs**: Include recipient, email type, and timestamp
- **Error logs**: Include error messages, stack traces, and context
- **Configuration logs**: Track mailer settings and API key status

Logs can be found in: `storage/logs/laravel.log`

## 🔒 Security Best Practices

1. **API Key Security**: Never commit your API key to version control
2. **Domain Verification**: Verify your domain in Resend for better deliverability
3. **Rate Limiting**: Be aware of Resend's rate limits for your plan
4. **Error Handling**: All email operations have try-catch blocks to prevent application crashes

## 🛠️ Troubleshooting

### Common Issues

1. **"Resend API Key not configured"**
    - Ensure `RESEND_API_KEY` is set in your `.env` file
    - Run `php artisan config:clear` to clear config cache

2. **"Failed to authenticate with Resend"**
    - Verify your API key is correct
    - Check if your API key has the necessary permissions

3. **"Domain not verified"**
    - Verify your sending domain in Resend dashboard
    - For testing, you can use the default resend.dev domain

### Debug Mode

Enable debug logging to see detailed email operations:

```php
// In your .env file
LOG_LEVEL=debug
```

## 📚 Additional Resources

- [Resend Documentation](https://resend.com/docs)
- [Laravel Mail Documentation](https://laravel.com/docs/mail)
- [Resend PHP SDK](https://github.com/resend/resend-php)

## 🔄 Migration from SMTP

If you're migrating from SMTP (like Gmail):

1. Update `MAIL_MAILER=resend` in `.env`
2. Remove old SMTP settings (MAIL_HOST, MAIL_PORT, etc.)
3. Add `RESEND_API_KEY`
4. Test with `php artisan email:test`

## 📈 Next Steps

1. **Domain Verification**: Verify your domain for better deliverability
2. **Email Templates**: Customize email templates in `resources/views/emails/`
3. **Analytics**: Monitor email performance in Resend dashboard
4. **Advanced Features**: Explore Resend's advanced features like webhooks, templates, etc.

## 🆘 Support

For issues related to:

- **Resend API**: Contact Resend support or check their documentation
- **Application Integration**: Check Laravel logs and application error logs
- **Email Delivery**: Monitor Resend dashboard for delivery status
