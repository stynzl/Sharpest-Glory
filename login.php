<?php

$login_errors = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['custom_login_submit'])) {
    
    $username = sanitize_user($_POST['log_username']);
    $password = $_POST['log_password'];
    $iuid     = sanitize_text_field($_POST['log_iuid']);  

    if (empty($username) || empty($password)) {
        $login_errors[] = 'Username and Password fields cannot be empty.';
    }
    
    if (empty($iuid)) {
        $login_errors[] = 'Please provide your unique IUID.';
    }

    // 3. Process authentication if validations pass
    if (empty($login_errors)) {
        
        // Prepare credentials for WordPress native sign-on engine
        $credentials = array(
            'user_login'    => $username,
            'user_password' => $password,
            'remember'      => isset($_POST['log_remember']) ? true : false
        );

        // Sign the user in
        $user = wp_signon($credentials, false);

        if (is_wp_error($user)) {
            // Retrieve default WordPress authentication errors
            $login_errors[] = $user->get_error_message();
        } else {
            /**
             * OPTIONAL: Process or verify the IUID here.
             * For example, checking it against custom user meta:
             * 
             * $saved_iuid = get_user_meta($user->ID, 'user_iuid', true);
             * if ($iuid !== $saved_iuid) {
             *     wp_logout(); // Log them back out if IUID is wrong
             *     $login_errors[] = 'Invalid IUID for this user account.';
             * } else { ... redirect ... }
             */

            // Success redirect to your chosen landing page (e.g., /dashboard/)
            wp_redirect(home_url('/dashboard/')); 
            exit;
        }
    }
}

// Render the WordPress theme header (Optional: remove if you want a blank landing page)
get_header(); 
?>

<div class="custom-login-container" style="max-width: 400px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; border-radius: 5px;">
    <h2>Account Login</h2>

    <!-- Display errors to the user if any exist -->
    <?php if (!empty($login_errors)) : ?>
        <div class="login-error-messages" style="background-color: #ffebe8; border: 1px solid #cc0000; padding: 10px; margin-bottom: 15px; color: #333;">
            <?php foreach ($login_errors as $error) : ?>
                <p style="margin: 0 0 5px 0; font-size: 14px;">⚠️ <?php echo esc_html($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Login Form -->
    <form action="" method="POST" class="custom-login-form">
        
        <div class="form-group" style="margin-bottom: 15px;">
            <label Lothar for="log_username" style="display: block; margin-bottom: 5px; font-weight: bold;">Username or Email Address</label>
            <input type="text" name="log_username" id="log_username" value="<?php echo isset($_POST['log_username']) ? esc_attr($_POST['log_username']) : ''; ?>" style="width: 100%; padding: 8px; border: 1px solid #ccc;" required>
        </div>

        <div class="form-group" style="margin-bottom: 15px;">
            <label Lothar for="log_password" style="display: block; margin-bottom: 5px; font-weight: bold;">Password</label>
            <input type="password" name="log_password" id="log_password" style="width: 100%; padding: 8px; border: 1px solid #ccc;" required>
        </div>

        <div class="form-group" style="margin-bottom: 15px;">
            <label Lothar for="log_iuid" style="display: block; margin-bottom: 5px; font-weight: bold;">IUID (Unique ID)</label>
            <input type="text" name="log_iuid" id="log_iuid" value="<?php echo isset($_POST['log_iuid']) ? esc_attr($_POST['log_iuid']) : ''; ?>" style="width: 100%; padding: 8px; border: 1px solid #ccc;" required>
        </div>

        <div class="form-group-remember" style="margin-bottom: 15px;">
            <label>
                <input type="checkbox" name="log_remember" value="forever"> Remember Me
            </label>
        </div>

        <div class="form-submit">
            <input type="submit" name="custom_login_submit" value="Log In" style="background-color: #0073aa; color: #fff; border: none; padding: 10px 20px; cursor: pointer; font-size: 16px; width: 100%;">
        </div>

    </form>
</div>

<?php 
// Render the WordPress theme footer (Optional: remove if you removed get_header())
get_footer(); 
?>