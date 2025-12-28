<?php
/**
 * Plugin Name: Pambele Gigs
 * Plugin URI: https://lapambele.com
 * Description: Sistema de gestión de toques (conciertos) para La Pambelé
 * Version: 1.0.0
 * Author: La Pambelé
 * Author URI: https://lapambele.com
 * Text Domain: pambele-gigs
 * Domain Path: /languages
 * Requires at least: 6.0
 * Requires PHP: 8.0
 * License: Proprietary
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Plugin constants
define('PAMBELE_GIGS_VERSION', '1.0.0');
define('PAMBELE_GIGS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('PAMBELE_GIGS_PLUGIN_URL', plugin_dir_url(__FILE__));

/**
 * Main Plugin Class
 */
class Pambele_Gigs {

    /**
     * Singleton instance
     */
    private static $instance = null;

    /**
     * Get singleton instance
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct() {
        $this->init_hooks();
    }

    /**
     * Initialize WordPress hooks
     */
    private function init_hooks() {
        // Register custom post type
        add_action('init', array($this, 'register_post_type'));

        // Register meta fields
        add_action('init', array($this, 'register_meta_fields'));

        // Admin customizations
        add_action('add_meta_boxes', array($this, 'add_meta_boxes'));
        add_action('save_post_toque', array($this, 'save_meta_fields'));
        add_filter('manage_toque_posts_columns', array($this, 'set_custom_columns'));
        add_action('manage_toque_posts_custom_column', array($this, 'custom_column_content'), 10, 2);
        add_filter('manage_edit-toque_sortable_columns', array($this, 'sortable_columns'));
        add_action('pre_get_posts', array($this, 'custom_orderby'));

        // REST API customizations
        add_action('rest_api_init', array($this, 'register_rest_routes'));
        add_filter('rest_toque_query', array($this, 'rest_query_filter'), 10, 2);

        // Load translations
        add_action('plugins_loaded', array($this, 'load_textdomain'));

        // Enqueue admin styles
        add_action('admin_enqueue_scripts', array($this, 'admin_styles'));
    }

    /**
     * Register custom post type: Toque
     */
    public function register_post_type() {
        $labels = array(
            'name'                  => 'Toques',
            'singular_name'         => 'Toque',
            'menu_name'             => 'Toques',
            'name_admin_bar'        => 'Toque',
            'add_new'               => 'Agregar Toque',
            'add_new_item'          => 'Agregar Nuevo Toque',
            'new_item'              => 'Nuevo Toque',
            'edit_item'             => 'Editar Toque',
            'view_item'             => 'Ver Toque',
            'all_items'             => 'Todos los Toques',
            'search_items'          => 'Buscar Toques',
            'not_found'             => 'No se encontraron toques',
            'not_found_in_trash'    => 'No se encontraron toques en la papelera',
        );

        $args = array(
            'labels'                => $labels,
            'description'           => 'Conciertos y presentaciones de La Pambelé',
            'public'                => true,
            'publicly_queryable'    => true,
            'show_ui'               => true,
            'show_in_menu'          => true,
            'show_in_rest'          => true,
            'rest_base'             => 'toques',
            'rest_controller_class' => 'WP_REST_Posts_Controller',
            'query_var'             => true,
            'rewrite'               => array('slug' => 'toques'),
            'capability_type'       => 'post',
            'has_archive'           => true,
            'hierarchical'          => false,
            'menu_position'         => 5,
            'menu_icon'             => 'dashicons-calendar-alt',
            'supports'              => array('title', 'editor', 'thumbnail'),
        );

        register_post_type('toque', $args);
    }

    /**
     * Register meta fields for REST API
     */
    public function register_meta_fields() {
        $meta_fields = array(
            'toque_fecha' => array(
                'type'          => 'string',
                'description'   => 'Fecha del toque (YYYY-MM-DD)',
                'single'        => true,
                'show_in_rest'  => true,
            ),
            'toque_hora' => array(
                'type'          => 'string',
                'description'   => 'Hora de entrada (HH:MM)',
                'single'        => true,
                'show_in_rest'  => true,
            ),
            'toque_lugar' => array(
                'type'          => 'string',
                'description'   => 'Lugar / Venue',
                'single'        => true,
                'show_in_rest'  => true,
            ),
            'toque_ciudad' => array(
                'type'          => 'string',
                'description'   => 'Ciudad',
                'single'        => true,
                'show_in_rest'  => true,
            ),
            'toque_boletas_url' => array(
                'type'          => 'string',
                'description'   => 'Link de boletas',
                'single'        => true,
                'show_in_rest'  => true,
            ),
            'toque_agotado' => array(
                'type'          => 'boolean',
                'description'   => 'Agotado (Sold Out)',
                'single'        => true,
                'show_in_rest'  => true,
            ),
            'toque_precio' => array(
                'type'          => 'string',
                'description'   => 'Precio (ej: "$50.000 COP")',
                'single'        => true,
                'show_in_rest'  => true,
            ),
            'toque_con' => array(
                'type'          => 'string',
                'description'   => 'Artistas invitados',
                'single'        => true,
                'show_in_rest'  => true,
            ),
        );

        foreach ($meta_fields as $meta_key => $args) {
            register_post_meta('toque', $meta_key, $args);
        }
    }

