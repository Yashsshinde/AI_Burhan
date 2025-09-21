<?php
/**
 * AI_Burhan School Management System
 * Logout Script
 * Created: 2025-09-18
 */

require_once 'config/config.php';
require_once 'includes/auth.php';

// Logout the user
logout_user();

// Redirect to login page with success message
redirect(SITE_URL . 'login.php?logout=success');
?>