<?php 

function history_museum_add_admin_menu() {
    add_menu_page(
        'Theme Settings', // Page title
        'Theme Settings', // Menu title
        'manage_options', // Capability
        'history-museum-theme-settings', // Menu slug
        'history_museum_settings_page' // Function to display the page
    );
}
add_action( 'admin_menu', 'history_museum_add_admin_menu' );

function history_museum_settings_page() {
    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'Theme Settings', 'history-museum' ); ?></h1>
        <form action="options.php" method="post">
            <?php
            settings_fields( 'history_museum_settings_group' );
            do_settings_sections( 'history-museum-theme-settings' );
            submit_button();
            ?>
        </form>
    </div>
    <?php
}

function history_museum_register_settings() {
    register_setting( 'history_museum_settings_group', 'history_museum_enable_animations' );

    add_settings_section(
        'history_museum_settings_section',
        __( 'Animation Settings', 'history-museum' ),
        null,
        'history-museum-theme-settings'
    );

    add_settings_field(
        'history_museum_enable_animations',
        __( 'Enable Animations', 'history-museum' ),
        'history_museum_enable_animations_callback',
        'history-museum-theme-settings',
        'history_museum_settings_section'
    );
}
add_action( 'admin_init', 'history_museum_register_settings' );

function history_museum_enable_animations_callback() {
    $checked = get_option( 'history_museum_enable_animations', true );
    ?>
    <input type="checkbox" name="history_museum_enable_animations" value="1" <?php checked( 1, $checked ); ?> />
    <?php
}