    /**
     * Add meta box to admin
     */
    public function add_meta_boxes() {
        add_meta_box(
            'toque_details',
            'Detalles del Toque',
            array($this, 'render_meta_box'),
            'toque',
            'normal',
            'high'
        );
    }

    /**
     * Render meta box content
     */
    public function render_meta_box($post) {
        // Add nonce for security
        wp_nonce_field('pambele_gigs_meta_box', 'pambele_gigs_meta_box_nonce');

        // Get current values
        $fecha        = get_post_meta($post->ID, 'toque_fecha', true);
        $hora         = get_post_meta($post->ID, 'toque_hora', true);
        $lugar        = get_post_meta($post->ID, 'toque_lugar', true);
        $ciudad       = get_post_meta($post->ID, 'toque_ciudad', true);
        $boletas_url  = get_post_meta($post->ID, 'toque_boletas_url', true);
        $agotado      = get_post_meta($post->ID, 'toque_agotado', true);
        $precio       = get_post_meta($post->ID, 'toque_precio', true);
        $con          = get_post_meta($post->ID, 'toque_con', true);

        ?>
        <div class="pambele-gigs-meta-box">
            <p>
                <label for="toque_fecha"><strong>Fecha del Toque *</strong></label><br>
                <input type="date" id="toque_fecha" name="toque_fecha" value="<?php echo esc_attr($fecha); ?>" required style="width: 100%; max-width: 300px;">
                <span class="description">Formato: YYYY-MM-DD</span>
            </p>

            <p>
                <label for="toque_hora"><strong>Hora de Entrada</strong></label><br>
                <input type="time" id="toque_hora" name="toque_hora" value="<?php echo esc_attr($hora); ?>" style="width: 100%; max-width: 300px;">
                <span class="description">Formato: HH:MM (24 horas)</span>
            </p>

            <p>
                <label for="toque_lugar"><strong>Lugar / Venue *</strong></label><br>
                <input type="text" id="toque_lugar" name="toque_lugar" value="<?php echo esc_attr($lugar); ?>" required style="width: 100%;" placeholder="Ej: Teatro Colsubsidio">
            </p>

            <p>
                <label for="toque_ciudad"><strong>Ciudad *</strong></label><br>
                <input type="text" id="toque_ciudad" name="toque_ciudad" value="<?php echo esc_attr($ciudad); ?>" required style="width: 100%; max-width: 300px;" placeholder="Ej: Bogotá">
            </p>

            <p>
                <label for="toque_precio"><strong>Precio</strong></label><br>
                <input type="text" id="toque_precio" name="toque_precio" value="<?php echo esc_attr($precio); ?>" style="width: 100%; max-width: 300px;" placeholder="Ej: $50.000 COP">
                <span class="description">Texto libre</span>
            </p>

            <p>
                <label for="toque_boletas_url"><strong>Link de Boletas</strong></label><br>
                <input type="url" id="toque_boletas_url" name="toque_boletas_url" value="<?php echo esc_attr($boletas_url); ?>" style="width: 100%;" placeholder="https://tuboleta.com/...">
            </p>

            <p>
                <label for="toque_con"><strong>Con (Artistas Invitados)</strong></label><br>
                <input type="text" id="toque_con" name="toque_con" value="<?php echo esc_attr($con); ?>" style="width: 100%;" placeholder="Ej: Jimmy Bosch, Tony Succar">
            </p>

            <p>
                <label>
                    <input type="checkbox" id="toque_agotado" name="toque_agotado" value="1" <?php checked($agotado, 1); ?>>
                    <strong>Agotado (Sold Out)</strong>
                </label>
            </p>
        </div>

        <style>
            .pambele-gigs-meta-box p {
                margin-bottom: 20px;
            }
            .pambele-gigs-meta-box label {
                display: block;
                margin-bottom: 5px;
            }
            .pambele-gigs-meta-box .description {
                color: #666;
                font-size: 12px;
                font-style: italic;
            }
        </style>
        <?php
    }

