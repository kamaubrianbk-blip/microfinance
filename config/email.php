<?php
class EmailConfig {
    const SMTP_HOST = 'smtp.gmail.com';
    const SMTP_USERNAME = 'kisiilegalaid@gmail.com';
    const SMTP_PASSWORD = 'cdfpzvkszmzthjgw';
    const SMTP_PORT = 587;
    const SMTP_SECURE = 'tls';
    
    const FROM_EMAIL = 'noreply@microfinance.org';
    const FROM_NAME = 'MicroFinance App';
    const REPLY_TO = 'support@microfinance.org';
    
    const OTP_SUBJECT = 'Your Login Verification Code';
    const OTP_EXPIRY_MINUTES = 10;
}
?>