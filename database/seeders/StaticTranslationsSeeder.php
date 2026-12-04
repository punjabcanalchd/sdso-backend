<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StaticTranslationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $translations = [
            // Header
            [
                'group' => 1,
                'key' => 'Header.HeadLine',
                'en' => 'State Dam Safety Organization (SDSO) | Dam Safety Organisation',
                'pb' => 'ਰਾਜ ਡੈਮ ਸੁਰੱਖਿਆ ਸੰਗਠਨ (SDSO) | ਡੈਮ ਸੁਰੱਖਿਆ ਸੰਗਠਨ'
            ],
            [
                'group' => 1,
                'key' => 'Header.Login',
                'en' => 'Login',
                'pb' => 'ਲਾਗਇਨ'
            ],
            [
                'group' => 1,
                'key' => 'Header.Dashboard',
                'en' => 'Dashboard',
                'pb' => 'ਡੈਸ਼ਬੋਰਡ'
            ],
            [
                'group' => 1,
                'key' => 'Header.Logout',
                'en' => 'Logout',
                'pb' => 'ਲਾਗਆਉਟ'
            ],
            [
                'group' => 1,
                'key' => 'key_login',
                'en' => 'Login',
                'pb' => 'ਲਾਗਇਨ'
            ],
            [
                'group' => 1,
                'key' => 'key_dashboard',
                'en' => 'Dashboard',
                'pb' => 'ਡੈਸ਼ਬੋਰਡ'
            ],
            [
                'group' => 1,
                'key' => 'key_logout',
                'en' => 'Logout',
                'pb' => 'ਲਾਗਆਉਟ'
            ],
            // Noticeboard
            [
                'group' => 2,
                'key' => 'NOTICEBOARD.TITLE',
                'en' => 'Noticeboard',
                'pb' => 'ਨੋਟਿਸ ਬੋਰਡ'
            ],
            [
                'group' => 2,
                'key' => 'NOTICEBOARD.SERIAL_NO',
                'en' => 'Sr. No.',
                'pb' => 'ਲੜੀ ਨੰ.'
            ],
            [
                'group' => 2,
                'key' => 'NOTICEBOARD.DESCRIPTION',
                'en' => 'Description',
                'pb' => 'ਵੇਰਵਾ'
            ],
            [
                'group' => 2,
                'key' => 'NOTICEBOARD.PUBLISH_DATE',
                'en' => 'Publish Date',
                'pb' => 'ਪ੍ਰਕਾਸ਼ਨ ਮਿਤੀ'
            ],
            [
                'group' => 2,
                'key' => 'NOTICEBOARD.DOWNLOAD',
                'en' => 'Download',
                'pb' => 'ਡਾਊਨਲੋਡ'
            ],
            [
                'group' => 2,
                'key' => 'NOTICEBOARD.NO_RECORDS',
                'en' => 'No records found',
                'pb' => 'ਕੋਈ ਰਿਕਾਰਡ ਨਹੀਂ ਮਿਲਿਆ'
            ],
            // Ticker
            [
                'group' => 2,
                'key' => 'TICKER.ATTENTION',
                'en' => 'Attention:',
                'pb' => 'ਧਿਆਨ ਦਿਓ:'
            ],
            [
                'group' => 2,
                'key' => 'TICKER.DEFAULT_MESSAGE',
                'en' => 'Welcome to State Dam Safety Organization (SDSO) Official Portal.',
                'pb' => 'ਸਟੇਟ ਡੈਮ ਸੇਫਟੀ ਆਰਗੇਨਾਈਜ਼ੇਸ਼ਨ (SDSO) ਦੇ ਅਧਿਕਾਰਤ ਪੋਰਟਲ \'ਤੇ ਤੁਹਾਡਾ ਸਵਾਗਤ ਹੈ।'
            ],
            // Work Gallery
            [
                'group' => 2,
                'key' => 'WORK_GALLERY.TITLE',
                'en' => 'Work Gallery',
                'pb' => 'ਵਰਕ ਗੈਲਰੀ'
            ],
            [
                'group' => 2,
                'key' => 'WORK_GALLERY.VIEW_ALL',
                'en' => 'View All',
                'pb' => 'ਸਾਰੇ ਦੇਖੋ'
            ],
            [
                'group' => 2,
                'key' => 'WORK_GALLERY.IMAGE_COMING_SOON',
                'en' => 'Image Coming Soon',
                'pb' => 'ਤਸਵੀਰ ਜਲਦੀ ਆ ਰਹੀ ਹੈ'
            ],
            [
                'group' => 2,
                'key' => 'WORK_GALLERY.SHOWING',
                'en' => 'Showing',
                'pb' => 'ਦਿਖਾ ਰਿਹਾ ਹੈ'
            ],
            [
                'group' => 2,
                'key' => 'WORK_GALLERY.OF',
                'en' => 'of',
                'pb' => 'ਵਿੱਚੋਂ'
            ],
            [
                'group' => 2,
                'key' => 'WORK_GALLERY.NO_ITEMS',
                'en' => 'No gallery items available at this time.',
                'pb' => 'ਇਸ ਸਮੇਂ ਕੋਈ ਗੈਲਰੀ ਆਈਟਮ ਉਪਲਬਧ ਨਹੀਂ ਹੈ।'
            ],
            // Footer
            [
                'group' => 1,
                'key' => 'FOOTER.POLICIES_AND_HELP',
                'en' => 'Policies & Help',
                'pb' => 'ਨੀਤੀਆਂ ਅਤੇ ਸਹਾਇਤਾ'
            ],
            [
                'group' => 1,
                'key' => 'FOOTER.SITE_STATISTICS',
                'en' => 'Site Statistics',
                'pb' => 'ਸਾਈਟ ਅੰਕੜੇ'
            ],
            [
                'group' => 1,
                'key' => 'FOOTER.TOTAL_VISITORS',
                'en' => 'Total Visitors',
                'pb' => 'ਕੁੱਲ ਵਿਜ਼ਿਟਰ'
            ],
            [
                'group' => 1,
                'key' => 'FOOTER.LAST_UPDATED',
                'en' => 'Last Updated',
                'pb' => 'ਆਖਰੀ ਅੱਪਡੇਟ'
            ],
            [
                'group' => 1,
                'key' => 'FOOTER.ALL_RIGHTS_RESERVED',
                'en' => 'All Rights Reserved',
                'pb' => 'ਸਾਰੇ ਹੱਕ ਰਾਖਵੇਂ ਹਨ'
            ],
            [
                'group' => 1,
                'key' => 'FOOTER.PRIVACY_POLICY',
                'en' => 'Privacy Policy',
                'pb' => 'ਪ੍ਰਾਈਵੇਸੀ ਪਾਲਿਸੀ'
            ],
            [
                'group' => 1,
                'key' => 'FOOTER.TERMS_OF_USE',
                'en' => 'Terms of Use',
                'pb' => 'ਵਰਤੋਂ ਦੀਆਂ ਸ਼ਰਤਾਂ'
            ],
            [
                'group' => 1,
                'key' => 'FOOTER.ACCESSIBILITY',
                'en' => 'Accessibility',
                'pb' => 'ਪਹੁੰਚਯੋਗਤਾ'
            ],
            [
                'group' => 1,
                'key' => 'FOOTER.SITEMAP',
                'en' => 'Sitemap',
                'pb' => 'ਸਾਈਟਮੈਪ'
            ],
            [
                'group' => 1,
                'key' => 'FOOTER.FOLLOWS',
                'en' => 'Follows',
                'pb' => 'ਪਾਲਣਾ ਕਰਦਾ ਹੈ'
            ],
            // Login Page
            [
                'group' => 1,
                'key' => 'LOGIN.BRAND_TITLE',
                'en' => 'State Dam Safety Organization',
                'pb' => 'ਰਾਜ ਡੈਮ ਸੁਰੱਖਿਆ ਸੰਗਠਨ'
            ],
            [
                'group' => 1,
                'key' => 'LOGIN.BRAND_TAGLINE',
                'en' => 'Ensuring dam safety and sustainable water resource management for a safer and water-secure future.',
                'pb' => 'ਸੁਰੱਖਿਅਤ ਅਤੇ ਪਾਣੀ-ਸੁਰੱਖਿਅਤ ਭਵਿੱਖ ਲਈ ਡੈਮ ਸੁਰੱਖਿਆ ਅਤੇ ਟਿਕਾਊ ਜਲ ਸਰੋਤ ਪ੍ਰਬੰਧਨ ਨੂੰ ਯਕੀਨੀ ਬਣਾਉਣਾ।'
            ],
            [
                'group' => 1,
                'key' => 'LOGIN.SHORT_TITLE',
                'en' => 'SDSO',
                'pb' => 'ਐਸ.ਡੀ.ਐਸ.ਓ. (SDSO)'
            ],
            [
                'group' => 1,
                'key' => 'LOGIN.SECURE_ACCESS',
                'en' => 'Secure Access',
                'pb' => 'ਸੁਰੱਖਿਅਤ ਪਹੁੰਚ'
            ],
            [
                'group' => 1,
                'key' => 'LOGIN.TITLE',
                'en' => 'LOG IN',
                'pb' => 'ਲਾਗ ਇਨ'
            ],
            [
                'group' => 1,
                'key' => 'LOGIN.SUBTITLE',
                'en' => 'Use your registered username or email address to access the portal.',
                'pb' => 'ਪੋਰਟਲ ਤੱਕ ਪਹੁੰਚ ਕਰਨ ਲਈ ਆਪਣਾ ਰਜਿਸਟਰਡ ਯੂਜ਼ਰਨੇਮ ਜਾਂ ਈਮੇਲ ਪਤਾ ਵਰਤੋ।'
            ],
            [
                'group' => 1,
                'key' => 'LOGIN.HRMS_CODE',
                'en' => 'HRMS CODE',
                'pb' => 'ਐਚ.ਆਰ.ਐਮ.ਐਸ. ਕੋਡ (HRMS CODE)'
            ],
            [
                'group' => 1,
                'key' => 'LOGIN.ENTER_HRMS_CODE',
                'en' => 'Enter HRMS CODE',
                'pb' => 'HRMS ਕੋਡ ਦਰਜ ਕਰੋ'
            ],
            [
                'group' => 1,
                'key' => 'LOGIN.HRMS_CODE_REQUIRED',
                'en' => 'Please enter your HRMS CODE',
                'pb' => 'ਕਿਰਪਾ ਕਰਕੇ ਆਪਣਾ HRMS ਕੋਡ ਦਰਜ ਕਰੋ'
            ],
            [
                'group' => 1,
                'key' => 'LOGIN.PASSWORD',
                'en' => 'Password',
                'pb' => 'ਪਾਸਵਰਡ'
            ],
            [
                'group' => 1,
                'key' => 'LOGIN.ENTER_PASSWORD',
                'en' => 'Enter password',
                'pb' => 'ਪਾਸਵਰਡ ਦਰਜ ਕਰੋ'
            ],
            [
                'group' => 1,
                'key' => 'LOGIN.CAPTCHA',
                'en' => 'Captcha',
                'pb' => 'ਕੈਪਚਾ'
            ],
            [
                'group' => 1,
                'key' => 'LOGIN.ENTER_CAPTCHA',
                'en' => 'Enter Captcha',
                'pb' => 'ਕੈਪਚਾ ਦਰਜ ਕਰੋ'
            ],
            [
                'group' => 1,
                'key' => 'LOGIN.FORGOT_PASSWORD',
                'en' => 'Forgot Password?',
                'pb' => 'ਪਾਸਵਰਡ ਭੁੱਲ ਗਏ?'
            ],
            [
                'group' => 1,
                'key' => 'LOGIN.SUBMIT',
                'en' => 'Log In',
                'pb' => 'ਲਾਗ ਇਨ ਕਰੋ'
            ],
            [
                'group' => 1,
                'key' => 'LOGIN.BACK_TO_HOME',
                'en' => 'Back to Home',
                'pb' => 'ਮੁੱਖ ਪੰਨੇ \'ਤੇ ਵਾਪਸ ਜਾਓ'
            ],
            [
                'group' => 1,
                'key' => 'LOGIN.SUCCESS',
                'en' => 'Login successful',
                'pb' => 'ਲਾਗ ਇਨ ਸਫਲ ਰਿਹਾ'
            ],
            [
                'group' => 1,
                'key' => 'LOGIN.FAILED',
                'en' => 'Login failed. Please try again',
                'pb' => 'ਲਾਗ ਇਨ ਅਸਫਲ ਰਿਹਾ। ਕਿਰਪਾ ਕਰਕੇ ਦੁਬਾਰਾ ਕੋਸ਼ਿਸ਼ ਕਰੋ'
            ],
            [
                'group' => 1,
                'key' => 'LOGIN.INVALID_CREDENTIALS',
                'en' => 'Invalid credentials, This account is not registered.',
                'pb' => 'ਗਲਤ ਵੇਰਵੇ, ਇਹ ਖਾਤਾ ਰਜਿਸਟਰਡ ਨਹੀਂ ਹੈ।'
            ],
            [
                'group' => 1,
                'key' => 'LOGIN.CAPTCHA_EXPIRED',
                'en' => 'CAPTCHA expired. Please try again.',
                'pb' => 'ਕੈਪਚਾ ਦੀ ਮਿਆਦ ਖਤਮ ਹੋ ਗਈ ਹੈ। ਕਿਰਪਾ ਕਰਕੇ ਦੁਬਾਰਾ ਕੋਸ਼ਿਸ਼ ਕਰੋ।'
            ],
            [
                'group' => 1,
                'key' => 'LOGIN.INVALID_REQUEST',
                'en' => 'Invalid request',
                'pb' => 'ਅਵੈਧ ਬੇਨਤੀ'
            ],
            [
                'group' => 1,
                'key' => 'LOGIN.TOO_MANY_ATTEMPTS',
                'en' => 'Too many login attempts. Please try again later.',
                'pb' => 'ਬਹੁਤ ਜ਼ਿਆਦਾ ਲਾਗ ਇਨ ਕੋਸ਼ਿਸ਼ਾਂ। ਕਿਰਪਾ ਕਰਕੇ ਬਾਅਦ ਵਿੱਚ ਦੁਬਾਰਾ ਕੋਸ਼ਿਸ਼ ਕਰੋ।'
            ],
            [
                'group' => 1,
                'key' => 'LOGIN.UNEXPECTED_ERROR',
                'en' => 'An unexpected error occurred',
                'pb' => 'ਇੱਕ ਅਣਕਿਆਸੀ ਗਲਤੀ ਹੋਈ'
            ],
            // Homepage Announcements & Important Links
            [
                'group' => 2,
                'key' => 'HOME.ANNOUNCEMENTS',
                'en' => 'Announcements',
                'pb' => 'ਐਲਾਨ'
            ],
            [
                'group' => 2,
                'key' => 'HOME.VIEW_ALL',
                'en' => 'View All',
                'pb' => 'ਸਾਰੇ ਦੇਖੋ'
            ],
            [
                'group' => 2,
                'key' => 'HOME.IMPORTANT_LINKS',
                'en' => 'Important Links',
                'pb' => 'ਮਹੱਤਵਪੂਰਨ ਲਿੰਕ'
            ],
            [
                'group' => 2,
                'key' => 'HOME.NO_IMPORTANT_LINKS',
                'en' => 'No important links available.',
                'pb' => 'ਕੋਈ ਮਹੱਤਵਪੂਰਨ ਲਿੰਕ ਉਪਲਬਧ ਨਹੀਂ ਹਨ।'
            ],
            [
                'group' => 2,
                'key' => 'HOME.LOADING_NOTICES',
                'en' => 'Loading notices...',
                'pb' => 'ਨੋਟਿਸ ਲੋਡ ਹੋ ਰਹੇ ਹਨ...'
            ],
            [
                'group' => 2,
                'key' => 'HOME.NO_ITEMS',
                'en' => 'No items available.',
                'pb' => 'ਕੋਈ ਆਈਟਮ ਉਪਲਬਧ ਨਹੀਂ ਹੈ।'
            ],
            [
                'group' => 2,
                'key' => 'HOME.PUBLISHED_ON',
                'en' => 'Published on:',
                'pb' => 'ਪ੍ਰਕਾਸ਼ਿਤ ਮਿਤੀ:'
            ],
            [
                'group' => 2,
                'key' => 'HOME.READ_MORE',
                'en' => 'Read More',
                'pb' => 'ਹੋਰ ਪੜ੍ਹੋ'
            ],
            [
                'group' => 2,
                'key' => 'HOME.ABOUT_US',
                'en' => 'About Us',
                'pb' => 'ਸਾਡੇ ਬਾਰੇ'
            ],
            [
                'group' => 2,
                'key' => 'HOME.LOADING',
                'en' => 'Loading...',
                'pb' => 'ਲੋਡ ਹੋ ਰਿਹਾ ਹੈ...'
            ],
            [
                'group' => 2,
                'key' => 'HOME.ABOUT_UNAVAILABLE',
                'en' => 'About Us information is currently unavailable.',
                'pb' => 'ਸਾਡੇ ਬਾਰੇ ਜਾਣਕਾਰੀ ਇਸ ਸਮੇਂ ਉਪਲਬਧ ਨਹੀਂ ਹੈ।'
            ],
            // Query Page
            [
                'group' => 2,
                'key' => 'QUERY.TITLE',
                'en' => 'Submit Your Query',
                'pb' => 'ਆਪਣਾ ਸਵਾਲ ਦਰਜ ਕਰੋ'
            ],
            [
                'group' => 2,
                'key' => 'QUERY.SUBTITLE',
                'en' => 'Please provide your details below. Our team will contact you shortly.',
                'pb' => 'ਕਿਰਪਾ ਕਰਕੇ ਹੇਠਾਂ ਆਪਣੇ ਵੇਰਵੇ ਦਿਓ। ਸਾਡੀ ਟੀਮ ਜਲਦੀ ਹੀ ਤੁਹਾਡੇ ਨਾਲ ਸੰਪਰਕ ਕਰੇਗੀ।'
            ],
            [
                'group' => 2,
                'key' => 'QUERY.INFO_HEADING',
                'en' => 'Query Information',
                'pb' => 'ਸਵਾਲ ਦੀ ਜਾਣਕਾਰੀ'
            ],
            [
                'group' => 2,
                'key' => 'QUERY.FULL_NAME',
                'en' => 'Full Name',
                'pb' => 'ਪੂਰਾ ਨਾਮ'
            ],
            [
                'group' => 2,
                'key' => 'QUERY.ENTER_FULL_NAME',
                'en' => 'Enter your full name',
                'pb' => 'ਆਪਣਾ ਪੂਰਾ ਨਾਮ ਦਰਜ ਕਰੋ'
            ],
            [
                'group' => 2,
                'key' => 'QUERY.EMAIL',
                'en' => 'Email Address',
                'pb' => 'ਈਮੇਲ ਪਤਾ'
            ],
            [
                'group' => 2,
                'key' => 'QUERY.ENTER_EMAIL',
                'en' => 'Enter your email address',
                'pb' => 'ਆਪਣਾ ਈਮੇਲ ਪਤਾ ਦਰਜ ਕਰੋ'
            ],
            [
                'group' => 2,
                'key' => 'QUERY.MOBILE',
                'en' => 'Mobile Number',
                'pb' => 'ਮੋਬਾਈਲ ਨੰਬਰ'
            ],
            [
                'group' => 2,
                'key' => 'QUERY.ENTER_MOBILE',
                'en' => 'Enter your mobile number',
                'pb' => 'ਆਪਣਾ ਮੋਬਾਈਲ ਨੰਬਰ ਦਰਜ ਕਰੋ'
            ],
            [
                'group' => 2,
                'key' => 'QUERY.SUBJECT',
                'en' => 'Subject',
                'pb' => 'ਵਿਸ਼ਾ'
            ],
            [
                'group' => 2,
                'key' => 'QUERY.ENTER_SUBJECT',
                'en' => 'Enter query subject',
                'pb' => 'ਸਵਾਲ ਦਾ ਵਿਸ਼ਾ ਦਰਜ ਕਰੋ'
            ],
            [
                'group' => 2,
                'key' => 'QUERY.ADDRESS',
                'en' => 'Address',
                'pb' => 'ਪਤਾ'
            ],
            [
                'group' => 2,
                'key' => 'QUERY.ENTER_ADDRESS',
                'en' => 'Enter your address',
                'pb' => 'ਆਪਣਾ ਪਤਾ ਦਰਜ ਕਰੋ'
            ],
            [
                'group' => 2,
                'key' => 'QUERY.DETAILS',
                'en' => 'Query Details',
                'pb' => 'ਸਵਾਲ ਦਾ ਵੇਰਵਾ'
            ],
            [
                'group' => 2,
                'key' => 'QUERY.ENTER_DETAILS',
                'en' => 'Enter your query details',
                'pb' => 'ਆਪਣੇ ਸਵਾਲ ਦਾ ਵੇਰਵਾ ਦਰਜ ਕਰੋ'
            ],
            [
                'group' => 2,
                'key' => 'QUERY.SUBMIT',
                'en' => 'Submit Query',
                'pb' => 'ਸਵਾਲ ਭੇਜੋ'
            ],
            [
                'group' => 2,
                'key' => 'QUERY.SUBMITTING',
                'en' => 'Submitting your query...',
                'pb' => 'ਤੁਹਾਡਾ ਸਵਾਲ ਭੇਜਿਆ ਜਾ ਰਿਹਾ ਹੈ...'
            ],
            [
                'group' => 2,
                'key' => 'QUERY.SUBMIT_SUCCESS',
                'en' => 'Your query has been submitted successfully.',
                'pb' => 'ਤੁਹਾਡਾ ਸਵਾਲ ਸਫਲਤਾਪੂਰਵਕ ਦਰਜ ਕਰ ਲਿਆ ਗਿਆ ਹੈ।'
            ],
            [
                'group' => 2,
                'key' => 'QUERY.SUBMIT_ERROR',
                'en' => 'Unable to submit your query. Please try again.',
                'pb' => 'ਤੁਹਾਡਾ ਸਵਾਲ ਦਰਜ ਨਹੀਂ ਕੀਤਾ ਜਾ ਸਕਿਆ। ਕਿਰਪਾ ਕਰਕੇ ਦੁਬਾਰਾ ਕੋਸ਼ਿਸ਼ ਕਰੋ।'
            ],
            // Common Dynamic Form Validation Messages
            [
                'group' => 1,
                'key' => 'FORM.FILL_REQUIRED_FIELDS',
                'en' => 'Please fill all required fields.',
                'pb' => 'ਕਿਰਪਾ ਕਰਕੇ ਸਾਰੇ ਲੋੜੀਂਦੇ ਖੇਤਰ ਭਰੋ।'
            ],
            [
                'group' => 1,
                'key' => 'FORM.PROCESSING',
                'en' => 'Processing...',
                'pb' => 'ਪ੍ਰਕਿਰਿਆ ਜਾਰੀ ਹੈ...'
            ],
            [
                'group' => 1,
                'key' => 'This field is required',
                'en' => 'This field is required',
                'pb' => 'ਇਹ ਖੇਤਰ ਲੋੜੀਂਦਾ ਹੈ'
            ],
            [
                'group' => 1,
                'key' => 'Invalid input',
                'en' => 'Invalid input',
                'pb' => 'ਅਵੈਧ ਇਨਪੁਟ'
            ],
            [
                'group' => 1,
                'key' => 'Enter a positive number.',
                'en' => 'Enter a positive number.',
                'pb' => 'ਸਕਾਰਾਤਮਕ ਨੰਬਰ ਦਰਜ ਕਰੋ।'
            ]
        ];

        foreach ($translations as $item) {
            $record = DB::table('translations')->where('translation_key', $item['key'])->first();
            if (!$record) {
                $keyId = DB::table('translations')->insertGetId([
                    'group'           => $item['group'],
                    'translation_key' => $item['key']
                ], 'key_id');
            } else {
                $keyId = $record->key_id;
            }

            // Language 1 (EN)
            $valEn = DB::table('translation_values')->where('key_id', $keyId)->where('language_id', 1)->first();
            if (!$valEn) {
                DB::table('translation_values')->insert([
                    'key_id'      => $keyId,
                    'language_id' => 1,
                    'translation' => $item['en']
                ]);
            }

            // Language 2 (PB)
            $valPb = DB::table('translation_values')->where('key_id', $keyId)->where('language_id', 2)->first();
            if (!$valPb) {
                DB::table('translation_values')->insert([
                    'key_id'      => $keyId,
                    'language_id' => 2,
                    'translation' => $item['pb']
                ]);
            }
        }
    }
}