    /**
     * Save meta fields
     */
    public function save_meta_fields($post_id) {
        // Check nonce
        if (!isset($_POST['pambele_gigs_meta_box_nonce'])) {
            return;
        }
        if (!wp_verify_nonce($_POST['pambele_gigs_meta_box_nonce'], 'pambele_gigs_meta_box')) {
            return;
        }

        // Check autosave
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        // Check permissions
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        // Save fields
        $fields = array(
            'toque_fecha',
            'toque_hora',
            'toque_lugar',
            'toque_ciudad',
            'toque_boletas_url',
            'toque_precio',
            'toque_con',
        );

        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
            }
        }

        // Save checkbox (agotado)
        $agotado = isset($_POST['toque_agotado']) ? 1 : 0;
        update_post_meta($post_id, 'toque_agotado', $agotado);
    }

    /**
     * Set custom admin columns
     */
    public function set_custom_columns($columns) {
        // Remove date column
        unset($columns['date']);

        // Add custom columns
        $columns['fecha'] = 'Fecha';
        $columns['lugar'] = 'Lugar';
        $columns['ciudad'] = 'Ciudad';
        $columns['agotado'] = 'Agotado';

        return $columns;
    }

    /**
     * Render custom column content
     */
    public function custom_column_content($column, $post_id) {
        switch ($column) {
            case 'fecha':
                $fecha = get_post_meta($post_id, 'toque_fecha', true);
                if ($fecha) {
                    // Format date nicely
                    $timestamp = strtotime($fecha);
                    echo date_i18n('d M Y', $timestamp);

                    // Show if it's in the past or future
                    if ($timestamp < time()) {
                        echo ' <span style="color: #999;">(pasado)</span>';
                    }
                } else {
                    echo '—';
                }
                break;

            case 'lugar':
                $lugar = get_post_meta($post_id, 'toque_lugar', true);
                echo $lugar ? esc_html($lugar) : '—';
                break;

            case 'ciudad':
                $ciudad = get_post_meta($post_id, 'toque_ciudad', true);
                echo $ciudad ? esc_html($ciudad) : '—';
                break;

            case 'agotado':
                $agotado = get_post_meta($post_id, 'toque_agotado', true);
                if ($agotado) {
                    echo '<span style="color: #d63638; font-weight: bold;">✓ AGOTADO</span>';
                } else {
                    echo '<span style="color: #999;">—</span>';
                }
                break;
        }
    }

    /**
     * Make columns sortable
     */
    public function sortable_columns($columns) {
        $columns['fecha'] = 'toque_fecha';
        return $columns;
    }

    /**
     * Custom orderby for admin
     */
    public function custom_orderby($query) {
        if (!is_admin() || !$query->is_main_query()) {
            return;
        }

        if ($query->get('post_type') !== 'toque') {
            return;
        }

        // Default order: upcoming first (fecha descending)
        if (!$query->get('orderby')) {
            $query->set('meta_key', 'toque_fecha');
            $query->set('orderby', 'meta_value');
            $query->set('order', 'DESC');
        }

        // Handle custom sorting
        $orderby = $query->get('orderby');
        if ($orderby === 'toque_fecha') {
            $query->set('meta_key', 'toque_fecha');
            $query->set('orderby', 'meta_value');
        }
    }

    /**
     * Register custom REST API routes
     */
    public function register_rest_routes() {
        // No additional routes needed yet
        // The default /wp-json/wp/v2/toques endpoint is sufficient
        // We'll use query parameters for filtering
    }

    /**
     * Filter REST API queries
     */
    public function rest_query_filter($args, $request) {
        // Filter for upcoming shows
        if ($request->get_param('proximos')) {
            $args['meta_query'] = array(
                array(
                    'key'     => 'toque_fecha',
                    'value'   => date('Y-m-d'),
                    'compare' => '>=',
                    'type'    => 'DATE',
                ),
            );
            $args['meta_key'] = 'toque_fecha';
            $args['orderby'] = 'meta_value';
            $args['order'] = 'ASC';
        }

        // Filter for past shows
        if ($request->get_param('pasados')) {
            $args['meta_query'] = array(
                array(
                    'key'     => 'toque_fecha',
                    'value'   => date('Y-m-d'),
                    'compare' => '<',
                    'type'    => 'DATE',
                ),
            );
            $args['meta_key'] = 'toque_fecha';
            $args['orderby'] = 'meta_value';
            $args['order'] = 'DESC';
        }

        return $args;
    }

    /**
     * Load plugin textdomain
     */
    public function load_textdomain() {
        load_plugin_textdomain(
            'pambele-gigs',
            false,
            dirname(plugin_basename(__FILE__)) . '/languages'
        );
    }

    /**
     * Enqueue admin styles
     */
    public function admin_styles($hook) {
        global $post_type;

        if ($post_type === 'toque') {
            // Add custom admin CSS if needed
        }
    }
}

// Initialize plugin
function pambele_gigs_init() {
    return Pambele_Gigs::get_instance();
}
add_action('plugins_loaded', 'pambele_gigs_init');

/**
 * Activation hook
 */
register_activation_hook(__FILE__, function() {
    // Register post type
    pambele_gigs_init();

    // Flush rewrite rules
    flush_rewrite_rules();
});

/**
 * Deactivation hook
 */
register_deactivation_hook(__FILE__, function() {
    // Flush rewrite rules
    flush_rewrite_rules();
});
